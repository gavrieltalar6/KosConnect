@extends('layouts.app')
@section('title', 'Buat Tagihan')
@section('header', 'Buat Tagihan Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Kartu Informasi Pembuatan Tagihan -->
    <div class="bg-white p-4 sm:p-6 rounded shadow border-l-4 border-indigo-500">
        <h3 class="text-md font-semibold text-gray-800 mb-2 text-center">Informasi Tagihan Bulanan</h3>
        <p class="text-sm text-gray-600 text-center">
            Nominal tagihan otomatis mengikuti tarif sewa bulanan kamar yang sedang ditempati oleh penghuni aktif.
        </p>
    </div>

    <!-- Form Buat Tagihan -->
    <div class="bg-white p-4 sm:p-6 rounded shadow">
        <div class="mb-5 text-center">
            <h4 class="text-lg font-semibold text-gray-800">Rincian Tagihan Baru</h4>
            <p class="text-sm text-gray-600 mt-1">
                Pilih penghuni, tentukan periode bulan tagihan, dan atur tanggal jatuh tempo.
            </p>
        </div>

        @if(session('error'))
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pemilik.invoices.store') }}" method="POST">
            @csrf

            <div class="mb-4">
                <label for="tenant_id" class="block text-sm font-medium text-gray-700">
                    Penghuni <span class="text-red-500">*</span>
                </label>
                <select
                    id="tenant_id"
                    name="tenant_id"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >
                    @foreach($tenants as $tenant)
                        <option value="{{ $tenant->id }}" {{ old('tenant_id') == $tenant->id ? 'selected' : '' }}>
                            {{ $tenant->full_name }} —
                            @if($tenant->room)
                                Kamar {{ $tenant->room->room_number }} (Rp {{ number_format($tenant->room->monthly_price, 0, ',', '.') }})
                            @else
                                Belum ada kamar
                            @endif
                        </option>
                    @endforeach
                </select>
                <span class="text-xs text-gray-500 mt-1 block">Jumlah tagihan otomatis mengikuti harga sewa kamar penghuni.</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="period" class="block text-sm font-medium text-gray-700">
                        Periode (YYYY-MM) <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="period"
                        name="period"
                        value="{{ old('period', date('Y-m')) }}"
                        required
                        placeholder="Contoh: 2026-12"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                    <span class="text-xs text-gray-500 mt-1 block">Format tahun-bulan, misalnya {{ date('Y-m') }}.</span>
                </div>

                <div>
                    <label for="due_date" class="block text-sm font-medium text-gray-700">
                        Tanggal Jatuh Tempo <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="due_date"
                        name="due_date"
                        value="{{ old('due_date') }}"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                    <span class="text-xs text-gray-500 mt-1 block">Batas akhir pembayaran penghuni.</span>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('pemilik.invoices.index') }}" class="w-full sm:w-auto text-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm font-medium transition">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium shadow-sm transition cursor-pointer">
                    Simpan Tagihan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection