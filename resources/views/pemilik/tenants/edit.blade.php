@extends('layouts.app')
@section('title', 'Edit Penghuni - ' . $tenant->full_name)
@section('header', 'Edit Penghuni: ' . $tenant->full_name)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Kartu Informasi Penghuni -->
    <div class="bg-white p-4 sm:p-6 rounded shadow border-l-4 border-indigo-500">
        <h3 class="text-md font-semibold text-gray-800 mb-3 text-center">Informasi Penghuni Saat Ini</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <span class="text-gray-500 block">Nama Lengkap:</span>
                <span class="font-medium text-gray-900 text-base">{{ $tenant->full_name }}</span>
            </div>
            <div>
                <span class="text-gray-500 block">Email Login:</span>
                <span class="font-medium text-gray-900">{{ $tenant->user->email ?? '-' }}</span>
            </div>
            <div>
                <span class="text-gray-500 block">Status Penghuni:</span>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $tenant->status->value === 'active' ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                    {{ $tenant->status->getLabel() }}
                </span>
            </div>
            <div>
                <span class="text-gray-500 block">Kamar Saat Ini:</span>
                <span class="font-medium text-gray-900">
                    {{ $tenant->room ? 'Kamar ' . $tenant->room->room_number : 'Belum ada kamar' }}
                </span>
            </div>
        </div>
    </div>

    <!-- Form Edit Penghuni -->
    <div class="bg-white p-4 sm:p-6 rounded shadow">
        <div class="mb-5 text-center">
            <h4 class="text-lg font-semibold text-gray-800">Perbarui Data Penghuni</h4>
            <p class="text-sm text-gray-600 mt-1">
                Sesuaikan data pribadi, kontak wali, penempatan kamar, atau jadwal jatuh tempo penghuni.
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

        <form action="{{ route('pemilik.tenants.update', $tenant) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="full_name" class="block text-sm font-medium text-gray-700">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="full_name"
                    name="full_name"
                    value="{{ old('full_name', $tenant->full_name) }}"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >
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
                        value="{{ old('phone', $tenant->phone) }}"
                        required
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
                        value="{{ old('guardian_phone', $tenant->guardian_phone) }}"
                        required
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
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >{{ old('origin_address', $tenant->origin_address) }}</textarea>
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
                            <option value="{{ $room->id }}" {{ old('room_id', $tenant->room_id) == $room->id ? 'selected' : '' }}>
                                Kamar {{ $room->room_number }} (Rp {{ number_format($room->monthly_price, 0, ',', '.') }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="status" class="block text-sm font-medium text-gray-700">
                        Status Penghuni <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="status"
                        name="status"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                        <option value="active" {{ old('status', $tenant->status->value) === 'active' ? 'selected' : '' }}>Aktif</option>
                        <option value="inactive" {{ old('status', $tenant->status->value) === 'inactive' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="check_in_date" class="block text-sm font-medium text-gray-700">
                        Tanggal Check-In <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="check_in_date"
                        name="check_in_date"
                        value="{{ old('check_in_date', $tenant->check_in_date->format('Y-m-d')) }}"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>

                <div>
                    <label for="due_day" class="block text-sm font-medium text-gray-700">
                        Tanggal Jatuh Tempo (1-28) <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        id="due_day"
                        name="due_day"
                        min="1"
                        max="28"
                        value="{{ old('due_day', $tenant->due_day) }}"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                    <span class="text-xs text-gray-500 mt-1 block">Tanggal rutin tagihan tiap bulan.</span>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('pemilik.tenants.index') }}" class="w-full sm:w-auto text-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm font-medium transition">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium shadow-sm transition cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
