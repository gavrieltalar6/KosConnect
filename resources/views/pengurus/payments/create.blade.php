@extends('layouts.app')
@section('title', 'Catat Pembayaran')
@section('header', 'Catat Pembayaran - Tagihan #' . $invoice->id)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Kartu Informasi Tagihan Target -->
    <div class="bg-white p-4 sm:p-6 rounded shadow border-l-4 border-indigo-500">
        <h3 class="text-md font-semibold text-gray-800 mb-3 text-center">Informasi Tagihan yang Dibayar</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <span class="text-gray-500 block">Nama Penghuni:</span>
                <span class="font-medium text-gray-900 text-base">{{ $invoice->tenant->full_name }}</span>
            </div>
            <div>
                <span class="text-gray-500 block">Kamar:</span>
                <span class="font-medium text-gray-900">
                    {{ $invoice->room ? 'Kamar ' . $invoice->room->room_number : '-' }}
                </span>
            </div>
            <div>
                <span class="text-gray-500 block">Periode Tagihan:</span>
                <span class="font-medium text-gray-900">{{ $invoice->period }}</span>
            </div>
            <div>
                <span class="text-gray-500 block">Total Tagihan:</span>
                <span class="font-semibold text-indigo-700 text-base">
                    Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    <!-- Form Catat Pembayaran -->
    <div class="bg-white p-4 sm:p-6 rounded shadow">
        <div class="mb-5 text-center">
            <h4 class="text-lg font-semibold text-gray-800">Konfirmasi Pembayaran Tagihan</h4>
            <p class="text-sm text-gray-600 mt-1">
                Catat tanggal pembayaran, metode yang digunakan, dan keterangan tambahan jika diperlukan.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded text-sm">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('pemilik.invoices.payment.store', $invoice) }}" method="POST">
            @csrf

            <div class="mb-4">
                <label class="block text-sm font-medium text-gray-700">
                    Jumlah Bayar (Rp)
                </label>
                <input
                    type="text"
                    value="{{ number_format($invoice->amount, 2, ',', '.') }}"
                    readonly
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm bg-gray-100 text-gray-600 cursor-not-allowed"
                >
                <span class="text-xs text-gray-500 mt-1 block">
                    Otomatis sesuai harga sewa kamar{{ $invoice->room ? ' ' . $invoice->room->room_number : '' }}.
                </span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="paid_at" class="block text-sm font-medium text-gray-700">
                        Tanggal Bayar <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="paid_at"
                        name="paid_at"
                        value="{{ old('paid_at', date('Y-m-d')) }}"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>

                <div>
                    <label for="method" class="block text-sm font-medium text-gray-700">
                        Metode Pembayaran
                    </label>
                    <input
                        type="text"
                        id="method"
                        name="method"
                        value="{{ old('method') }}"
                        placeholder="Contoh: Transfer BCA / Tunai"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>
            </div>

            <div class="mb-6">
                <label for="note" class="block text-sm font-medium text-gray-700">
                    Catatan
                </label>
                <textarea
                    id="note"
                    name="note"
                    rows="3"
                    placeholder="Opsional. Tambahkan catatan pembayaran..."
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >{{ old('note') }}</textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('pemilik.invoices.index') }}" class="w-full sm:w-auto text-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm font-medium transition">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-5 py-2 bg-emerald-600 text-white rounded-md hover:bg-emerald-700 text-sm font-medium shadow-sm transition cursor-pointer">
                    Simpan Pembayaran
                </button>
            </div>
        </form>
    </div>
</div>
@endsection