@extends('layouts.app')
@section('title', 'Profil Pemilik')
@section('header', 'Profil Pemilik')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Kartu Ringkasan Akun -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-4 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div class="flex items-center gap-4 min-w-0">
            <div class="w-14 h-14 rounded-2xl bg-indigo-100 text-indigo-700 flex items-center justify-center text-xl font-bold shrink-0">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div class="min-w-0">
                <h3 class="text-lg font-bold text-gray-900 truncate">{{ $user->name }}</h3>
                <p class="text-sm text-gray-500 truncate">{{ $user->email }}</p>
            </div>
        </div>
        <div class="flex items-center gap-2 shrink-0">
            @if($user->telegram_chat_id)
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-blue-50 text-blue-700 border border-blue-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                    Telegram Terhubung
                </span>
            @else
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                    Telegram Belum Terhubung
                </span>
            @endif
            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-200">
                Pemilik
            </span>
        </div>
    </div>

    <!-- Form Pengaturan Profil -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="bg-indigo-700 px-4 sm:px-6 py-4 flex items-center gap-2.5 text-white">
            <svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0zm6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
            <div>
                <h4 class="text-base font-bold text-white">Pengaturan Akun Pemilik</h4>
                <p class="text-xs text-indigo-100">Perbarui nama, email login, atau password akun Anda.</p>
            </div>
        </div>

        <form action="{{ route('pemilik.profile.update') }}" method="POST">
            @csrf
            @method('PUT')

            <div class="p-4 sm:p-6 space-y-6">
                @if ($errors->any())
                    <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl text-sm">
                        <ul class="list-disc list-inside space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Informasi Dasar -->
                <div class="space-y-4">
                    <div>
                        <label for="name" class="block text-sm font-semibold text-gray-700 mb-1">
                            Nama Pemilik <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="text"
                            id="name"
                            name="name"
                            value="{{ old('name', $user->name) }}"
                            required
                            class="block w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                            placeholder="Masukkan nama pemilik..."
                        >
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-semibold text-gray-700 mb-1">
                            Email Pemilik <span class="text-red-500">*</span>
                        </label>
                        <input
                            type="email"
                            id="email"
                            name="email"
                            value="{{ old('email', $user->email) }}"
                            required
                            class="block w-full px-3.5 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                            placeholder="contoh@email.com"
                        >
                    </div>
                </div>

                <!-- Pembatas Bagian Password -->
                <div class="border-t border-gray-100 pt-5">
                    <div class="mb-4">
                        <h5 class="text-sm font-bold text-gray-800">Ubah Password</h5>
                        <p class="text-xs text-gray-500 mt-0.5">
                            Kosongkan kedua kolom di bawah jika tidak ingin mengubah password. Jika ingin mengubah, masukkan password baru sebanyak <strong>2 kali</strong> dan pastikan sama. Setelah password diubah, Anda akan otomatis keluar dan diminta login ulang dengan password baru.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-1">
                                Password Baru
                            </label>
                            <div class="relative">
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    minlength="6"
                                    autocomplete="new-password"
                                    placeholder="Minimal 6 karakter..."
                                    class="block w-full pl-3.5 pr-10 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                >
                                <button type="button" onclick="toggleVisibility('password', this)" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600 cursor-pointer" title="Lihat/Sembunyikan Password">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-1">
                                Ulangi Password Baru
                            </label>
                            <div class="relative">
                                <input
                                    type="password"
                                    id="password_confirmation"
                                    name="password_confirmation"
                                    minlength="6"
                                    autocomplete="new-password"
                                    placeholder="Ketik ulang password baru..."
                                    class="block w-full pl-3.5 pr-10 py-2.5 text-sm bg-gray-50 border border-gray-200 rounded-xl focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition"
                                >
                                <button type="button" onclick="toggleVisibility('password_confirmation', this)" class="absolute inset-y-0 right-0 px-3 flex items-center text-gray-400 hover:text-gray-600 cursor-pointer" title="Lihat/Sembunyikan Password">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <p id="passwordMatchHint" class="text-xs mt-2 hidden"></p>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-4 sm:px-6 py-4 flex flex-col-reverse sm:flex-row sm:items-center sm:justify-end gap-2 sm:gap-3 border-t border-gray-100">
                <a href="{{ route('pemilik.dashboard') }}" class="w-full sm:w-auto text-center px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-semibold rounded-lg transform transition-all duration-150 hover:scale-105 active:scale-95">
                    Kembali
                </a>
                <button type="submit" id="submitProfileBtn" class="w-full sm:w-auto px-5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transform transition-all duration-150 hover:scale-105 active:scale-95 cursor-pointer">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

    <!-- Card Integrasi Telegram & Reset Password via OTP Telegram -->
    <div id="telegram-reset" class="bg-white rounded-2xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="bg-indigo-700 px-6 py-4 flex items-center gap-2.5 text-white">
            <svg class="w-5 h-5 text-indigo-200 fill-current shrink-0" viewBox="0 0 24 24">
                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.34-.674.34l.205-3.05 5.566-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.643-.204-.657-.643.136-.953l11.57-4.458c.538-.196 1.006.128.832.894z"/>
            </svg>
            <div>
                <h4 class="text-base font-bold text-white">Integrasi Telegram Pemilik</h4>
                <p class="text-xs text-indigo-100">Hubungkan akun Telegram agar Anda bisa mereset password kapan saja lewat perintah <code class="font-semibold">/resetpass</code> di bot.</p>
            </div>
        </div>

        <div class="p-6 space-y-6">
            <!-- Status Integrasi Telegram -->
            <div class="p-5 rounded-xl border {{ $user->telegram_chat_id ? 'bg-blue-50/50 border-blue-200' : 'bg-amber-50/50 border-amber-200' }}">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div class="flex items-start gap-3.5">
                        <div class="w-10 h-10 rounded-xl {{ $user->telegram_chat_id ? 'bg-blue-600 text-white' : 'bg-amber-500 text-white' }} flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                <path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.34-.674.34l.205-3.05 5.566-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.643-.204-.657-.643.136-.953l11.57-4.458c.538-.196 1.006.128.832.894z"/>
                            </svg>
                        </div>
                        <div>
                            <div class="flex flex-wrap items-center gap-2">
                                <h5 class="text-sm font-bold text-gray-900">Integrasi Akun Telegram Pemilik</h5>
                                @if($user->telegram_chat_id)
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-blue-100 text-blue-800 border border-blue-200">
                                        Sudah Terhubung
                                    </span>
                                @else
                                    <span class="px-2 py-0.5 rounded-full text-[11px] font-bold bg-amber-100 text-amber-800 border border-amber-200">
                                        Belum Terhubung
                                    </span>
                                @endif
                            </div>

                            @if($user->telegram_chat_id)
                                <p class="text-xs text-gray-600 mt-1">
                                    ID Chat Telegram: <span class="font-mono font-semibold text-gray-800">{{ $user->telegram_chat_id }}</span>
                                </p>
                            @else
                                <p class="text-xs text-amber-800 mt-1.5 leading-relaxed">
                                    Klik tombol <strong>Hubungkan ke Bot Telegram</strong>, tekan <strong>Start</strong> di Telegram, lalu muat ulang halaman ini.
                                </p>
                                @if(!$botUsername)
                                    <p class="text-xs text-red-700 font-semibold mt-1">
                                        <code>TELEGRAM_BOT_USERNAME</code> belum diatur di file <code>.env</code>.
                                    </p>
                                @endif
                            @endif
                        </div>
                    </div>

                    <div class="flex flex-wrap items-center gap-2 shrink-0">
                        @if($user->telegram_chat_id)
                            <button type="button"
                                    onclick="openDisconnectOwnerTelegramModal()"
                                    class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-red-50 text-red-700 hover:bg-red-600 hover:text-white border border-red-200 text-xs font-bold rounded-lg transition cursor-pointer">
                                Putuskan Koneksi
                            </button>
                        @elseif($telegramLink)
                            <a href="{{ $telegramLink }}" target="_blank" rel="noopener noreferrer"
                               class="inline-flex items-center gap-2 px-4 py-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-bold rounded-lg shadow-sm transition hover:scale-105 active:scale-95">
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 24 24"><path d="M12 0C5.373 0 0 5.373 0 12s5.373 12 12 12 12-5.373 12-12S18.627 0 12 0zm5.894 8.221l-1.97 9.28c-.145.658-.537.818-1.084.508l-3-2.21-1.446 1.394c-.14.18-.357.34-.674.34l.205-3.05 5.566-5.022c.24-.213-.054-.334-.373-.121l-6.869 4.326-2.96-.924c-.643-.204-.657-.643.136-.953l11.57-4.458c.538-.196 1.006.128.832.894z"/></svg>
                                Hubungkan ke Bot Telegram
                            </a>
                            <a href="{{ route('pemilik.profile.edit') }}"
                               class="inline-flex items-center px-3 py-2 bg-white hover:bg-gray-100 text-gray-700 border border-gray-300 text-xs font-semibold rounded-lg transition">
                                Cek Status
                            </a>
                        @else
                            <span class="text-xs font-semibold text-red-600">
                                Bot Telegram belum dikonfigurasi (.env)
                            </span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Panduan Perintah /resetpass -->
            <div class="bg-gray-50 border border-gray-200/80 rounded-xl p-4 space-y-2">
                <div class="flex items-center gap-2 text-xs font-bold text-gray-800 uppercase tracking-wider">
                    <svg class="w-4 h-4 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    Cara Reset Password Jika Lupa
                </div>
                <ol class="text-xs text-gray-600 space-y-1.5 list-decimal list-inside leading-relaxed">
                    <li>Pastikan akun Telegram Anda sudah <strong>Terhubung</strong> pada bagian di atas.</li>
                    <li>Buka chat dengan bot Telegram KosConnect{{ $botUsername ? " (@{$botUsername})" : '' }}, lalu kirim perintah <code class="px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-800 font-mono font-bold">/resetpass</code>.</li>
                    <li>Sistem akan langsung mengubah password akun pemilik menjadi <strong>kode acak 8 karakter</strong> dan mengirimkannya ke chat Telegram Anda.</li>
                    <li>Jika akun pemilik masih dalam kondisi login, sesi aktif akan otomatis dikeluarkan ke halaman login. Gunakan kode tersebut untuk login ulang ke KosConnect, lalu segera ubah kembali password Anda di halaman ini.</li>
                </ol>
            </div>
        </div>
    </div>
