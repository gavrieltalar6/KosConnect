<?php

namespace App\Http\Controllers\Penghuni;

use App\Enums\RoomStatus;
use App\Enums\RoomTransferRequestStatus;
use App\Enums\TenantStatus;
use App\Http\Controllers\Controller;
use App\Models\Room;
use App\Models\RoomTransferRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoomTransferController extends Controller
{
    public function index()
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Profil penghuni belum terdaftar.');
        }

        $requests = RoomTransferRequest::with(['fromRoom', 'toRoom', 'processedBy'])
            ->where('tenant_id', $tenant->id)
            ->orderByDesc('created_at')
            ->paginate(10);

        $pendingRequest = RoomTransferRequest::where('tenant_id', $tenant->id)
            ->where('status', RoomTransferRequestStatus::PENDING)
            ->first();

        // Daftar kamar yang bisa dipilih (selain kamar saat ini)
        $availableRooms = Room::where('id', '!=', $tenant->room_id)
            ->where('status', RoomStatus::AVAILABLE)
            ->orderBy('room_number')
            ->get();

        return view('penghuni.transfers.index', compact('tenant', 'requests', 'pendingRequest', 'availableRooms'));
    }

    public function store(Request $request)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant || $tenant->status !== TenantStatus::ACTIVE) {
            return redirect()->route('penghuni.dashboard')
                ->with('error', 'Hanya penghuni aktif yang dapat mengajukan pindah kamar.');
        }

        // Cek apakah masih punya ajuan pending
        $existing = RoomTransferRequest::where('tenant_id', $tenant->id)
            ->where('status', RoomTransferRequestStatus::PENDING)
            ->exists();

        if ($existing) {
            return redirect()->back()
                ->with('error', 'Anda masih memiliki ajuan pindah kamar yang sedang diproses. Tunggu keputusan terlebih dahulu.');
        }

        $validated = $request->validate([
            'to_room_id' => ['required', 'exists:rooms,id'],
            'reason' => ['required', 'string', 'min:10', 'max:1000'],
        ], [
            'to_room_id.required' => 'Pilih kamar tujuan.',
            'to_room_id.exists' => 'Kamar tujuan tidak ditemukan.',
            'reason.required' => 'Alasan pindah kamar wajib diisi.',
            'reason.min' => 'Alasan pindah kamar minimal 10 karakter.',
            'reason.max' => 'Alasan pindah kamar maksimal 1000 karakter.',
        ]);

        if ((int) $validated['to_room_id'] === (int) $tenant->room_id) {
            return redirect()->back()
                ->with('error', 'Kamar tujuan tidak boleh sama dengan kamar Anda saat ini.');
        }

        RoomTransferRequest::create([
            'tenant_id' => $tenant->id,
            'from_room_id' => $tenant->room_id,
            'to_room_id' => $validated['to_room_id'],
            'reason' => $validated['reason'],
            'status' => RoomTransferRequestStatus::PENDING,
        ]);

        return redirect()->route('penghuni.transfers.index')
            ->with('success', 'Ajuan pindah kamar berhasil dikirim. Mohon tunggu keputusan dari pengurus.');
    }

    public function cancel(RoomTransferRequest $transfer)
    {
        $tenant = Auth::user()->tenant;

        if (!$tenant || $transfer->tenant_id !== $tenant->id) {
            abort(403);
        }

        if ($transfer->status !== RoomTransferRequestStatus::PENDING) {
            return redirect()->back()
                ->with('error', 'Hanya ajuan yang berstatus Diajukan yang dapat dibatalkan.');
        }

        $transfer->delete();

        return redirect()->route('penghuni.transfers.index')
            ->with('success', 'Ajuan pindah kamar berhasil dibatalkan.');
    }
}
