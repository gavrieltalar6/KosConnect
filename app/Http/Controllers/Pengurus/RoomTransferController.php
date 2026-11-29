<?php

namespace App\Http\Controllers\Pengurus;

use App\Enums\RoomStatus;
use App\Enums\RoomTransferRequestStatus;
use App\Http\Controllers\Controller;
use App\Models\RoomTransferRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class RoomTransferController extends Controller
{
    public function index(Request $request)
    {
        $query = RoomTransferRequest::with(['tenant.user', 'fromRoom', 'toRoom', 'processedBy']);

        // Filter status
        if ($request->filled('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        // Search
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('tenant', fn ($tq) => $tq->where('full_name', 'like', "%{$search}%"))
                  ->orWhereHas('fromRoom', fn ($rq) => $rq->where('room_number', 'like', "%{$search}%"))
                  ->orWhereHas('toRoom', fn ($rq) => $rq->where('room_number', 'like', "%{$search}%"));
            });
        }

        $transfers = $query->orderByRaw("CASE WHEN status = 'pending' THEN 0 ELSE 1 END")
            ->orderByDesc('created_at')
            ->paginate(15)
            ->withQueryString();

        $counts = [
            'all' => RoomTransferRequest::count(),
            'pending' => RoomTransferRequest::where('status', RoomTransferRequestStatus::PENDING)->count(),
            'approved' => RoomTransferRequest::where('status', RoomTransferRequestStatus::APPROVED)->count(),
            'rejected' => RoomTransferRequest::where('status', RoomTransferRequestStatus::REJECTED)->count(),
        ];

        return view('pengurus.transfers.index', compact('transfers', 'counts'));
    }

    public function approve(Request $request, RoomTransferRequest $transfer)
    {
        if ($transfer->status !== RoomTransferRequestStatus::PENDING) {
            return redirect()->back()
                ->with('error', 'Ajuan ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'move_date' => ['required', 'date', 'after_or_equal:today'],
        ], [
            'move_date.required' => 'Tanggal pindah wajib diisi.',
            'move_date.after_or_equal' => 'Tanggal pindah tidak boleh di masa lampau.',
        ]);

        $toRoom = $transfer->toRoom;

        // Cek apakah kamar tujuan tersedia
        if ($toRoom->status !== RoomStatus::AVAILABLE) {
            return redirect()->back()
                ->with('error', 'Kamar tujuan (' . $toRoom->room_number . ') sudah tidak tersedia. Silakan tolak ajuan ini atau minta penghuni memilih kamar lain.');
        }

        DB::transaction(function () use ($transfer, $validated) {
            $tenant = $transfer->tenant;
            $fromRoom = $transfer->fromRoom;
            $toRoom = $transfer->toRoom;

            // Update status ajuan
            $transfer->update([
                'status' => RoomTransferRequestStatus::APPROVED,
                'move_date' => $validated['move_date'],
                'processed_by' => Auth::id(),
            ]);

            // Pindahkan penghuni
            $tenant->update(['room_id' => $toRoom->id]);

            // Sinkronkan status kedua kamar
            $fromRoom->syncOccupancyStatus();
            $toRoom->syncOccupancyStatus();

            // Tolak semua ajuan pending lain yang mengincar kamar tujuan yang sama
            RoomTransferRequest::where('to_room_id', $toRoom->id)
                ->where('id', '!=', $transfer->id)
                ->where('status', RoomTransferRequestStatus::PENDING)
                ->update([
                    'status' => RoomTransferRequestStatus::REJECTED,
                    'rejection_reason' => 'Kamar tujuan sudah dialokasikan kepada penghuni lain yang disetujui lebih dahulu.',
                    'processed_by' => Auth::id(),
                ]);
        });

        return redirect()->route('pengurus.transfers.index')
            ->with('success', 'Ajuan pindah kamar berhasil disetujui. Penghuni ' . $transfer->tenant->full_name . ' akan dipindahkan pada tanggal yang ditentukan.');
    }

    public function reject(Request $request, RoomTransferRequest $transfer)
    {
        if ($transfer->status !== RoomTransferRequestStatus::PENDING) {
            return redirect()->back()
                ->with('error', 'Ajuan ini sudah diproses sebelumnya.');
        }

        $validated = $request->validate([
            'rejection_reason' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'rejection_reason.required' => 'Alasan penolakan wajib diisi.',
            'rejection_reason.min' => 'Alasan penolakan minimal 5 karakter.',
            'rejection_reason.max' => 'Alasan penolakan maksimal 1000 karakter.',
        ]);

        $transfer->update([
            'status' => RoomTransferRequestStatus::REJECTED,
            'rejection_reason' => $validated['rejection_reason'],
            'processed_by' => Auth::id(),
        ]);

        return redirect()->route('pengurus.transfers.index')
            ->with('success', 'Ajuan pindah kamar dari ' . $transfer->tenant->full_name . ' telah ditolak.');
    }
}
