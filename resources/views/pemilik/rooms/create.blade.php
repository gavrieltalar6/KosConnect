@extends('layouts.app')
@section('title', 'Tambah Kamar')
@section('header', 'Tambah Kamar')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Kartu Informasi Penambahan Kamar -->
    <div class="bg-white p-4 sm:p-6 rounded shadow border-l-4 border-indigo-500">
        <h3 class="text-md font-semibold text-gray-800 mb-2 text-center">Informasi Penambahan Kamar</h3>
        <p class="text-sm text-gray-600 text-center">
            Pastikan nomor kamar bersifat unik. Tarif bulanan yang dimasukkan akan otomatis menjadi dasar tagihan penghuni kamar tersebut.
        </p>
    </div>

    <!-- Form Tambah Kamar -->
    <div class="bg-white p-4 sm:p-6 rounded shadow">
        <div class="mb-5 text-center">
            <h4 class="text-lg font-semibold text-gray-800">Tambah Kamar Baru</h4>
            <p class="text-sm text-gray-600 mt-1">
                Lengkapi detail kamar, lantai, harga sewa bulanan, dan status ketersediaannya.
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

        <form action="{{ route('pemilik.rooms.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="room_number" class="block text-sm font-medium text-gray-700">
                        Nomor Kamar <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="room_number"
                        name="room_number"
                        value="{{ old('room_number') }}"
                        required
                        placeholder="Contoh: K-01"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>

                <div>
                    <label for="floor" class="block text-sm font-medium text-gray-700">
                        Lantai
                    </label>
                    <input
                        type="number"
                        id="floor"
                        name="floor"
                        value="{{ old('floor') }}"
                        placeholder="Contoh: 1"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="monthly_price" class="block text-sm font-medium text-gray-700">
                        Harga Bulanan (Rp) <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        inputmode="numeric"
                        pattern="[0-9]+"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        id="monthly_price"
                        name="monthly_price"
                        value="{{ old('monthly_price') }}"
                        required
                        placeholder="Contoh: 750000"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                    <span class="text-xs text-gray-500 mt-1 block">Nominal tagihan sewa per bulan (hanya angka).</span>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">
                        Status <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="status"
                        name="status"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                        @foreach($statuses as $status)
                            <option value="{{ $status->value }}" {{ old('status') == $status->value ? 'selected' : '' }}>
                                {{ $status->getLabel() }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="mb-6">
                <label for="description" class="block text-sm font-medium text-gray-700">
                    Deskripsi Fasilitas
                </label>
                <textarea
                    id="description"
                    name="description"
                    rows="3"
                    placeholder="Contoh: AC, kamar mandi dalam, kasur & lemari..."
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >{{ old('description') }}</textarea>
                <span class="text-xs text-gray-500 mt-1 block">Opsional. Keterangan tambahan mengenai fasilitas kamar.</span>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('pemilik.rooms.index') }}" class="w-full sm:w-auto text-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm font-medium transition">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium shadow-sm transition cursor-pointer">
                    Simpan Kamar
                </button>
            </div>
        </form>
    </div>
</div>
@endsection