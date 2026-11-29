@extends('layouts.app')
@section('title', 'Ajuan Pindah Kamar')
@section('header', 'Ajuan Pindah Kamar')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    {{-- Card Info Kamar Saat Ini --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-lg font-bold shrink-0">
                    {{ $tenant->room->room_number ?? '?' }}
                </div>
                <div>
                    <h3 class="text-sm font-bold text-gray-900">Kamar Anda Saat Ini</h3>
                    <p class="text-xs text-gray-500 mt-0.5">
                        Lantai {{ $tenant->room->floor ?? '-' }} &bull;
                        Rp {{ number_format($tenant->room->monthly_price ?? 0, 0, ',', '.') }}/bulan
                    </p>
                </div>
            </div>

            @if($pendingRequest)
                <span class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 shrink-0">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    Ajuan sedang diproses
                </span>
            @endif
        </div>
    </div>

    {{-- Form Ajukan Pindah (hanya jika tidak ada pending) --}}
    @if(!$pendingRequest)
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="bg-indigo-700 px-6 py-4 flex items-center gap-2.5 text-white">
            <svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
            </svg>
            <div>
                <h4 class="text-base font-bold text-white">Ajukan Pindah Kamar</h4>
                <p class="text-xs text-indigo-100">Pilih kamar tujuan dan sampaikan alasan Anda.</p>
            </div>
        </div>

        <form action="{{ route('penghuni.transfers.store') }}" method="POST">
            @csrf
            <div class="p-6 space-y-5">
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Pilih Kamar Tujuan --}}
                <div>
                    <label for="to_room_id" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Kamar Tujuan <span class="text-red-500">*</span>
                    </label>
                    @if($availableRooms->isEmpty())
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-4 text-xs text-amber-800">
                            Saat ini tidak ada kamar yang tersedia untuk pindah. Silakan coba lagi nanti.
                        </div>
                    @else
                        <select id="to_room_id" name="to_room_id" required
                                class="block w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                            <option value="">— Pilih Kamar Tujuan —</option>
                            @foreach($availableRooms as $room)
                                <option value="{{ $room->id }}" {{ old('to_room_id') == $room->id ? 'selected' : '' }}>
                                    Kamar {{ $room->room_number }} — Lantai {{ $room->floor }} — Rp {{ number_format($room->monthly_price, 0, ',', '.') }}/bln
                                </option>
                            @endforeach
                        </select>
                    @endif
                </div>

                {{-- Alasan Pindah --}}
                <div>
                    <label for="reason" class="block text-sm font-semibold text-gray-700 mb-1.5">
                        Alasan Pindah Kamar <span class="text-red-500">*</span>
                    </label>
                    <textarea id="reason" name="reason" rows="4" required minlength="10" maxlength="1000"
                              placeholder="Jelaskan alasan Anda ingin pindah kamar (min. 10 karakter)..."
                              class="block w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition resize-y">{{ old('reason') }}</textarea>
                    <p class="text-xs text-gray-400 mt-1">Minimal 10 karakter. Jelaskan dengan jelas agar pengurus dapat meninjau dengan baik.</p>
                </div>
            </div>

            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <a href="{{ route('penghuni.dashboard') }}" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-semibold rounded-lg transition">
                    Batal
                </a>
                @if(!$availableRooms->isEmpty())
                    <button type="submit" class="px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition hover:scale-105 active:scale-95 cursor-pointer">
                        Kirim Ajuan
                    </button>
                @endif
            </div>
        </form>
    </div>
    @else
    {{-- Info ajuan yang sedang pending --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="bg-amber-500 px-6 py-4 flex items-center gap-2.5 text-white">
            <svg class="w-5 h-5 text-amber-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
            </svg>
            <div>
                <h4 class="text-base font-bold text-white">Ajuan Sedang Diproses</h4>
                <p class="text-xs text-amber-50">Anda sudah memiliki ajuan aktif. Tunggu keputusan atau batalkan dahulu.</p>
            </div>
        </div>
        <div class="p-6 space-y-3">
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar Asal</span>
                    <p class="font-bold text-gray-900 mt-0.5">Kamar {{ $pendingRequest->fromRoom->room_number }}</p>
                </div>
                <div>
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar Tujuan</span>
                    <p class="font-bold text-gray-900 mt-0.5">Kamar {{ $pendingRequest->toRoom->room_number }}</p>
                </div>
            </div>
            <div>
                <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Alasan</span>
                <p class="text-sm text-gray-700 mt-0.5">{{ $pendingRequest->reason }}</p>
            </div>
            <div class="text-xs text-gray-400">Diajukan pada {{ $pendingRequest->created_at->format('d M Y, H:i') }}</div>

            <form action="{{ route('penghuni.transfers.cancel', $pendingRequest) }}" method="POST" class="pt-2">
                @csrf
                @method('DELETE')
                <button type="submit"
                        onclick="return confirm('Yakin ingin membatalkan ajuan pindah kamar ini?')"
                        class="inline-flex items-center gap-2 px-4 py-2 bg-white hover:bg-red-50 text-red-600 border border-red-200 hover:border-red-300 text-xs font-bold rounded-lg shadow-2xs transition cursor-pointer">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                    Batalkan Ajuan
                </button>
            </form>
        </div>
    </div>
    @endif

    {{-- Riwayat Ajuan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-900">Riwayat Ajuan Pindah Kamar</h3>
            <p class="text-xs text-gray-500 mt-0.5">Daftar semua ajuan pindah kamar yang pernah Anda kirimkan.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50/75">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Ajuan</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar Asal</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar Tujuan</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Detail</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($requests as $req)
                    <tr class="hover:bg-gray-50/80 transition-colors">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-sm font-semibold text-gray-800">{{ $req->created_at->format('d M Y') }}</div>
                            <div class="text-[11px] text-gray-400">{{ $req->created_at->format('H:i') }}</div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-gray-900">Kamar {{ $req->fromRoom->room_number }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <span class="text-sm font-bold text-gray-900">Kamar {{ $req->toRoom->room_number }}</span>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($req->status === \App\Enums\RoomTransferRequestStatus::PENDING)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Diajukan
                                </span>
                            @elseif($req->status === \App\Enums\RoomTransferRequestStatus::APPROVED)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    Disetujui
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                    Ditolak
                                </span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <button type="button"
                                    onclick="openDetailModal({{ $req->id }})"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold rounded-lg border border-indigo-200 transition cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                Detail
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">
                            Belum ada riwayat ajuan pindah kamar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $requests->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Modal Detail --}}
@foreach($requests as $req)
<div id="detailModal-{{ $req->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <div class="detailBackdrop fixed inset-0 bg-gray-900/60 backdrop-blur-xs opacity-0 transition-opacity duration-300" onclick="closeDetailModal({{ $req->id }})"></div>
        <div class="detailPanel relative bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden text-left transform opacity-0 scale-95 translate-y-4 transition-all duration-300">
            {{-- Header --}}
            <div class="bg-indigo-700 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-white">Detail Ajuan Pindah Kamar</h3>
                </div>
                <button type="button" onclick="closeDetailModal({{ $req->id }})" class="text-indigo-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            {{-- Body --}}
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar Asal</span>
                        <p class="text-sm font-bold text-gray-900 mt-0.5">Kamar {{ $req->fromRoom->room_number }}</p>
                        <p class="text-[11px] text-gray-500">Lantai {{ $req->fromRoom->floor }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar Tujuan</span>
                        <p class="text-sm font-bold text-gray-900 mt-0.5">Kamar {{ $req->toRoom->room_number }}</p>
                        <p class="text-[11px] text-gray-500">Lantai {{ $req->toRoom->floor }} &bull; Rp {{ number_format($req->toRoom->monthly_price, 0, ',', '.') }}/bln</p>
                    </div>
                </div>

                <div>
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Alasan Pindah</span>
                    <p class="text-sm text-gray-700 mt-0.5 leading-relaxed">{{ $req->reason }}</p>
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</span>
                        <div class="mt-1">
                            @if($req->status === \App\Enums\RoomTransferRequestStatus::PENDING)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">Diajukan</span>
                            @elseif($req->status === \App\Enums\RoomTransferRequestStatus::APPROVED)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">Disetujui</span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-red-50 text-red-700 border border-red-200">Ditolak</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Ajuan</span>
                        <p class="text-sm font-semibold text-gray-800 mt-0.5">{{ $req->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>

                @if($req->status === \App\Enums\RoomTransferRequestStatus::APPROVED && $req->move_date)
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3.5">
                    <span class="text-xs font-bold text-emerald-800 uppercase tracking-wider">Tanggal Pindah</span>
                    <p class="text-sm font-bold text-emerald-900 mt-0.5">{{ $req->move_date->format('d M Y') }}</p>
                    @if($req->processedBy)
                        <p class="text-[11px] text-emerald-700 mt-1">Disetujui oleh: {{ $req->processedBy->name }}</p>
                    @endif
                </div>
                @endif

                @if($req->status === \App\Enums\RoomTransferRequestStatus::REJECTED && $req->rejection_reason)
                <div class="bg-red-50 border border-red-200 rounded-xl p-3.5">
                    <span class="text-xs font-bold text-red-800 uppercase tracking-wider">Alasan Penolakan</span>
                    <p class="text-sm text-red-700 mt-0.5 leading-relaxed">{{ $req->rejection_reason }}</p>
                    @if($req->processedBy)
                        <p class="text-[11px] text-red-600 mt-1">Ditolak oleh: {{ $req->processedBy->name }}</p>
                    @endif
                </div>
                @endif
            </div>
            {{-- Footer --}}
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="closeDetailModal({{ $req->id }})"
                        class="px-4 py-2 text-xs font-bold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
    function openDetailModal(id) {
        const modal = document.getElementById('detailModal-' + id);
        if (!modal) return;
        const backdrop = modal.querySelector('.detailBackdrop');
        const panel = modal.querySelector('.detailPanel');
        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                panel.classList.remove('opacity-0', 'scale-95', 'translate-y-4');
                panel.classList.add('opacity-100', 'scale-100', 'translate-y-0');
            });
        });
    }

    function closeDetailModal(id) {
        const modal = document.getElementById('detailModal-' + id);
        if (!modal) return;
        const backdrop = modal.querySelector('.detailBackdrop');
        const panel = modal.querySelector('.detailPanel');
        backdrop.classList.add('opacity-0');
        panel.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
        panel.classList.add('opacity-0', 'scale-95', 'translate-y-4');
        setTimeout(() => modal.classList.add('hidden'), 300);
    }
</script>
@endsection
