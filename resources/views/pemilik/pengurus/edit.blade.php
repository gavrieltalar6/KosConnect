@extends('layouts.app')
@section('title', 'Edit Pengurus - ' . $user->name)
@section('header', 'Edit Pengurus: ' . $user->name)

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Kartu Informasi Pengurus -->
    <div class="bg-white p-4 sm:p-6 rounded shadow border-l-4 border-indigo-500">
        <h3 class="text-md font-semibold text-gray-800 mb-3 text-center">Informasi Pengurus Saat Ini</h3>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div>
                <span class="text-gray-500 block">Nama Lengkap:</span>
                <span class="font-medium text-gray-900 text-base">{{ $user->name }}</span>
            </div>
            <div>
                <span class="text-gray-500 block">Email Login:</span>
                <span class="font-medium text-gray-900">{{ $user->email }}</span>
            </div>
            <div>
                <span class="text-gray-500 block">Status Akun:</span>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold {{ $user->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-red-100 text-red-800' }}">
                    {{ $user->is_active ? 'Aktif' : 'Nonaktif' }}
                </span>
            </div>
            <div>
                <span class="text-gray-500 block">Peran (Role):</span>
                <span class="inline-block mt-1 px-2.5 py-0.5 rounded-full text-xs font-semibold bg-purple-100 text-purple-800">
                    Pengurus
                </span>
            </div>
        </div>
    </div>

    <!-- Form Edit Pengurus -->
    <div class="bg-white p-4 sm:p-6 rounded shadow">
        <div class="mb-5 text-center">
            <h4 class="text-lg font-semibold text-gray-800">Perbarui Data Pengurus</h4>
            <p class="text-sm text-gray-600 mt-1">
                Sesuaikan nama lengkap, email login, status keaktifan, atau password akun pengurus.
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

        <form action="{{ route('pemilik.pengurus.update', $user) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-4">
                <label for="name" class="block text-sm font-medium text-gray-700">
                    Nama Lengkap <span class="text-red-500">*</span>
                </label>
                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name', $user->name) }}"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">
                        Email Login <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $user->email) }}"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>

                <div>
                    <label for="is_active" class="block text-sm font-medium text-gray-700">
                        Status Akun <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="is_active"
                        name="is_active"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                        <option value="1" {{ (string) old('is_active', (int) $user->is_active) === '1' ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ (string) old('is_active', (int) $user->is_active) === '0' ? 'selected' : '' }}>Nonaktif</option>
                    </select>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">
                        Password Baru
                    </label>
                    <input
                        type="password"
                        id="password"
                        name="password"
                        minlength="6"
                        autocomplete="new-password"
                        placeholder="Kosongkan jika tidak diubah..."
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                    <span class="text-xs text-gray-500 mt-1 block">Minimal 6 karakter. Kosongkan jika tidak ingin mengubah password.</span>
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-gray-700">
                        Konfirmasi Password Baru
                    </label>
                    <input
                        type="password"
                        id="password_confirmation"
                        name="password_confirmation"
                        minlength="6"
                        autocomplete="new-password"
                        placeholder="Ketik ulang password baru..."
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                    <span class="text-xs text-gray-500 mt-1 block">Pastikan sama persis dengan kolom password baru.</span>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('pemilik.pengurus.index') }}" class="w-full sm:w-auto text-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm font-medium transition">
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
