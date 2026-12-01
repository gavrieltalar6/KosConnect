@extends('layouts.app')

@section('title', 'Manajemen Pembersihan Kamar')
@section('header', 'Manajemen Pembersihan Kamar')

@section('content')
<div class="space-y-6">
    <!-- Header, Sistem Antrian & Filter Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200/80 p-4 sm:p-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Daftar Permintaan Pembersihan</h3>
                <p class="text-sm text-gray-500 mt-1">Kelola, tinjau, dan verifikasi permintaan pembersihan kamar dari para penghuni.</p>
            </div>
            <div class="flex items-center gap-3 shrink-0">
                <a href="{{ route('pengurus.cleaning.report') }}"
                   class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-sm font-semibold rounded-lg transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    Lihat Laporan Selesai &rarr;
                </a>
            </div>
        </div>

        <!-- Info Sistem Antrian -->
        <div class="mt-4 bg-blue-50 border border-blue-200 rounded-xl p-3.5 flex items-start gap-2.5 text-blue-900">
            <svg class="w-5 h-5 text-blue-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div class="text-xs sm:text-sm leading-relaxed">
                <strong class="font-bold text-blue-700">Sistem Antrean:</strong>
                <span class="font-normal text-blue-700">Satu jadwal hanya dapat disetujui untuk satu permintaan dengan jeda antar jadwal minimal <strong>20 menit</strong>.</span>
            </div>
        </div>

        <!-- Filter & Search Toolbar -->
        <div class="mt-5 pt-5 border-t border-gray-100 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <!-- Filter Tabs -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('pengurus.cleaning.index', ['status' => 'all', 'search' => $search]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors duration-150 {{ $statusFilter === 'all' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Semua Aktif
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $statusFilter === 'all' ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-700' }}">{{ $activeTotal }}</span>
                </a>
                <a href="{{ route('pengurus.cleaning.index', ['status' => 'pending', 'search' => $search]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors duration-150 {{ $statusFilter === 'pending' ? 'bg-amber-500 text-white shadow-xs' : 'bg-amber-50 text-amber-700 hover:bg-amber-100' }}">
                    Menunggu
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $statusFilter === 'pending' ? 'bg-white/25 text-white' : 'bg-amber-200 text-amber-800' }}">{{ $totalPending }}</span>
                </a>
                <a href="{{ route('pengurus.cleaning.index', ['status' => 'approved', 'search' => $search]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors duration-150 {{ $statusFilter === 'approved' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                    Disetujui
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $statusFilter === 'approved' ? 'bg-white/20 text-white' : 'bg-emerald-200 text-emerald-800' }}">{{ $totalApproved }}</span>
                </a>
                @if($totalRescheduled > 0 || $statusFilter === 'rescheduled')
                    <a href="{{ route('pengurus.cleaning.index', ['status' => 'rescheduled', 'search' => $search]) }}"
                       class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors duration-150 {{ $statusFilter === 'rescheduled' ? 'bg-blue-600 text-white shadow-xs' : 'bg-blue-50 text-blue-700 hover:bg-blue-100' }}">
                        Diubah
                        <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $statusFilter === 'rescheduled' ? 'bg-white/20 text-white' : 'bg-blue-200 text-blue-800' }}">{{ $totalRescheduled }}</span>
                    </a>
                @endif
            </div>

            <!-- Search Form -->
            <form action="{{ route('pengurus.cleaning.index') }}" method="GET" class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full md:w-auto">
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
                    <a href="{{ route('pengurus.cleaning.index', ['status' => $statusFilter]) }}" class="px-2.5 py-1.5 text-xs text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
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
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Penghuni</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jadwal Diminta</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Keberadaan</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Catatan</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($schedules as $schedule)
                        @php
                            $statusValue = $schedule->status->value;
                            $roomNumber = $schedule->room?->room_number ?? $schedule->tenant?->room?->room_number ?? '-';
                            $formattedTime = \Carbon\Carbon::parse($schedule->requested_time)->format('H:i');
                        @endphp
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
                                    Kamar {{ $roomNumber }}
                                </span>
                            </td>

                            <!-- Jadwal Diminta -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ $schedule->requested_date->translatedFormat('d M Y') }}
                                </div>
                                <div class="text-xs text-gray-500 mt-0.5">
                                    {{ $formattedTime }} WIB
                                </div>
                            </td>

                            <!-- Keberadaan -->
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

                            <!-- Catatan -->
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs break-words">
                                {{ $schedule->note ?: '-' }}
                            </td>

                            <!-- Status -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($statusValue === 'pending')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                        Menunggu
                                    </span>
                                @elseif($statusValue === 'approved')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Disetujui
                                    </span>
                                @elseif($statusValue === 'rescheduled')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                        Diubah
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-gray-100 text-gray-700 border border-gray-200">
                                        {{ ucfirst($statusValue) }}
                                    </span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @if($statusValue === 'pending')
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <form action="{{ route('pengurus.cleaning.update', $schedule) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="approved">
                                            <button type="submit"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1 bg-emerald-50 text-emerald-700 hover:bg-emerald-600 hover:text-white border border-emerald-200 rounded text-xs font-medium transition cursor-pointer">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                                </svg>
                                                Setujui
                                            </button>
                                        </form>

                                        <button type="button"
                                                onclick="openRejectModal({
                                                    actionUrl: @js(route('pengurus.cleaning.update', $schedule)),
                                                    tenantName: @js($schedule->tenant->full_name ?? 'Penghuni'),
                                                    roomLabel: @js('Kamar ' . $roomNumber),
                                                    scheduleTime: @js($schedule->requested_date->translatedFormat('d M Y') . ' • ' . $formattedTime . ' WIB')
                                                })"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white border border-red-200 rounded text-xs font-medium transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                            </svg>
                                            Tolak
                                        </button>
                                    </div>
                                @elseif($statusValue === 'approved')
                                    <form action="{{ route('pengurus.cleaning.markAsDone', $schedule) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-3 py-1 bg-indigo-600 hover:bg-indigo-700 text-white rounded text-xs font-medium shadow-xs transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                            </svg>
                                            Tandai Selesai
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mb-3">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                        </svg>
                                    </div>
                                    <h4 class="text-base font-semibold text-gray-800">
                                        {{ $search ? 'Tidak ada permintaan yang cocok dengan pencarian' : 'Belum ada permintaan pembersihan kamar' }}
                                    </h4>
                                    <p class="text-sm text-gray-500 mt-1 max-w-sm">
                                        {{ $search ? 'Coba ubah kata kunci pencarian atau filter status.' : 'Permintaan pembersihan kamar yang diajukan penghuni akan tampil di sini.' }}
                                    </p>
                                    @if($search)
                                        <a href="{{ route('pengurus.cleaning.index', ['status' => $statusFilter]) }}" class="mt-3 text-xs font-semibold text-indigo-600 hover:text-indigo-800">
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

