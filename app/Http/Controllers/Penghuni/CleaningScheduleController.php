<?php

namespace App\Http\Controllers\Penghuni;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\CleaningSchedule;
use App\Enums\CleaningScheduleStatus;
use App\Enums\PresenceStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CleaningScheduleController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;

        // Periksa apakah penghuni memiliki kamar aktif
        $hasActiveRoom = $tenant && !empty($tenant->room_id);

        if ($hasActiveRoom) {
            $schedules = CleaningSchedule::where('tenant_id', $tenant->id)
                ->whereIn('status', [
                    CleaningScheduleStatus::PENDING->value,
                    CleaningScheduleStatus::APPROVED->value,
                    CleaningScheduleStatus::RESCHEDULED->value,
                ])
                ->orderByDesc('created_at')
                ->paginate(10);
        } else {
            $schedules = collect();
        }

        return view('penghuni.cleaning.index', compact(
            'schedules',
            'hasActiveRoom'
        ));
    }

    public function report()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Akun ini belum terhubung dengan data penghuni.');
        }

        $schedules = CleaningSchedule::where('tenant_id', $tenant->id)
            ->whereIn('status', [
                CleaningScheduleStatus::DONE->value,
                CleaningScheduleStatus::REJECTED->value,
            ])
            ->latest()
            ->paginate(10);

        return view('penghuni.cleaning.report', compact('schedules'));
    }

    public function create()
    {
        $tenant = Auth::user()->tenant;

        // Cegah penghuni tanpa kamar membuka form pengajuan
        if (!$tenant || empty($tenant->room_id)) {
            return redirect()
                ->route('penghuni.cleaning.index')
                ->with('error', 'Anda belum terdaftar pada kamar aktif. Harap hubungi pengurus atau pemilik kos sebelum membuat permintaan pembersihan kamar.');
        }

        $bookedSlotsByDate = $this->getBookedSlotsByDate();

        return view('penghuni.cleaning.create', compact('bookedSlotsByDate'));
    }

    public function store(Request $request)
    {
        $tenant = Auth::user()->tenant;

        // Validasi kamar dilakukan sebelum menyimpan pengajuan
        if (!$tenant || empty($tenant->room_id)) {
            return redirect()
                ->route('penghuni.cleaning.index')
                ->with('error', 'Anda belum terdaftar pada kamar aktif. Harap hubungi pengurus atau pemilik kos sebelum membuat permintaan pembersihan kamar.');
        }

        $validated = $request->validate([
            'requested_date' => ['required', 'date', 'after_or_equal:today'],
            'requested_time' => ['required', 'date_format:H:i'],
            'presence_status' => ['required', 'in:occupied,vacant'],
            'note' => ['nullable', 'string'],
        ], [
            'requested_date.after_or_equal' => 'Tanggal pengajuan tidak boleh sebelum hari ini.',
            'requested_date.required' => 'Tanggal pembersihan wajib diisi.',
            'requested_time.required' => 'Waktu pembersihan wajib diisi.',
            'presence_status.required' => 'Status keberadaan wajib dipilih.',
        ]);

        $activeStatuses = [
            CleaningScheduleStatus::PENDING->value,
            CleaningScheduleStatus::APPROVED->value,
            CleaningScheduleStatus::RESCHEDULED->value,
        ];

        // Periksa jeda minimal 20 menit dengan jadwal aktif penghuni lain
        $conflict = CleaningSchedule::findConflictingSchedule(
            $validated['requested_date'],
            $validated['requested_time'],
            $activeStatuses
        );

        if ($conflict) {
            $conflictAt = $conflict->effectiveDateTime();
            $conflictTime = $conflictAt->format('H:i');
            $nextAvailable = CleaningSchedule::findNextAvailableTime($conflictAt, $activeStatuses);
            $nextLabel = $nextAvailable->isSameDay($conflictAt)
                ? 'mulai pukul ' . $nextAvailable->format('H:i') . ' WIB'
                : 'pada ' . $nextAvailable->translatedFormat('d M Y') . ' pukul ' . $nextAvailable->format('H:i') . ' WIB';

            return back()->withInput()
                ->with('error', "Pengajuan gagal! Sudah ada jadwal pada pukul {$conflictTime} WIB. Jadwal terdekat yang masih tersedia adalah {$nextLabel}.");
        }

        CleaningSchedule::create([
            'tenant_id' => $tenant->id,
            'room_id' => $tenant->room_id,
            'requested_date' => $validated['requested_date'],
            'requested_time' => $validated['requested_time'],
            'presence_status' => $validated['presence_status'],
            'status' => CleaningScheduleStatus::PENDING->value,
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()
            ->route('penghuni.cleaning.index')
            ->with('success', 'Pengajuan pembersihan kamar berhasil dikirim.');
    }

    public function edit(CleaningSchedule $schedule)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant || empty($tenant->room_id)) {
            return redirect()
                ->route('penghuni.cleaning.index')
                ->with('error', 'Anda belum terdaftar pada kamar aktif.');
        }

        if ($schedule->tenant_id !== $tenant->id) {
            abort(403);
        }

        if ($schedule->status !== CleaningScheduleStatus::PENDING) {
            return redirect()->route('penghuni.cleaning.index')
                ->with('error', 'Jadwal yang sudah diproses tidak dapat diubah.');
        }

        $bookedSlotsByDate = $this->getBookedSlotsByDate($schedule->id);

        return view('penghuni.cleaning.edit', compact('schedule', 'bookedSlotsByDate'));
    }

    public function update(Request $request, CleaningSchedule $schedule)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant || empty($tenant->room_id)) {
            return redirect()
                ->route('penghuni.cleaning.index')
                ->with('error', 'Anda belum terdaftar pada kamar aktif.');
        }

        if ($schedule->tenant_id !== $tenant->id) {
            abort(403);
        }

        if ($schedule->status !== CleaningScheduleStatus::PENDING) {
            return redirect()->route('penghuni.cleaning.index')
                ->with('error', 'Jadwal yang sudah diproses tidak dapat diubah.');
        }

        $validated = $request->validate([
            'requested_date' => ['required', 'date', 'after_or_equal:today'],
            'requested_time' => ['required', 'date_format:H:i'],
            'presence_status' => ['required', 'in:occupied,vacant'],
            'note' => ['nullable', 'string'],
        ], [
            'requested_date.after_or_equal' => 'Tanggal pengajuan tidak boleh sebelum hari ini.',
            'requested_date.required' => 'Tanggal pembersihan wajib diisi.',
            'requested_time.required' => 'Waktu pembersihan wajib diisi.',
            'presence_status.required' => 'Status keberadaan wajib dipilih.',
        ]);

        $activeStatuses = [
            CleaningScheduleStatus::PENDING->value,
            CleaningScheduleStatus::APPROVED->value,
            CleaningScheduleStatus::RESCHEDULED->value,
        ];

        $conflict = CleaningSchedule::findConflictingSchedule(
            $validated['requested_date'],
            $validated['requested_time'],
            $activeStatuses,
            $schedule->id
        );

        if ($conflict) {
            $conflictAt = $conflict->effectiveDateTime();
            $conflictTime = $conflictAt->format('H:i');
            $nextAvailable = CleaningSchedule::findNextAvailableTime($conflictAt, $activeStatuses, $schedule->id);
            $nextLabel = $nextAvailable->isSameDay($conflictAt)
                ? 'mulai pukul ' . $nextAvailable->format('H:i') . ' WIB'
                : 'pada ' . $nextAvailable->translatedFormat('d M Y') . ' pukul ' . $nextAvailable->format('H:i') . ' WIB';

            return back()->withInput()
                ->with('error', "Perubahan jadwal gagal! Sudah ada jadwal pada pukul {$conflictTime} WIB. Jadwal terdekat yang masih tersedia adalah {$nextLabel}.");
        }

        $schedule->update([
            'requested_date' => $validated['requested_date'],
            'requested_time' => $validated['requested_time'],
            'presence_status' => PresenceStatus::from($validated['presence_status']),
            'note' => $validated['note'] ?? null,
        ]);

        return redirect()->route('penghuni.cleaning.index')
            ->with('success', 'Jadwal kebersihan berhasil diperbarui.');
    }

    public function destroy(CleaningSchedule $schedule)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant || empty($tenant->room_id)) {
            return redirect()
                ->route('penghuni.cleaning.index')
                ->with('error', 'Anda belum terdaftar pada kamar aktif.');
        }

        if ($schedule->tenant_id !== $tenant->id) {
            abort(403);
        }

        if ($schedule->status !== CleaningScheduleStatus::PENDING) {
            return redirect()->route('penghuni.cleaning.index')
                ->with('error', 'Jadwal yang sudah diproses tidak dapat dihapus.');
        }

        $schedule->delete();

        return redirect()->route('penghuni.cleaning.index')
            ->with('success', 'Jadwal kebersihan berhasil dibatalkan.');
    }

    /**
     * Ambil daftar jam yang sudah terisi per tanggal (tanpa membocorkan identitas penghuni).
     */
    private function getBookedSlotsByDate(?int $excludeId = null): array
    {
        $schedules = CleaningSchedule::query()
            ->whereIn('status', [
                CleaningScheduleStatus::PENDING->value,
                CleaningScheduleStatus::APPROVED->value,
                CleaningScheduleStatus::RESCHEDULED->value,
            ])
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->where(function ($q) {
                $today = now()->toDateString();
                $q->whereDate('requested_date', '>=', $today)
                    ->orWhereDate('rescheduled_date', '>=', $today);
            })
            ->get();

        $grouped = [];
        foreach ($schedules as $item) {
            $dt = $item->effectiveDateTime();
            $grouped[$dt->format('Y-m-d')][] = $dt->format('H:i');
        }

        foreach ($grouped as $date => $times) {
            $unique = array_values(array_unique($times));
            sort($unique);
            $grouped[$date] = $unique;
        }

        return $grouped;
    }
}
