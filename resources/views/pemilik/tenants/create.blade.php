@extends('layouts.app')
@section('title', 'Tambah Penghuni')
@section('header', 'Tambah Penghuni Baru')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Kartu Informasi Pendaftaran Penghuni -->
    <div class="bg-white p-4 sm:p-6 rounded shadow border-l-4 border-indigo-500">
        <h3 class="text-md font-semibold text-gray-800 mb-2 text-center">Informasi Pembuatan Akun Penghuni</h3>
        <p class="text-sm text-gray-600 text-center">
            Akun login penghuni dan data hunian akan dibuat sekaligus. Pastikan password dimasukkan <strong>2 kali</strong> dengan sama persis.
        </p>
    </div>

    <!-- Form Tambah Penghuni -->
    <div class="bg-white p-4 sm:p-6 rounded shadow">
        <div class="mb-5 text-center">
            <h4 class="text-lg font-semibold text-gray-800">Tambah Penghuni Baru</h4>
            <p class="text-sm text-gray-600 mt-1">
                Lengkapi data diri, akun login, penempatan kamar, dan tanggal jatuh tempo bulanan.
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

        <form action="{{ route('pemilik.tenants.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="full_name" class="block text-sm font-medium text-gray-700">
                        Nama Lengkap <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="text"
                        id="full_name"
                        name="full_name"
                        value="{{ old('full_name') }}"
                        required
                        placeholder="Masukkan nama lengkap..."
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>

                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">
                        Email (Untuk Login) <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        placeholder="contoh@email.com"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        Password Akun Penghuni <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        required
                        minlength="6"
                        placeholder="Minimal 6 karakter..."
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                    <span class="text-xs text-gray-500 mt-1 block">Minimal 6 karakter.</span>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                        Konfirmasi Password <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        required
                        minlength="6"
                        placeholder="Ketik ulang password..."
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                    <span class="text-xs text-gray-500 mt-1 block">Harus sama dengan password di samping.</span>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="phone" class="block text-sm font-medium text-gray-700">
                        Nomor HP <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="tel"
                        inputmode="numeric"
                        pattern="[0-9]+"
                        maxlength="20"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        id="phone"
                        name="phone"
                        value="{{ old('phone') }}"
                        required
                        placeholder="08xxxxxxxxxx"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>

                <div>
                    <label for="guardian_phone" class="block text-sm font-medium text-gray-700">
                        No. HP Orang Tua / Wali <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="tel"
                        inputmode="numeric"
                        pattern="[0-9]+"
                        maxlength="20"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        id="guardian_phone"
                        name="guardian_phone"
                        value="{{ old('guardian_phone') }}"
                        required
                        placeholder="08xxxxxxxxxx"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>
            </div>

            <div class="mb-4">
                <label for="origin_address" class="block text-sm font-medium text-gray-700">
                    Alamat Asal <span class="text-red-500">*</span>
                </label>
                <textarea
                    id="origin_address"
                    name="origin_address"
                    rows="3"
                    required
                    placeholder="Masukkan alamat asal sesuai KTP..."
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >{{ old('origin_address') }}</textarea>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="room_id" class="block text-sm font-medium text-gray-700">
                        Pilih Kamar
                    </label>
                    <select
                        id="room_id"
                        name="room_id"
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                        <option value="">-- Tanpa Kamar --</option>
                        @foreach($rooms as $room)
                            <option value="{{ $room->id }}" {{ old('room_id') == $room->id ? 'selected' : '' }}>
                                Kamar {{ $room->room_number }} (Rp {{ number_format($room->monthly_price, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="check_in_date" class="block text-sm font-medium text-gray-700">
                        Tanggal Check-In <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="check_in_date"
                        name="check_in_date"
                        value="{{ old('check_in_date', date('Y-m-d')) }}"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>
            </div>

            <div class="mb-6">
                <label for="due_day" class="block text-sm font-medium text-gray-700">
                    Tanggal Jatuh Tempo Bulanan (1-28) <span class="text-red-500">*</span>
                </label>
                <input
                    type="number"
                    id="due_day"
                    name="due_day"
                    min="1"
                    max="28"
                    value="{{ old('due_day', 10) }}"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >
                <span class="text-xs text-gray-500 mt-1 block">Tanggal rutin penagihan sewa kamar setiap bulan.</span>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('pemilik.tenants.index') }}" class="w-full sm:w-auto text-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm font-medium transition">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium shadow-sm transition cursor-pointer">
                    Simpan Penghuni
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
