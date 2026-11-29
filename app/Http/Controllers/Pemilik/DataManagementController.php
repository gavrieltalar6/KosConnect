<?php

namespace App\Http\Controllers\Pemilik;

use App\Enums\CleaningScheduleStatus;
use App\Enums\DamageReportStatus;
use App\Enums\RoomTransferRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\CleaningSchedule;
use App\Models\DamageReport;
use App\Models\RoomTransferRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DataManagementController extends Controller
{
    public function index()
    {
        $cleaningTotal = CleaningSchedule::count();
        $cleaningActive = CleaningSchedule::whereIn('status', [
            CleaningScheduleStatus::PENDING,
            CleaningScheduleStatus::APPROVED,
            CleaningScheduleStatus::RESCHEDULED,
        ])->count();

        $damageTotal = DamageReport::count();
        $damageActive = DamageReport::whereIn('status', [
            DamageReportStatus::OPEN,
            DamageReportStatus::IN_PROGRESS,
        ])->count();

        $transferTotal = RoomTransferRequest::count();
        $transferActive = RoomTransferRequest::where('status', RoomTransferRequestStatus::PENDING)->count();

        $stats = [
            'cleaning' => [
                'total' => $cleaningTotal,
                'active' => $cleaningActive,
                'inactive' => $cleaningTotal - $cleaningActive,
            ],
            'damage' => [
                'total' => $damageTotal,
                'active' => $damageActive,
                'inactive' => $damageTotal - $damageActive,
            ],
            'transfer' => [
                'total' => $transferTotal,
                'active' => $transferActive,
                'inactive' => $transferTotal - $transferActive,
            ],
        ];

        return view('pemilik.data_management.index', compact('stats'));
    }

    public function destroyLogs(Request $request)
    {
        $validated = $request->validate([
            'category' => ['required', 'in:cleaning,damage,transfer'],
            'mode' => ['required', 'in:keep_active,all'],
        ], [
            'category.required' => 'Kategori log tidak valid.',
            'category.in' => 'Kategori log tidak dikenali.',
            'mode.required' => 'Pilih mode penghapusan terlebih dahulu.',
            'mode.in' => 'Mode penghapusan tidak valid.',
        ]);

        $category = $validated['category'];
        $mode = $validated['mode'];

        $deletedCount = DB::transaction(function () use ($category, $mode) {
            return match ($category) {
                'cleaning' => $mode === 'all'
                    ? CleaningSchedule::query()->delete()
                    : CleaningSchedule::whereIn('status', [
                        CleaningScheduleStatus::DONE,
                        CleaningScheduleStatus::REJECTED,
                    ])->delete(),

                'damage' => $mode === 'all'
                    ? DamageReport::query()->delete()
                    : DamageReport::whereIn('status', [
                        DamageReportStatus::RESOLVED,
                        DamageReportStatus::CANCELLED,
                    ])->delete(),

                'transfer' => $mode === 'all'
                    ? RoomTransferRequest::query()->delete()
                    : RoomTransferRequest::whereIn('status', [
                        RoomTransferRequestStatus::APPROVED,
                        RoomTransferRequestStatus::REJECTED,
                    ])->delete(),
            };
        });

        $categoryLabels = [
            'cleaning' => 'log pembersihan',
            'damage' => 'log kerusakan',
            'transfer' => 'log pindah kamar',
        ];

        $label = $categoryLabels[$category];

        if ($deletedCount === 0) {
            return redirect()->route('pemilik.data_management.index')
                ->with('error', "Tidak ada {$label} yang memenuhi kriteria untuk dihapus.");
        }

        $modeDesc = $mode === 'all'
            ? 'seluruh data telah dibersihkan'
            : 'data yang masih aktif tetap dipertahankan';

        return redirect()->route('pemilik.data_management.index')
            ->with('success', "Berhasil menghapus {$deletedCount} {$label} ({$modeDesc}).");
    }
}
