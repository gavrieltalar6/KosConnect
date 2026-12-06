@extends('layouts.app')
@section('title', 'Detail Penghuni')
@section('header', 'Detail Penghuni: ' . $tenant->full_name)

@section('content')
@php
    $isTenantActive = $tenant->status->value === 'active';
    $isAccountActive = (bool) ($tenant->user?->is_active ?? false);
@endphp

<div class="max-w-3xl mx-auto space-y-6">
    <!-- Kartu Ringkasan Penghuni -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl font-bold shrink-0">
                {{ strtoupper(substr($tenant->full_name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <h3 class="text-lg font-bold text-gray-900 truncate">{{ $tenant->full_name }}</h3>
                <p class="text-sm text-gray-500 truncate">{{ $tenant->user->email ?? '-' }}</p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-2 shrink-0">
            @if($tenant->room)
                <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                    Kamar {{ $tenant->room->room_number }}
                </span>
            @else
                <span class="inline-flex items-center px-3 py-1 rounded-md text-xs font-semibold bg-gray-100 text-gray-600 border border-gray-200">
                    Belum ada kamar
                </span>
            @endif

            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $isTenantActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $isTenantActive ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                {{ $tenant->status->getLabel() }}
            </span>
        </div>
    </div>

    <!-- Kartu Detail Informasi -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden">
        <!-- Header Card -->
        <div class="bg-indigo-700 px-6 py-4 flex items-center gap-2.5 text-white">
            <svg class="w-5 h-5 text-indigo-200 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
            </svg>
            <div>
                <h4 class="text-base font-bold text-white">Informasi Lengkap Penghuni</h4>
                <p class="text-xs text-indigo-100">Rincian data akun, kontak pribadi, dan informasi hunian kos.</p>
            </div>
        </div>

        <!-- Body -->
        <div class="p-6 space-y-6">
            <!-- Informasi Akun -->
            <div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Informasi Akun</span>
                <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Email Login</span>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5 break-all">{{ $tenant->user->email ?? '-' }}</p>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Status Akun</span>
                        <div class="mt-1">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $isAccountActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $isAccountActive ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                {{ $isAccountActive ? 'Aktif' : 'Nonaktif' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Informasi Pribadi -->
            <div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Informasi Pribadi</span>
                <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Nama Lengkap</span>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $tenant->full_name }}</p>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">No HP</span>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $tenant->phone }}</p>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">No HP Orang Tua / Wali</span>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">{{ $tenant->guardian_phone }}</p>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Alamat Asal</span>
                        <p class="text-sm text-gray-700 mt-0.5 leading-relaxed">{{ $tenant->origin_address }}</p>
                    </div>
                </div>
            </div>

            <!-- Informasi Kos -->
            <div>
                <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Informasi Kos</span>
                <div class="mt-2 grid grid-cols-1 sm:grid-cols-2 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100">
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Kamar</span>
                        <div class="mt-1">
                            @if($tenant->room)
                                <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                    Kamar {{ $tenant->room->room_number }}
                                </span>
                                <span class="text-xs text-gray-500 ml-1.5">
                                    Rp {{ number_format($tenant->room->monthly_price, 0, ',', '.') }}/bln
                                </span>
                            @else
                                <span class="text-sm text-gray-500 italic">Belum ada kamar</span>
                            @endif
                        </div>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Status Penghuni</span>
                        <div class="mt-1">
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-semibold border {{ $isTenantActive ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                                <span class="w-1.5 h-1.5 rounded-full {{ $isTenantActive ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                {{ $tenant->status->getLabel() }}
                            </span>
                        </div>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Tanggal Check-In</span>
                        <p class="text-sm font-semibold text-gray-900 mt-0.5">
                            {{ $tenant->check_in_date ? $tenant->check_in_date->format('d M Y') : '-' }}
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Footer Actions -->
        <div class="bg-gray-50 px-6 py-4 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100">
            <a href="{{ route('pemilik.tenants.index') }}"
               class="inline-flex items-center gap-1.5 px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-semibold rounded-lg transition-colors duration-150">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>

            <div class="flex flex-wrap items-center gap-2">
                @if($tenant->user_id)
                    <a href="{{ route('password_resets.edit', $tenant->user_id) }}"
                       class="inline-flex items-center gap-1.5 px-4 py-2 bg-amber-50 text-amber-700 hover:bg-amber-600 hover:text-white border border-amber-200 text-sm font-semibold rounded-lg transition-colors duration-150">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 5.25a3 3 0 013 3m3 0a6 6 0 01-7.029 5.912c-.563-.097-1.159.026-1.563.43L10.5 17.25H8.25v2.25H6v2.25H2.25v-2.818c0-.597.237-1.17.659-1.591l6.499-6.499c.404-.404.527-1 .43-1.563A6 6 0 1121.75 8.25z"></path>
                        </svg>
                        Reset Password
                    </a>
                @endif

                <a href="{{ route('pemilik.tenants.edit', $tenant) }}"
                   class="inline-flex items-center gap-1.5 px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors duration-150">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" />
                    </svg>
                    Edit Penghuni
                </a>

                <form action="{{ route('pemilik.tenants.destroy', $tenant) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus data penghuni ini secara permanen?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="inline-flex items-center gap-1.5 px-4 py-2 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white border border-red-200 text-sm font-semibold rounded-lg transition-colors duration-150 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
