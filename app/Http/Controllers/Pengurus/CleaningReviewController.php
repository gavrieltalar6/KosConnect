<?php

namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\CleaningSchedule;
use App\Enums\CleaningScheduleStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class CleaningReviewController extends Controller
{
    


    public function index(Request $request)
    {
        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $activeStatuses = [
            CleaningScheduleStatus::PENDING->value,
            CleaningScheduleStatus::APPROVED->value,
            CleaningScheduleStatus::RESCHEDULED->value,
        ];

        $query = CleaningSchedule::with(['tenant.room', 'room'])
            ->whereIn('status', $activeStatuses);

        if (in_array($statusFilter, $activeStatuses, true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = 'all';
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('note', 'like', "%{$search}%")
                    ->orWhereHas('tenant', function ($tq) use ($search) {
                        $tq->where('full_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('room', fn ($rq) => $rq->where('room_number', 'like', "%{$search}%"))
                    ->orWhereHas('tenant.room', fn ($trq) => $trq->where('room_number', 'like', "%{$search}%"));
            });
        }

        $schedules = $query->orderByDesc('created_at')->paginate(10)->withQueryString();

        $totalPending = CleaningSchedule::where('status', CleaningScheduleStatus::PENDING->value)->count();
        $totalApproved = CleaningSchedule::where('status', CleaningScheduleStatus::APPROVED->value)->count();
        $totalRescheduled = CleaningSchedule::where('status', CleaningScheduleStatus::RESCHEDULED->value)->count();
        $activeTotal = $totalPending + $totalApproved + $totalRescheduled;

        $stats = [
            'all' => $activeTotal,
            'pending' => $totalPending,
            'approved' => $totalApproved,
            'rescheduled' => $totalRescheduled,
        ];

        return view('pengurus.cleaning.index', compact(
            'schedules',
            'statusFilter',
            'search',
            'totalPending',
            'totalApproved',
            'totalRescheduled',
            'activeTotal',
            'stats'
        ));
    }

    public function report(Request $request)
    {
        $statusFilter = $request->query('status', 'all');
        $search = trim((string) $request->query('search', ''));

        $historyStatuses = [
            CleaningScheduleStatus::DONE->value,
            CleaningScheduleStatus::REJECTED->value,
        ];

        $query = CleaningSchedule::with(['tenant.room', 'room'])
            ->whereIn('status', $historyStatuses);

        if (in_array($statusFilter, $historyStatuses, true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = 'all';
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('note', 'like', "%{$search}%")
                    ->orWhere('rejection_reason', 'like', "%{$search}%")
                    ->orWhereHas('tenant', function ($tq) use ($search) {
                        $tq->where('full_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    })
                    ->orWhereHas('room', fn ($rq) => $rq->where('room_number', 'like', "%{$search}%"))
                    ->orWhereHas('tenant.room', fn ($trq) => $trq->where('room_number', 'like', "%{$search}%"));
            });
        }

        $schedules = $query->latest()->paginate(10)->withQueryString();

        $totalDone = CleaningSchedule::where('status', CleaningScheduleStatus::DONE->value)->count();
        $totalRejected = CleaningSchedule::where('status', CleaningScheduleStatus::REJECTED->value)->count();
        $totalHistory = $totalDone + $totalRejected;

        $stats = [
            'all' => $totalHistory,
            'done' => $totalDone,
            'rejected' => $totalRejected,
        ];

        return view('pengurus.cleaning.report', compact(
            'schedules',
            'statusFilter',
            'search',
            'stats'
        ));
    }


    
public function update(Request $request, CleaningSchedule $schedule)
{
    $validated = $request->validate([
        'status' => ['required', 'in:approved,rejected,rescheduled,done'],
        'rescheduled_date' => [
            'required_if:status,rescheduled',
            'nullable',
            'date',
            'after:today'
        ],
        'rescheduled_time' => [
            'required_if:status,rescheduled',
            'nullable',
            'date_format:H:i'
        ],
        'rejection_reason' => [
            'required_if:status,rejected',
            'nullable',
            'string',
            'max:1000'
        ],
        'note' => ['nullable', 'string'],
    ], [
        'rejection_reason.required_if' => 'Alasan penolakan wajib diisi.',
        'rejection_reason.max' => 'Alasan penolakan maksimal 1000 karakter.',
    ]);

    try {
        DB::transaction(function () use ($validated, $schedule) {

            DB::table('users')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            $schedule->refresh();

            if ($schedule->status !== CleaningScheduleStatus::PENDING) {
                throw new \RuntimeException(
                    'Permintaan ini sudah diproses oleh pengurus lain.'
                );
            }

            $targetDate = $validated['status'] === 'rescheduled'
                ? $validated['rescheduled_date']
                : $schedule->requested_date->format('Y-m-d');

            $targetTime = $validated['status'] === 'rescheduled'
                ? $validated['rescheduled_time']
                : substr($schedule->requested_time, 0, 5);

            if (in_array($validated['status'], ['approved', 'rescheduled'])) {
                $reviewStatuses = [
                    CleaningScheduleStatus::APPROVED->value,
                    CleaningScheduleStatus::RESCHEDULED->value,
                ];

                $conflict = CleaningSchedule::findConflictingSchedule(
                    $targetDate,
                    $targetTime,
                    $reviewStatuses,
                    $schedule->id
                );

                if ($conflict) {
                    $conflictAt = $conflict->effectiveDateTime();
                    $conflictTime = $conflictAt->format('H:i');
                    $nextAvailable = CleaningSchedule::findNextAvailableTime($conflictAt, $reviewStatuses, $schedule->id)->format('H:i');

                    throw new \RuntimeException(
                        "Jadwal tersebut bentrok dengan permintaan lain pada pukul {$conflictTime} WIB. Jadwal terdekat yang tersedia mulai pukul {$nextAvailable} WIB."
                    );
                }
            }

            $schedule->update([
                'status' => $validated['status'],

                'rescheduled_date' => $validated['status'] === 'rescheduled'
                    ? $validated['rescheduled_date']
                    : null,

                'rescheduled_time' => $validated['status'] === 'rescheduled'
                    ? $validated['rescheduled_time']
                    : null,

                'rejection_reason' => $validated['status'] === 'rejected'
                    ? $validated['rejection_reason']
                    : null,

                'note' => $validated['note'] ?? $schedule->note,
                'reviewed_by' => Auth::id(),
            ]);
        });

    } catch (\RuntimeException $e) {
        return redirect()
            ->route('pengurus.cleaning.index')
            ->with('error', $e->getMessage());
    }

    return redirect()
        ->route('pengurus.cleaning.index')
        ->with('success', 'Jadwal kebersihan berhasil diverifikasi.');
}


    public function markAsDone(CleaningSchedule $schedule)
    {
        if ($schedule->status !== CleaningScheduleStatus::APPROVED) {
            return redirect()
                ->route('pengurus.cleaning.index')
                ->with(
                    'error',
                    'Hanya jadwal yang sudah disetujui yang dapat ditandai selesai.'
                );
        }

        $schedule->update([
            'status' => CleaningScheduleStatus::DONE,
            'reviewed_by' => Auth::id(),
        ]);

        return redirect()
            ->route('pengurus.cleaning.index')
            ->with(
                'success',
                'Jadwal kebersihan berhasil ditandai sebagai selesai.'
            );
    }
}