</div>

<!-- Modal Konfirmasi Putuskan Telegram Pemilik -->
<div id="disconnectOwnerTelegramModal" class="fixed inset-0 z-50 hidden overflow-y-auto" aria-labelledby="disconnect-owner-telegram-title" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 py-6 text-center">
        <div id="disconnectOwnerTelegramBackdrop"
             onclick="closeDisconnectOwnerTelegramModal()"
             class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs opacity-0 transition-opacity duration-300"></div>

        <div id="disconnectOwnerTelegramPanel"
             class="relative bg-white rounded-2xl shadow-2xl max-w-md w-full overflow-hidden text-left transform opacity-0 scale-95 translate-y-4 transition-all duration-300">
            <div class="bg-indigo-700 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-white/15 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                    <h3 id="disconnect-owner-telegram-title" class="text-base font-bold text-white">
                        Putuskan Koneksi Telegram
                    </h3>
                </div>
                <button type="button" onclick="closeDisconnectOwnerTelegramModal()" class="text-indigo-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="p-6 space-y-3">
                <p class="text-sm text-gray-700 leading-relaxed">
                    Apakah Anda yakin ingin memutuskan koneksi akun Telegram (<span class="font-mono font-semibold text-gray-900">{{ $user->telegram_chat_id }}</span>) dari akun Pemilik?
                </p>
                <div class="bg-amber-50 border border-amber-200 rounded-xl p-3.5 text-xs text-amber-800 leading-relaxed">
                    Setelah diputuskan, perintah <code class="font-mono font-bold">/resetpass</code> di Telegram tidak akan berfungsi sampai Anda menghubungkan akun Telegram kembali.
                </div>
            </div>

            <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
                <button type="button"
                        onclick="closeDisconnectOwnerTelegramModal()"
                        class="px-4 py-2 text-xs font-bold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition cursor-pointer">
                    Batal
                </button>
                <form action="{{ route('pemilik.profile.telegram.disconnect') }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-sm transition cursor-pointer">
                        Ya, Putuskan Koneksi
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
    function toggleVisibility(inputId, btn) {
        const input = document.getElementById(inputId);
        if (!input) return;
        const isPassword = input.type === 'password';
        input.type = isPassword ? 'text' : 'password';
        btn.classList.toggle('text-indigo-600', isPassword);
        btn.classList.toggle('text-gray-400', !isPassword);
    }

    const pwInput = document.getElementById('password');
    const pwConfirmInput = document.getElementById('password_confirmation');
    const pwHint = document.getElementById('passwordMatchHint');

    function checkPasswordMatch() {
        const pw = pwInput.value;
        const confirm = pwConfirmInput.value;

        if (!pw && !confirm) {
            pwHint.classList.add('hidden');
            pwConfirmInput.setCustomValidity('');
            return;
        }

        pwHint.classList.remove('hidden');

        if (pw === confirm && pw.length >= 6) {
            pwHint.textContent = 'Password cocok.';
            pwHint.className = 'text-xs mt-2 font-medium text-emerald-600';
            pwConfirmInput.setCustomValidity('');
        } else if (pw !== confirm) {
            pwHint.textContent = 'Konfirmasi password belum sama.';
            pwHint.className = 'text-xs mt-2 font-medium text-red-600';
            pwConfirmInput.setCustomValidity('Konfirmasi password harus sama dengan password baru.');
        } else {
            pwHint.textContent = 'Password minimal 6 karakter.';
            pwHint.className = 'text-xs mt-2 font-medium text-amber-600';
            pwConfirmInput.setCustomValidity('');
        }
    }

    pwInput.addEventListener('input', checkPasswordMatch);
    pwConfirmInput.addEventListener('input', checkPasswordMatch);

    function openDisconnectOwnerTelegramModal() {
        const modal = document.getElementById('disconnectOwnerTelegramModal');
        const backdrop = document.getElementById('disconnectOwnerTelegramBackdrop');
        const panel = document.getElementById('disconnectOwnerTelegramPanel');

        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                panel.classList.remove('opacity-0', 'scale-95', 'translate-y-4');
                panel.classList.add('opacity-100', 'scale-100', 'translate-y-0');
            });
        });
    }

    function closeDisconnectOwnerTelegramModal() {
        const modal = document.getElementById('disconnectOwnerTelegramModal');
        const backdrop = document.getElementById('disconnectOwnerTelegramBackdrop');
        const panel = document.getElementById('disconnectOwnerTelegramPanel');

        backdrop.classList.add('opacity-0');
        panel.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
        panel.classList.add('opacity-0', 'scale-95', 'translate-y-4');

        setTimeout(() => {
            modal.classList.add('hidden');
        }, 300);
    }
</script>
@endsection
