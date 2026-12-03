@extends('layouts.app')
@section('title', 'Manajemen Kamar')
@section('header', 'Manajemen Kamar')

@section('content')
<div class="space-y-6">
    <!-- Main Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200/80 overflow-hidden">
        <!-- Card Header -->
        <div class="px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Daftar Kamar</h3>
                <p class="text-sm text-gray-500 mt-0.5">Kelola daftar kamar, tarif sewa bulanan, dan status ketersediaan kamar kos.</p>
            </div>
            <a href="{{ route('pemilik.rooms.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors duration-150 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Tambah Kamar
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50/75">
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            No
                        </th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Nomor Kamar
                        </th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Lantai
                        </th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Harga Bulanan
                        </th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Status
                        </th>
                        <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">
                            Aksi
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-200 bg-white">
                    @php
                        $statusStyles = [
                            'available' => [
                                'badge' => 'bg-emerald-50 text-emerald-700 border-emerald-200',
                                'dot' => 'bg-emerald-500',
                            ],
                            'occupied' => [
                                'badge' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'dot' => 'bg-blue-500',
                            ],
                            'maintenance' => [
                                'badge' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'dot' => 'bg-amber-500',
                            ],
                        ];
                    @endphp

                    @forelse($rooms as $room)
                        @php
                            $statusVal = is_string($room->status) ? $room->status : $room->status?->value;
                            $style = $statusStyles[$statusVal] ?? [
                                'badge' => 'bg-gray-100 text-gray-700 border-gray-200',
                                'dot' => 'bg-gray-500',
                            ];
                            $statusLabel = method_exists($room->status, 'getLabel')
                                ? $room->status->getLabel()
                                : ucfirst($statusVal ?? '-');
                        @endphp
                        <tr class="hover:bg-gray-50/80 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-500">
                                {{ $loop->iteration + ($rooms->currentPage() - 1) * $rooms->perPage() }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    Kamar {{ $room->room_number }}
                                </span>
                                @if($room->description)
                                    <p class="text-xs text-gray-500 mt-1 max-w-xs line-clamp-1">
                                        {{ $room->description }}
                                    </p>
                                @endif
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">
                                {{ $room->floor ? 'Lantai ' . $room->floor : '-' }}
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="text-sm font-semibold text-gray-900">
                                    Rp {{ number_format($room->monthly_price, 0, ',', '.') }}
                                </span>
                                <span class="text-xs text-gray-400">/bln</span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $style['badge'] }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $style['dot'] }}"></span>
                                    {{ $statusLabel }}
                                </span>
                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                <div class="flex items-center justify-end gap-1.5">
                                    <a href="{{ route('pemilik.rooms.edit', $room) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white border border-blue-200 rounded text-xs font-medium transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                                        </svg>
                                        Edit
                                    </a>

                                    <form action="{{ route('pemilik.rooms.destroy', $room) }}"
                                          method="POST"
                                          class="inline"
                                          onsubmit="return confirm('Yakin ingin menghapus kamar ini?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white border border-red-200 rounded text-xs font-medium transition cursor-pointer">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center justify-center">
                                    <div class="w-14 h-14 bg-gray-100 rounded-full flex items-center justify-center text-gray-400 mb-3">
                                        <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 21V7l9-4 9 4v14M3 10h18M7 21v-5h10v5" />
                                        </svg>
                                    </div>
                                    <h4 class="text-base font-semibold text-gray-800">Belum ada data kamar</h4>
                                    <p class="text-sm text-gray-500 mt-1 max-w-sm">
                                        Tambahkan kamar baru untuk mulai mengelola ketersediaan dan tarif sewa bulanan.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($rooms->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $rooms->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
