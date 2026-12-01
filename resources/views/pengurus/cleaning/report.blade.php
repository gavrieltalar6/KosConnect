@extends('layouts.app')

@section('title', 'Laporan Kebersihan')
@section('header', 'Laporan Seluruh Kebersihan Kamar')

@section('content')
<div class="space-y-6">
    <!-- Filter & Search Toolbar Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200/80 p-4 sm:p-5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <!-- Filter Tabs -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('pengurus.cleaning.report', ['status' => 'all', 'search' => $search]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ $statusFilter === 'all' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Semua Laporan
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $statusFilter === 'all' ? 'bg-white/20 text-white' : 'bg-gray-200 text-gray-700' }}">{{ $stats['all'] }}</span>
                </a>
                <a href="{{ route('pengurus.cleaning.report', ['status' => 'done', 'search' => $search]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ $statusFilter === 'done' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                    Selesai
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $statusFilter === 'done' ? 'bg-white/20 text-white' : 'bg-emerald-200 text-emerald-800' }}">{{ $stats['done'] }}</span>
                </a>
                <a href="{{ route('pengurus.cleaning.report', ['status' => 'rejected', 'search' => $search]) }}"
                   class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ $statusFilter === 'rejected' ? 'bg-red-600 text-white shadow-xs' : 'bg-red-50 text-red-700 hover:bg-red-100' }}">
                    Ditolak
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] {{ $statusFilter === 'rejected' ? 'bg-white/20 text-white' : 'bg-red-200 text-red-800' }}">{{ $stats['rejected'] }}</span>
                </a>
            </div>

            <!-- Search Form -->
            <form action="{{ route('pengurus.cleaning.report') }}" method="GET" class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full md:w-auto">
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
                    <a href="{{ route('pengurus.cleaning.report', ['status' => $statusFilter]) }}" class="px-2.5 py-1.5 text-xs text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Tabel Laporan Kebersihan -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="px-4 sm:px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Log Laporan Kebersihan</h3>
                <p class="text-sm text-gray-500 mt-0.5">Daftar riwayat pembersihan kamar yang telah selesai diproses.</p>
            </div>

            <a href="{{ route('pengurus.cleaning.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-sm font-semibold rounded-lg transition-colors duration-150 shrink-0">
                Lihat Verifikasi Jadwal &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200 text-left">
                <thead>
                    <tr class="bg-gray-50/75">
                        <th scope="col" class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Penghuni</th>
                        <th scope="col" class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar</th>
                        <th scope="col" class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Tanggal</th>
                        <th scope="col" class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Waktu</th>
                        <th scope="col" class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Keberadaan Penghuni</th>
                        <th scope="col" class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3.5 text-xs font-semibold text-gray-500 uppercase tracking-wider">Catatan</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-gray-200 bg-white">
                    @forelse($schedules as $schedule)
                        <tr class="hover:bg-gray-50/80 transition-colors">
                            {{-- Penghuni --}}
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

                            {{-- Kamar --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    Kamar {{ $schedule->room?->room_number ?? $schedule->tenant?->room?->room_number ?? '-' }}
                                </span>
                            </td>

                            {{-- Tanggal --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">
                                {{ $schedule->requested_date->translatedFormat('d M Y') }}
                            </td>

                            {{-- Waktu --}}
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ \Carbon\Carbon::parse($schedule->requested_time)->format('H:i') }} WIB
                            </td>

                            {{-- Keberadaan Penghuni --}}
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

                            {{-- Status --}}
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($schedule->status->value === 'done')
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span>
                                        Ditolak
                                    </span>
                                @endif
                            </td>

                            {{-- Catatan --}}
                            <td class="px-6 py-4 text-sm text-gray-600 max-w-xs break-words">
                                <div>{{ $schedule->note ?? '-' }}</div>
                                @if($schedule->status->value === 'rejected' && !empty($schedule->rejection_reason))
                                    <div class="text-xs text-red-600 mt-1">
                                        Alasan: {{ $schedule->rejection_reason }}
                                    </div>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mb-3">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    </div>
                                    <h4 class="text-base font-semibold text-gray-800">
                                        {{ $search ? 'Tidak ada laporan yang cocok dengan pencarian' : 'Belum ada laporan kebersihan yang selesai' }}
                                    </h4>
                                    <p class="text-sm text-gray-500 mt-1 max-w-sm">
                                        {{ $search ? 'Coba ganti kata kunci pencarian atau ubah filter status.' : 'Riwayat pembersihan kamar yang selesai atau ditolak akan tampil di sini.' }}
                                    </p>
                                    @if($search)
                                        <a href="{{ route('pengurus.cleaning.report', ['status' => $statusFilter]) }}" class="mt-3 text-xs font-semibold text-indigo-600 hover:text-indigo-800">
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
@endsection
