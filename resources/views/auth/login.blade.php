<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Masuk - {{ config('app.name', 'KosConnect') }}</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 font-sans text-gray-900 antialiased selection:bg-indigo-600 selection:text-white">
    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Panel Kiri: Brand Showcase (Desktop) -->
        <div class="hidden lg:flex lg:w-[52%] relative overflow-hidden bg-gradient-to-br from-indigo-950 via-indigo-800 to-indigo-700 text-white p-12 xl:p-16 flex-col justify-between">
            <!-- Dekorasi Latar Belakang Geometris & Glow -->
            <div class="pointer-events-none absolute inset-0">
                <div class="absolute -top-24 -left-24 w-96 h-96 rounded-full bg-indigo-500/25 blur-3xl"></div>
                <div class="absolute bottom-0 right-0 w-[28rem] h-[28rem] rounded-full bg-blue-500/20 blur-3xl translate-x-1/4 translate-y-1/4"></div>
                <svg class="absolute inset-0 w-full h-full opacity-[0.06]" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="kos-grid" width="36" height="36" patternUnits="userSpaceOnUse">
                            <path d="M 36 0 L 0 0 0 36" fill="none" stroke="white" stroke-width="1"/>
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#kos-grid)"/>
                </svg>
            </div>

            <!-- Brand Header -->
            <div class="relative z-10 flex items-center gap-4">
                <div class="w-13 h-13 rounded-2xl bg-white/15 backdrop-blur-md border border-white/25 p-1.5 shadow-xl flex items-center justify-center shrink-0">
                    <img src="{{ asset('images/logo-login.png') }}" alt="Logo KosConnect" class="w-full h-full object-contain rounded-xl">
                </div>
                <div>
                    <span class="text-2xl font-extrabold tracking-tight text-white block leading-none">{{ config('app.name', 'KosConnect') }}</span>
                    <span class="text-xs font-medium text-indigo-200 tracking-wide mt-1 block">Smart Boarding House Platform</span>
                </div>
            </div>

            <!-- Hero Copy & Feature Bento -->
            <div class="relative z-10 max-w-xl my-auto py-8 space-y-8">
                <div class="space-y-4">
                    <div class="inline-flex items-center gap-2 px-3 py-1 rounded-full bg-white/10 border border-white/20 text-xs font-semibold text-indigo-100 backdrop-blur-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span>
                        Ekosistem Manajemen Kos Terpadu
                    </div>
                    <h1 class="text-4xl xl:text-[2.65rem] font-extrabold tracking-tight leading-[1.15] text-white">
                        Kelola Kos Lebih Tenang, Rapi, dan Transparan.
                    </h1>
                    <p class="text-base text-indigo-100/90 leading-relaxed max-w-lg">
                        Satu portal terintegrasi untuk pemilik, pengurus, dan penghuni — mulai dari tagihan bulanan hingga pengingat otomatis Telegram.
                    </p>
                </div>

                <!-- 3 Feature Cards -->
                <div class="grid grid-cols-1 gap-3.5">
                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 hover:bg-white/[0.14] transition">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/40 border border-white/20 flex items-center justify-center shrink-0 text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5h6m-6 4h6m-6 4h6m-9 7V4a1 1 0 011-1h12a1 1 0 011 1v16l-3-2-3 2-3-2-3 2-3-2z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white">Tagihan & Pembayaran Real-Time</h3>
                            <p class="text-xs text-indigo-100/80 mt-0.5 leading-relaxed">Pantau status iuran kamar secara akurat tanpa catatan manual yang tercecer.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 hover:bg-white/[0.14] transition">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/40 border border-white/20 flex items-center justify-center shrink-0 text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white">Pengingat Otomatis via Telegram</h3>
                            <p class="text-xs text-indigo-100/80 mt-0.5 leading-relaxed">Notifikasi jatuh tempo H-7, H-1, dan hari-H langsung ke Telegram penghuni.</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-4 p-4 rounded-2xl bg-white/10 backdrop-blur-md border border-white/15 hover:bg-white/[0.14] transition">
                        <div class="w-10 h-10 rounded-xl bg-indigo-500/40 border border-white/20 flex items-center justify-center shrink-0 text-white">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-white">Kebersihan & Laporan Terdokumentasi</h3>
                            <p class="text-xs text-indigo-100/80 mt-0.5 leading-relaxed">Jadwal pembersihan kamar dan tindak lanjut kerusakan tercatat rapi dalam satu tempat.</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="relative z-10 flex items-center justify-between text-xs text-indigo-200/80 border-t border-white/15 pt-5">
                <span>&copy; {{ date('Y') }} {{ config('app.name', 'KosConnect') }}</span>
                <span>Pemilik &bull; Pengurus &bull; Penghuni</span>
            </div>
        </div>

        <!-- Panel Kanan: Form Login -->
        <div class="flex-1 flex flex-col justify-center items-center p-6 sm:p-10 lg:p-14 relative overflow-hidden">
            <!-- Soft radial background accent -->
            <div class="pointer-events-none absolute -top-32 -right-32 w-96 h-96 rounded-full bg-indigo-100/70 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-32 w-80 h-80 rounded-full bg-blue-100/60 blur-3xl"></div>

            <div class="w-full max-w-md relative z-10 space-y-7">
                <!-- Brand Header untuk Mobile/Tablet -->
                <div class="flex flex-col items-center text-center lg:hidden">
                    <div class="w-16 h-16 rounded-2xl bg-indigo-700 p-1.5 shadow-lg shadow-indigo-700/25 mb-3">
                        <img src="{{ asset('images/logo-login.png') }}" alt="Logo KosConnect" class="w-full h-full object-contain rounded-xl">
                    </div>
                    <h1 class="text-2xl font-extrabold text-gray-900 tracking-tight">{{ config('app.name', 'KosConnect') }}</h1>
                    <p class="text-xs text-gray-500 mt-0.5">Sistem Manajemen Kos Modern</p>
                </div>

                <!-- Card Login -->
                <div class="bg-white rounded-3xl shadow-xl shadow-indigo-950/5 border border-gray-200/80 p-7 sm:p-9 space-y-6">
                    <!-- Header Form -->
                    <div class="flex items-start justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Masuk ke Akun</h2>
                            <p class="text-sm text-gray-500 mt-1">Masukkan email dan password Anda untuk mengakses dashboard.</p>
                        </div>
                        <div class="hidden sm:flex w-11 h-11 rounded-2xl bg-indigo-50 border border-indigo-100 p-1 items-center justify-center shrink-0">
                            <img src="{{ asset('images/logo-login.png') }}" alt="Logo" class="w-full h-full object-contain rounded-xl">
                        </div>
                    </div>

                    <!-- Alert Error -->
                    @if ($errors->any())
                        <div class="flex items-start gap-3 bg-red-50 border border-red-200 text-red-700 px-4 py-3.5 rounded-2xl text-sm">
                            <svg class="w-5 h-5 text-red-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                            </svg>
                            <ul class="space-y-0.5 font-medium">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <!-- Alert Status / Success -->
                    @if (session('status') || session('success'))
                        <div class="flex items-start gap-3 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3.5 rounded-2xl text-sm font-medium">
                            <svg class="w-5 h-5 text-emerald-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>{{ session('status') ?? session('success') }}</span>
                        </div>
                    @endif

                    <!-- Form -->
                    <form id="loginForm" action="{{ url('/login') }}" method="POST" class="space-y-5">
                        @csrf

                        <!-- Email -->
                        <div>
                            <label for="email" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Alamat Email
                            </label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                                <input
                                    type="email"
                                    id="email"
                                    name="email"
                                    value="{{ old('email') }}"
                                    required
                                    autofocus
                                    autocomplete="email"
                                    placeholder="nama@email.com"
                                    class="block w-full pl-11 pr-4 py-3 text-sm bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/15 focus:border-indigo-600 transition"
                                >
                            </div>
                        </div>

                        <!-- Password -->
                        <div>
                            <label for="password" class="block text-sm font-semibold text-gray-700 mb-1.5">
                                Password
                            </label>
                            <div class="relative">
                                <div class="pointer-events-none absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                                    </svg>
                                </div>
                                <input
                                    type="password"
                                    id="password"
                                    name="password"
                                    required
                                    autocomplete="current-password"
                                    placeholder="Masukkan password Anda"
                                    class="block w-full pl-11 pr-11 py-3 text-sm bg-gray-50 border border-gray-200 rounded-xl text-gray-900 placeholder:text-gray-400 focus:bg-white focus:outline-none focus:ring-4 focus:ring-indigo-500/15 focus:border-indigo-600 transition"
                                >
                                <button type="button"
                                        onclick="togglePasswordVisibility()"
                                        aria-label="Tampilkan atau sembunyikan password"
                                        class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-gray-400 hover:text-indigo-600 transition cursor-pointer">
                                    <svg id="eyeOpen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    <svg id="eyeClosed" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"/>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <!-- Remember me -->
                        <div class="flex items-center justify-between pt-0.5">
                            <label class="inline-flex items-center gap-2 cursor-pointer select-none">
                                <input type="checkbox" name="remember" class="w-4 h-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500 cursor-pointer">
                                <span class="text-xs font-medium text-gray-600">Ingat saya di perangkat ini</span>
                            </label>
                        </div>

                        <!-- Submit Button -->
                        <button type="submit" id="loginSubmitBtn"
                                class="w-full py-3 px-4 bg-indigo-600 hover:bg-indigo-700 active:scale-[0.99] text-white text-sm font-bold rounded-xl shadow-lg shadow-indigo-600/25 transition-all duration-150 flex items-center justify-center gap-2 cursor-pointer">
                            <span id="loginBtnText">Masuk ke Dashboard</span>
                            <svg id="loginBtnArrow" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                            </svg>
                            <svg id="loginBtnSpinner" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                        </button>
                    </form>

                    <!-- Helper Info Lupa Password -->
                    <div class="pt-4 border-t border-gray-100 text-center">
                        <p class="text-xs text-gray-500 leading-relaxed">
                            Lupa password? Penghuni & pengurus dapat menghubungi admin kos, atau gunakan <span class="font-semibold text-indigo-600">/resetpass</span> via Telegram untuk Pemilik.
                        </p>
                    </div>
                </div>

                <p class="text-center text-xs text-gray-400 lg:hidden">
                    &copy; {{ date('Y') }} {{ config('app.name', 'KosConnect') }} &bull; Sistem Manajemen Kos Modern
                </p>
            </div>
        </div>
    </div>

    <script>
        function togglePasswordVisibility() {
            const input = document.getElementById('password');
            const eyeOpen = document.getElementById('eyeOpen');
            const eyeClosed = document.getElementById('eyeClosed');
            if (!input) return;

            const isPassword = input.type === 'password';
            input.type = isPassword ? 'text' : 'password';
            eyeOpen.classList.toggle('hidden', isPassword);
            eyeClosed.classList.toggle('hidden', !isPassword);
        }

        document.getElementById('loginForm')?.addEventListener('submit', function () {
            const btn = document.getElementById('loginSubmitBtn');
            const text = document.getElementById('loginBtnText');
            const arrow = document.getElementById('loginBtnArrow');
            const spinner = document.getElementById('loginBtnSpinner');
            if (btn && text && arrow && spinner) {
                btn.disabled = true;
                btn.classList.add('opacity-80', 'cursor-not-allowed');
                text.textContent = 'Sedang masuk...';
                arrow.classList.add('hidden');
                spinner.classList.remove('hidden');
            }
        });
    </script>
</body>
</html>
