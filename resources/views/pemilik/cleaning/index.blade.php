@extends('layouts.app')
@section('title', 'Riwayat Kebersihan')
@section('header', 'Riwayat Kebersihan')

@section('content')
<div class="space-y-6">
    <!-- Filter & Search Toolbar Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200/80 p-4 sm:p-5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <!-- Filter Tabs -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('pemilik.cleaning_reports.index', ['status' => 'all', 'search' => $search]) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ $statusFilter === 'all' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Semua Status ({{ $totalReports }})
                </a>
                <a href="{{ route('pemilik.cleaning_reports.index', ['status' => 'pending', 'search' => $search]) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ $statusFilter === 'pending' ? 'bg-amber-500 text-white shadow-xs' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                    Pending ({{ $pendingCount }})
                </a>
                <a href="{{ route('pemilik.cleaning_reports.index', ['status' => 'approved', 'search' => $search]) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ $statusFilter === 'approved' ? 'bg-blue-600 text-white shadow-xs' : 'bg-blue-50 text-blue-700 hover:bg-blue-100' }}">
                    Disetujui ({{ $approvedCount }})
                </a>
                <a href="{{ route('pemilik.cleaning_reports.index', ['status' => 'done', 'search' => $search]) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ $statusFilter === 'done' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                    Selesai ({{ $doneCount }})
                </a>
                <a href="{{ route('pemilik.cleaning_reports.index', ['status' => 'rejected', 'search' => $search]) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ $statusFilter === 'rejected' ? 'bg-red-600 text-white shadow-xs' : 'bg-red-50 text-red-700 hover:bg-red-100' }}">
                    Ditolak ({{ $rejectedCount }})
                </a>
            </div>

            <!-- Search Form -->
            <form action="{{ route('pemilik.cleaning_reports.index') }}" method="GET" class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full md:w-auto">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <div class="relative flex-1 sm:flex-initial">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari penghuni, kamar, catatan..."
                           class="w-full sm:w-64 pl-9 pr-3 py-1.5 text-xs bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <svg class="w-4 h-4 text-gray-400 absolute left-2.5 top-2" width="16" height="16" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition cursor-pointer">
                    Cari
                </button>
                @if($search)
                    <a href="{{ route('pemilik.cleaning_reports.index', ['status' => $statusFilter]) }}" class="px-2.5 py-1.5 text-xs text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50/75">
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Penghuni
                        </th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Kamar
                        </th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Jadwal Diminta
                        </th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Keberadaan Penghuni
                        </th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3.5 text-center text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($schedules as $schedule)
                        <tr class="hover:bg-gray-50/80 transition-colors duration-150">
                            <!-- Penghuni -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-semibold text-gray-900">
                                    {{ $schedule->tenant->full_name ?? 'Penghuni tidak ditemukan' }}
                                </div>
                                @if($schedule->tenant?->phone)
                                    <div class="text-xs text-gray-500 flex items-center gap-1 mt-0.5">
                                        <svg class="w-3.5 h-3.5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        {{ $schedule->tenant->phone }}
                                    </div>
                                @endif
                            </td>

                            <!-- Kamar -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    Kamar {{ $schedule->room?->room_number ?? $schedule->tenant?->room?->room_number ?? '-' }}
                                </span>
                            </td>

                            <!-- Tanggal & Waktu -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $schedule->requested_date->translatedFormat('d M Y') }}
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    {{ \Carbon\Carbon::parse($schedule->requested_time)->format('H:i') }} WIB
                                </div>
                            </td>

                            <!-- Keberadaan Penghuni -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($schedule->presence_status->value === 'occupied')
                                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-50 text-blue-700 border border-blue-200">
                                        Di Tempat
                                    </span>
                                @else
                                    <span class="px-2.5 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-amber-50 text-amber-700 border border-amber-200">
                                        Tidak di Tempat
                                    </span>
                                @endif
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @php
                                    $statusVal = is_string($schedule->status) ? $schedule->status : $schedule->status?->value;
                                @endphp

                                @if($statusVal === 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Pending
                                    </span>
                                @elseif($statusVal === 'approved')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Disetujui
                                    </span>
                                @elseif($statusVal === 'rescheduled')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                        Dijadwalkan Ulang
                                    </span>
                                @elseif($statusVal === 'done')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Selesai
                                    </span>
                                @elseif($statusVal === 'rejected')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200">
                                        {{ ucfirst($statusVal ?? '-') }}
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 whitespace-nowrap text-center">
                                <button type="button" onclick="openCleaningDetailModal({{ $schedule->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold rounded-lg border border-indigo-200 transition cursor-pointer">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    Detail
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mb-3">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <h4 class="text-base font-semibold text-gray-800">
                                        {{ $search ? 'Tidak ada laporan yang cocok dengan pencarian' : 'Belum ada laporan kebersihan' }}
                                    </h4>
                                    <p class="text-sm text-gray-500 mt-1 max-w-sm">
                                        {{ $search ? 'Coba ganti kata kunci pencarian atau ubah filter status.' : 'Seluruh pengajuan dan riwayat pembersihan kamar penghuni akan tampil di sini.' }}
                                    </p>
                                    @if($search)
                                        <a href="{{ route('pemilik.cleaning_reports.index', ['status' => $statusFilter]) }}" class="mt-3 text-xs font-semibold text-indigo-600 hover:text-indigo-800">
                                            Hapus pencarian
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($schedules->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $schedules->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Modal Detail Pembersihan --}}
@foreach($schedules as $schedule)
@php
    $statusVal = is_string($schedule->status) ? $schedule->status : $schedule->status?->value;
    $roomNumber = $schedule->room?->room_number ?? $schedule->tenant?->room?->room_number ?? '-';