<!-- Modal Pesan Penolakan Pembersihan -->
<div id="rejectCleaningModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="rejectModalTitle" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen p-4">
        <!-- Backdrop -->
        <div id="rejectModalBackdrop" onclick="closeRejectModal()" class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs transition-opacity duration-300 ease-out opacity-0"></div>

        <!-- Modal Dialog Panel -->
        <div id="rejectModalPanel" class="relative z-10 w-full max-w-md bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all duration-300 ease-out opacity-0 scale-95 translate-y-4">
            <!-- Header -->
            <div class="bg-indigo-700 px-6 py-4 flex items-center justify-between text-white">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                    <h3 id="rejectModalTitle" class="text-base font-bold text-white">Tolak Permintaan Kebersihan</h3>
                </div>
                <button type="button" onclick="closeRejectModal()" class="text-indigo-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition-colors cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <form id="rejectCleaningForm" method="POST">
                @csrf
                @method('PUT')
                <input type="hidden" name="status" value="rejected">

                <!-- Body -->
                <div class="p-6 space-y-4">
                    <div class="bg-gray-50 p-3.5 rounded-xl border border-gray-100 flex items-center justify-between gap-3">
                        <div class="min-w-0">
                            <span class="text-[11px] font-semibold text-gray-400 uppercase tracking-wider">Pengajuan Penghuni</span>
                            <p id="rejectModalTenant" class="text-sm font-bold text-gray-900 truncate mt-0.5"></p>
                            <p id="rejectModalSchedule" class="text-xs text-gray-500 mt-0.5"></p>
                        </div>
                        <span id="rejectModalRoom" class="shrink-0 px-2.5 py-1 text-xs font-semibold rounded-md bg-indigo-50 text-indigo-700 border border-indigo-100"></span>
                    </div>

                    <div>
                        <label for="rejectReasonInput" class="block text-sm font-semibold text-gray-700 mb-1">
                            Pesan / Alasan Penolakan <span class="text-red-500">*</span>
                        </label>
                        <p class="text-xs text-gray-500 mb-2">
                            Pesan ini akan dikirimkan dan dapat dibaca langsung oleh penghuni pada halaman Laporan Kebersihan.
                        </p>
                        <textarea
                            id="rejectReasonInput"
                            name="rejection_reason"
                            rows="4"
                            maxlength="1000"
                            required
                            placeholder="Tuliskan alasan penolakan dengan jelas..."
                            class="block w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"></textarea>
                    </div>
                </div>

                <!-- Footer -->
                <div class="bg-gray-50 px-6 py-3.5 flex items-center justify-end gap-3 border-t border-gray-100">
                    <button type="button"
                            onclick="closeRejectModal()"
                            class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-semibold rounded-lg transform transition-all duration-150 hover:scale-105 active:scale-95 cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-600 hover:bg-red-700 text-white text-sm font-semibold rounded-lg shadow-sm transform transition-all duration-150 hover:scale-105 active:scale-95 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                        </svg>
                        Kirim Penolakan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    const rejectModal = document.getElementById('rejectCleaningModal');
    const rejectBackdrop = document.getElementById('rejectModalBackdrop');
    const rejectPanel = document.getElementById('rejectModalPanel');
    const rejectForm = document.getElementById('rejectCleaningForm');
    const rejectReasonInput = document.getElementById('rejectReasonInput');

    function openRejectModal(data) {
        rejectForm.action = data.actionUrl;
        document.getElementById('rejectModalTenant').textContent = data.tenantName;
        document.getElementById('rejectModalRoom').textContent = data.roomLabel;
        document.getElementById('rejectModalSchedule').textContent = data.scheduleTime;
        rejectReasonInput.value = '';

        rejectModal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        rejectBackdrop.classList.remove('opacity-100');
        rejectBackdrop.classList.add('opacity-0');
        rejectPanel.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
        rejectPanel.classList.add('opacity-0', 'scale-95', 'translate-y-4');

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                rejectBackdrop.classList.remove('opacity-0');
                rejectBackdrop.classList.add('opacity-100');
                rejectPanel.classList.remove('opacity-0', 'scale-95', 'translate-y-4');
                rejectPanel.classList.add('opacity-100', 'scale-100', 'translate-y-0');
                setTimeout(() => rejectReasonInput.focus(), 150);
            });
        });
    }

    function closeRejectModal() {
        rejectBackdrop.classList.remove('opacity-100');
        rejectBackdrop.classList.add('opacity-0');
        rejectPanel.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
        rejectPanel.classList.add('opacity-0', 'scale-95', 'translate-y-4');

        setTimeout(() => {
            rejectModal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 280);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !rejectModal.classList.contains('hidden')) {
            closeRejectModal();
        }
    });
</script>
@endsection
