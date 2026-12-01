@extends('layouts.app')
@section('title', 'Ajuan Pindah Kamar')
@section('header', 'Ajuan Pindah Kamar')

@section('content')
<div class="space-y-6">

    {{-- Filter Tabs & Search --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-5">
        <form action="{{ route('pengurus.transfers.index') }}" method="GET" class="flex flex-col sm:flex-row sm:items-center gap-4">
            {{-- Status Tabs --}}
            <div class="flex items-center gap-1.5 flex-wrap">
                @php
                    $currentStatus = request('status', 'all');
                    $tabs = [
                        'all' => [
                            'label' => 'Semua',
                            'count' => $counts['all'],
                            'active' => 'bg-indigo-600 text-white border-indigo-600 shadow-xs',
                            'inactive' => 'bg-gray-100 text-gray-600 border-gray-200 hover:bg-gray-200',
                            'badgeActive' => 'bg-white/20 text-white',
                            'badgeInactive' => 'bg-gray-200 text-gray-700',
                        ],
                        'pending' => [
                            'label' => 'Diajukan',
                            'count' => $counts['pending'],
                            'active' => 'bg-amber-500 text-white border-amber-500 shadow-xs',
                            'inactive' => 'bg-amber-50 text-amber-700 border-amber-200 hover:bg-amber-100',
                            'badgeActive' => 'bg-white/25 text-white',
                            'badgeInactive' => 'bg-amber-200/70 text-amber-800',
                        ],
                        'approved' => [
                            'label' => 'Disetujui',
                            'count' => $counts['approved'],
                            'active' => 'bg-emerald-600 text-white border-emerald-600 shadow-xs',
                            'inactive' => 'bg-emerald-50 text-emerald-700 border-emerald-200 hover:bg-emerald-100',
                            'badgeActive' => 'bg-white/20 text-white',
                            'badgeInactive' => 'bg-emerald-200/70 text-emerald-800',
                        ],
                        'rejected' => [
                            'label' => 'Ditolak',
                            'count' => $counts['rejected'],
                            'active' => 'bg-red-600 text-white border-red-600 shadow-xs',
                            'inactive' => 'bg-red-50 text-red-700 border-red-200 hover:bg-red-100',
                            'badgeActive' => 'bg-white/20 text-white',
                            'badgeInactive' => 'bg-red-200/70 text-red-800',
                        ],
                    ];
                @endphp
                @foreach($tabs as $key => $tab)
                    <button type="submit" name="status" value="{{ $key }}"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-bold border transition cursor-pointer
                            {{ $currentStatus === $key ? $tab['active'] : $tab['inactive'] }}">
                        {{ $tab['label'] }}
                        <span class="px-1.5 py-0.5 rounded-md text-[10px] font-black {{ $currentStatus === $key ? $tab['badgeActive'] : $tab['badgeInactive'] }}">
                            {{ $tab['count'] }}
                        </span>
                    </button>
                @endforeach
            </div>

            {{-- Search --}}
            <div class="sm:ml-auto relative">
                <input type="text" name="search" value="{{ request('search') }}"
                       placeholder="Cari nama, kamar..."
                       class="pl-9 pr-4 py-2 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition w-full sm:w-64">
                <svg class="w-4 h-4 text-gray-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                </svg>
            </div>
        </form>
    </div>

    {{-- Tabel Ajuan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="p-5 border-b border-gray-100">
            <h3 class="text-base font-bold text-gray-900">Daftar Ajuan Pindah Kamar</h3>
            <p class="text-xs text-gray-500 mt-0.5">Tinjau, setujui, atau tolak ajuan pindah kamar dari penghuni.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50/75">
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Penghuni</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar Asal → Tujuan</th>
                        <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Alasan</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($transfers as $transfer)
                    @php
                        $isPending = $transfer->status === \App\Enums\RoomTransferRequestStatus::PENDING;
                        $isApproved = $transfer->status === \App\Enums\RoomTransferRequestStatus::APPROVED;
                        $isRejected = $transfer->status === \App\Enums\RoomTransferRequestStatus::REJECTED;
                    @endphp
                    <tr class="hover:bg-gray-50/80 transition-colors {{ $isPending ? 'bg-amber-50/30' : '' }}">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <div class="w-9 h-9 rounded-xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-sm font-bold shrink-0">
                                    {{ strtoupper(substr($transfer->tenant->full_name ?? '?', 0, 1)) }}
                                </div>
                                <div>
                                    <div class="text-sm font-bold text-gray-900">{{ $transfer->tenant->full_name }}</div>
                                    <div class="text-[11px] text-gray-500">{{ $transfer->created_at->format('d M Y, H:i') }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            <div class="inline-flex items-center gap-2 text-sm">
                                <span class="font-bold text-gray-900 bg-gray-100 px-2.5 py-1 rounded-lg">{{ $transfer->fromRoom->room_number }}</span>
                                <svg class="w-4 h-4 text-indigo-500 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                                </svg>
                                <span class="font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-200">{{ $transfer->toRoom->room_number }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <p class="text-xs text-gray-600 max-w-xs truncate" title="{{ $transfer->reason }}">{{ $transfer->reason }}</p>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-center">
                            @if($isPending)
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    Diajukan
                                </span>
                            @elseif($isApproved)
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
                            @if($isPending)
                                <div class="inline-flex items-center gap-1.5">
                                    <button type="button" onclick="openApproveModal({{ $transfer->id }})"
                                            class="px-3 py-1.5 bg-emerald-50 hover:bg-emerald-100 text-emerald-700 text-xs font-bold rounded-lg border border-emerald-200 transition cursor-pointer">
                                        Setujui
                                    </button>
                                    <button type="button" onclick="openRejectModal({{ $transfer->id }})"
                                            class="px-3 py-1.5 bg-red-50 hover:bg-red-100 text-red-700 text-xs font-bold rounded-lg border border-red-200 transition cursor-pointer">
                                        Tolak
                                    </button>
                                </div>
                            @else
                                <button type="button" onclick="openReviewDetailModal({{ $transfer->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold rounded-lg border border-indigo-200 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/></svg>
                                    Detail
                                </button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-sm text-gray-500">
                            Tidak ada data ajuan pindah kamar.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($transfers->hasPages())
        <div class="p-4 border-t border-gray-100">
            {{ $transfers->links() }}
        </div>
        @endif
    </div>
</div>

{{-- Modal Setujui --}}
@foreach($transfers->where('status', \App\Enums\RoomTransferRequestStatus::PENDING) as $transfer)
<div id="approveModal-{{ $transfer->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <div class="approveBackdrop fixed inset-0 bg-gray-900/60 backdrop-blur-xs opacity-0 transition-opacity duration-300" onclick="closeApproveModal({{ $transfer->id }})"></div>
        <div class="approvePanel relative bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden text-left transform opacity-0 scale-95 translate-y-4 transition-all duration-300">
            <div class="bg-indigo-700 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-emerald-400/30 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-white">Setujui Pindah Kamar</h3>
                </div>
                <button type="button" onclick="closeApproveModal({{ $transfer->id }})" class="text-indigo-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('pengurus.transfers.approve', $transfer) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-4">
                    <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-4 text-sm">
                        <p class="font-bold text-gray-900">{{ $transfer->tenant->full_name }}</p>
                        <p class="text-xs text-gray-600 mt-1">
                            Kamar <strong>{{ $transfer->fromRoom->room_number }}</strong> → Kamar <strong>{{ $transfer->toRoom->room_number }}</strong>
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Tanggal Pindah <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="move_date" required
                               min="{{ date('Y-m-d') }}"
                               value="{{ date('Y-m-d') }}"
                               class="block w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                        <p class="text-xs text-gray-400 mt-1">Tentukan kapan penghuni harus pindah ke kamar tujuan.</p>
                    </div>

                    <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 text-xs text-amber-800 leading-relaxed">
                        <strong>Perhatian:</strong> Menyetujui ajuan ini akan langsung memindahkan data penghuni ke kamar tujuan dan menolak otomatis semua ajuan pending lain yang mengincar kamar yang sama.
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeApproveModal({{ $transfer->id }})" class="px-4 py-2 text-xs font-bold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-emerald-600 hover:bg-emerald-700 rounded-lg shadow-sm transition cursor-pointer">Setujui Pindah Kamar</button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal Tolak --}}
<div id="rejectModal-{{ $transfer->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <div class="rejectBackdrop fixed inset-0 bg-gray-900/60 backdrop-blur-xs opacity-0 transition-opacity duration-300" onclick="closeRejectModal({{ $transfer->id }})"></div>
        <div class="rejectPanel relative bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden text-left transform opacity-0 scale-95 translate-y-4 transition-all duration-300">
            <div class="bg-indigo-700 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-red-400/30 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-white">Tolak Ajuan Pindah Kamar</h3>
                </div>
                <button type="button" onclick="closeRejectModal({{ $transfer->id }})" class="text-indigo-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form action="{{ route('pengurus.transfers.reject', $transfer) }}" method="POST">
                @csrf
                @method('PUT')
                <div class="p-6 space-y-4">
                    <div class="bg-red-50 border border-red-200 rounded-xl p-4 text-sm">
                        <p class="font-bold text-gray-900">{{ $transfer->tenant->full_name }}</p>
                        <p class="text-xs text-gray-600 mt-1">
                            Kamar <strong>{{ $transfer->fromRoom->room_number }}</strong> → Kamar <strong>{{ $transfer->toRoom->room_number }}</strong>
                        </p>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1.5">
                            Alasan Penolakan <span class="text-red-500">*</span>
                        </label>
                        <textarea name="rejection_reason" rows="3" required minlength="5" maxlength="1000"
                                  placeholder="Jelaskan alasan penolakan..."
                                  class="block w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition resize-y"></textarea>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeRejectModal({{ $transfer->id }})" class="px-4 py-2 text-xs font-bold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition cursor-pointer">Batal</button>
                    <button type="submit" class="px-4 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-sm transition cursor-pointer">Tolak Ajuan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach

{{-- Modal Detail (untuk yang sudah diproses) --}}
@foreach($transfers->where('status', '!=', \App\Enums\RoomTransferRequestStatus::PENDING) as $transfer)
<div id="reviewDetailModal-{{ $transfer->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <div class="rdBackdrop fixed inset-0 bg-gray-900/60 backdrop-blur-xs opacity-0 transition-opacity duration-300" onclick="closeReviewDetailModal({{ $transfer->id }})"></div>
        <div class="rdPanel relative bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden text-left transform opacity-0 scale-95 translate-y-4 transition-all duration-300">
            <div class="bg-indigo-700 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                    </div>
                    <h3 class="text-base font-bold text-white">Detail Ajuan</h3>
                </div>
                <button type="button" onclick="closeReviewDetailModal({{ $transfer->id }})" class="text-indigo-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>
            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Penghuni</span>
                        <p class="font-bold text-gray-900 mt-0.5">{{ $transfer->tenant->full_name }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal Ajuan</span>
                        <p class="font-semibold text-gray-800 mt-0.5">{{ $transfer->created_at->format('d M Y, H:i') }}</p>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar Asal</span>
                        <p class="font-bold text-gray-900 mt-0.5">Kamar {{ $transfer->fromRoom->room_number }}</p>
                    </div>
                    <div>
                        <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar Tujuan</span>
                        <p class="font-bold text-gray-900 mt-0.5">Kamar {{ $transfer->toRoom->room_number }}</p>
                    </div>
                </div>
                <div>
                    <span class="text-xs font-semibold text-gray-500 uppercase tracking-wider">Alasan Pindah</span>
                    <p class="text-sm text-gray-700 mt-0.5 leading-relaxed">{{ $transfer->reason }}</p>
                </div>

                @if($transfer->status === \App\Enums\RoomTransferRequestStatus::APPROVED && $transfer->move_date)
                <div class="bg-emerald-50 border border-emerald-200 rounded-xl p-3.5">
                    <span class="text-xs font-bold text-emerald-800 uppercase">Disetujui — Tanggal Pindah</span>
                    <p class="text-sm font-bold text-emerald-900 mt-0.5">{{ $transfer->move_date->format('d M Y') }}</p>
                    @if($transfer->processedBy)
                        <p class="text-[11px] text-emerald-700 mt-1">Oleh: {{ $transfer->processedBy->name }}</p>
                    @endif
                </div>
                @endif

                @if($transfer->status === \App\Enums\RoomTransferRequestStatus::REJECTED && $transfer->rejection_reason)
                <div class="bg-red-50 border border-red-200 rounded-xl p-3.5">
                    <span class="text-xs font-bold text-red-800 uppercase">Alasan Penolakan</span>
                    <p class="text-sm text-red-700 mt-0.5 leading-relaxed">{{ $transfer->rejection_reason }}</p>
                    @if($transfer->processedBy)
                        <p class="text-[11px] text-red-600 mt-1">Oleh: {{ $transfer->processedBy->name }}</p>
                    @endif
                </div>
                @endif
            </div>
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="closeReviewDetailModal({{ $transfer->id }})" class="px-4 py-2 text-xs font-bold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition cursor-pointer">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endforeach

<script>
    function openApproveModal(id) { openModal('approveModal-' + id, '.approveBackdrop', '.approvePanel'); }
    function closeApproveModal(id) { closeModal('approveModal-' + id, '.approveBackdrop', '.approvePanel'); }
    function openRejectModal(id) { openModal('rejectModal-' + id, '.rejectBackdrop', '.rejectPanel'); }
    function closeRejectModal(id) { closeModal('rejectModal-' + id, '.rejectBackdrop', '.rejectPanel'); }
    function openReviewDetailModal(id) { openModal('reviewDetailModal-' + id, '.rdBackdrop', '.rdPanel'); }
    function closeReviewDetailModal(id) { closeModal('reviewDetailModal-' + id, '.rdBackdrop', '.rdPanel'); }

    function openModal(modalId, backdropSel, panelSel) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        const backdrop = modal.querySelector(backdropSel);
        const panel = modal.querySelector(panelSel);
        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                panel.classList.remove('opacity-0', 'scale-95', 'translate-y-4');
                panel.classList.add('opacity-100', 'scale-100', 'translate-y-0');
            });
        });
    }

    function closeModal(modalId, backdropSel, panelSel) {
        const modal = document.getElementById(modalId);
        if (!modal) return;
        const backdrop = modal.querySelector(backdropSel);
        const panel = modal.querySelector(panelSel);
        backdrop.classList.add('opacity-0');
        panel.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
        panel.classList.add('opacity-0', 'scale-95', 'translate-y-4');
        setTimeout(() => modal.classList.add('hidden'), 300);
    }
</script>
@endsection