@endphp
<div id="cleaningDetailModal-{{ $schedule->id }}" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <div class="cleaningDetailBackdrop fixed inset-0 bg-gray-900/60 backdrop-blur-xs opacity-0 transition-opacity duration-300"
             onclick="closeCleaningDetailModal({{ $schedule->id }})"></div>

        <div class="cleaningDetailPanel relative bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden text-left transform opacity-0 scale-95 translate-y-4 transition-all duration-300">
            {{-- Header --}}
            <div class="bg-indigo-700 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center text-white shrink-0">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5-6v16H4V4h16z"/>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-base font-bold text-white truncate">Detail Jadwal Kebersihan</h3>
                        <p class="text-[11px] text-indigo-200 truncate">Kamar {{ $roomNumber }} • {{ $schedule->tenant->full_name ?? 'Penghuni' }}</p>
                    </div>
                </div>
                <button type="button" onclick="closeCleaningDetailModal({{ $schedule->id }})"
                        class="text-indigo-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition cursor-pointer shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Body --}}
            <div class="p-6 space-y-4 text-sm">
                {{-- Status & Tanggal Ajuan --}}
                <div class="flex items-center justify-between gap-3">
                    <div>
                        @if($statusVal === 'pending')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                Pending
                            </span>
                        @elseif($statusVal === 'approved')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                Disetujui
                            </span>
                        @elseif($statusVal === 'rescheduled')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-indigo-500"></span>
                                Dijadwalkan Ulang
                            </span>
                        @elseif($statusVal === 'done')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                Selesai
                            </span>
                        @elseif($statusVal === 'rejected')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                Ditolak
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200">
                                {{ ucfirst($statusVal ?? '-') }}
                            </span>
                        @endif
                    </div>
                    <span class="text-xs text-gray-400">
                        Diajukan {{ $schedule->created_at->translatedFormat('d M Y, H:i') }}
                    </span>
                </div>

                {{-- Grid Informasi Utama --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-3.5">
                        <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Penghuni</div>
                        <div class="font-bold text-gray-900 mt-1">{{ $schedule->tenant->full_name ?? 'Penghuni tidak ditemukan' }}</div>
                        @if($schedule->tenant?->phone)
                            <div class="text-xs text-gray-500 mt-0.5">{{ $schedule->tenant->phone }}</div>
                        @endif
                    </div>

                    <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-3.5">
                        <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Kamar & Keberadaan</div>
                        <div class="font-bold text-indigo-700 mt-1">Kamar {{ $roomNumber }}</div>
                        <div class="text-xs text-gray-600 mt-0.5">
                            {{ $schedule->presence_status->value === 'occupied' ? 'Penghuni di Tempat' : 'Penghuni Tidak di Tempat' }}
                        </div>
                    </div>

                    <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-3.5">
                        <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Jadwal Diminta</div>
                        <div class="font-bold text-gray-900 mt-1">{{ $schedule->requested_date->translatedFormat('d M Y') }}</div>
                        <div class="text-xs text-gray-500 mt-0.5">{{ \Carbon\Carbon::parse($schedule->requested_time)->format('H:i') }} WIB</div>
                    </div>

                    <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-3.5">
                        <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider">Pengurus Peninjau</div>
                        @if($schedule->reviewer)
                            <div class="flex items-center gap-2 mt-1.5">
                                <div class="w-6 h-6 bg-indigo-100 text-indigo-700 rounded-full flex items-center justify-center text-[11px] font-bold shrink-0">
                                    {{ strtoupper(substr($schedule->reviewer->name, 0, 1)) }}
                                </div>
                                <span class="font-bold text-gray-900 text-xs">{{ $schedule->reviewer->name }}</span>
                            </div>
                        @else
                            <div class="text-xs text-gray-400 italic mt-1.5">Belum ditinjau</div>
                        @endif
                    </div>
                </div>

                {{-- Jadwal Pengganti (jika dijadwalkan ulang) --}}
                @if($schedule->rescheduled_date || $schedule->rescheduled_time)
                    <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-3.5">
                        <div class="text-[11px] font-bold text-indigo-700 uppercase tracking-wider">Jadwal Pengganti</div>
                        <div class="text-xs font-semibold text-indigo-900 mt-1">
                            {{ $schedule->rescheduled_date ? \Carbon\Carbon::parse($schedule->rescheduled_date)->translatedFormat('d M Y') : '-' }}
                            @if($schedule->rescheduled_time)
                                • {{ \Carbon\Carbon::parse($schedule->rescheduled_time)->format('H:i') }} WIB
                            @endif
                        </div>
                    </div>
                @endif

                {{-- Detail / Catatan Pembersihan --}}
                <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-3.5">
                    <div class="text-[11px] font-semibold text-gray-500 uppercase tracking-wider mb-1">Detail / Catatan Pembersihan</div>
                    <p class="text-xs text-gray-700 leading-relaxed whitespace-pre-line">{{ $schedule->note ?: 'Tidak ada catatan tambahan.' }}</p>
                </div>

                {{-- Alasan Penolakan (khusus status ditolak) --}}
                @if($statusVal === 'rejected')
                    <div class="bg-red-50 border border-red-200 rounded-xl p-3.5">
                        <div class="text-[11px] font-bold text-red-700 uppercase tracking-wider mb-1">Alasan Penolakan</div>
                        <p class="text-xs text-red-800 leading-relaxed whitespace-pre-line">{{ $schedule->rejection_reason ?: 'Tidak ada alasan penolakan yang dicatat.' }}</p>
                    </div>
                @endif
            </div>

            {{-- Footer --}}
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex justify-end">
                <button type="button" onclick="closeCleaningDetailModal({{ $schedule->id }})"
                        class="px-4 py-2 text-xs font-bold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>
@endforeach
@endsection

@push('scripts')
<script>
    function openCleaningDetailModal(id) {
        const modal = document.getElementById('cleaningDetailModal-' + id);
        if (!modal) return;

        const backdrop = modal.querySelector('.cleaningDetailBackdrop');
        const panel = modal.querySelector('.cleaningDetailPanel');

        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                panel.classList.remove('opacity-0', 'scale-95', 'translate-y-4');
                panel.classList.add('opacity-100', 'scale-100', 'translate-y-0');
            });
        });
    }

    function closeCleaningDetailModal(id) {
        const modal = document.getElementById('cleaningDetailModal-' + id);
        if (!modal) return;

        const backdrop = modal.querySelector('.cleaningDetailBackdrop');
        const panel = modal.querySelector('.cleaningDetailPanel');

        backdrop.classList.add('opacity-0');
        panel.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
        panel.classList.add('opacity-0', 'scale-95', 'translate-y-4');

        setTimeout(() => modal.classList.add('hidden'), 300);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            document.querySelectorAll('[id^="cleaningDetailModal-"]:not(.hidden)').forEach((modal) => {
                const id = modal.id.replace('cleaningDetailModal-', '');
                closeCleaningDetailModal(id);
            });
        }
    });
</script>
@endpush
