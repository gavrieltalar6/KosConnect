@extends('layouts.app')
@section('title', 'Tagihan Saya')
@section('header', 'Tagihan Saya')

@section('content')
<div class="space-y-6">
    <div class="bg-white p-5 sm:p-6 rounded-xl shadow-sm border border-gray-200/80 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-gray-500">Total yang harus dibayar</p>
            <p class="text-2xl sm:text-3xl font-bold mt-1 {{ $totalUnpaid > 0 ? 'text-red-600' : 'text-emerald-600' }}">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</p>
        </div>
        @if($totalUnpaid == 0)
            <span class="self-start sm:self-auto inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-semibold">
                <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                Tidak ada tunggakan
            </span>
        @endif
    </div>

    <div id="pay-alert" class="hidden px-4 py-3 rounded-xl text-sm font-medium"></div>

    <div class="bg-white rounded-xl shadow-sm border border-gray-200/80 overflow-hidden">
        <div class="px-4 sm:px-6 py-5 border-b border-gray-100">
            <h3 class="text-lg font-bold text-gray-900">Daftar Tagihan</h3>
            <p class="text-sm text-gray-500 mt-0.5">Riwayat tagihan sewa kamar bulanan dan pembayaran online.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50/75">
                        @foreach(['Periode', 'Kamar', 'Jumlah', 'Jatuh Tempo', 'Status'] as $h)
                            <th class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">{{ $h }}</th>
                        @endforeach
                        <th class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($invoices as $invoice)
                        @php
                            $paid = $invoice->status->value === 'paid';
                            $overdue = $invoice->isOverdue();
                        @endphp
                        <tr class="hover:bg-gray-50/80 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">{{ $invoice->period }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($invoice->room)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        Kamar {{ $invoice->room->room_number }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">Rp {{ number_format($invoice->amount, 0, ',', '.') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $invoice->due_date->format('d-m-Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($paid)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                        Lunas
                                    </span>
                                    <div class="text-xs text-gray-500 mt-1">{{ $invoice->paid_at?->format('d-m-Y') }}</div>
                                @elseif($overdue)
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-red-50 text-red-700 border border-red-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 animate-pulse"></span>
                                        Terlambat
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-50 text-amber-700 border border-amber-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        Belum Lunas
                                    </span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right">
                                @unless($paid)
                                    <button type="button" data-pay="{{ route('penghuni.invoices.snap-token', $invoice) }}"
                                        class="pay-btn inline-flex items-center justify-center gap-1.5 px-3.5 py-2 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs hover:shadow-sm transition-all duration-150 active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed cursor-pointer">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                                        </svg>
                                        Bayar Sekarang
                                    </button>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 bg-gray-100 text-gray-500 border border-gray-200 rounded text-xs font-medium">
                                        <svg class="w-3.5 h-3.5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                        Sudah Dibayar
                                    </span>
                                @endunless
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-6 py-12 text-center text-sm text-gray-500">Belum ada tagihan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<script src="{{ $snapJsUrl }}" data-client-key="{{ $clientKey }}"></script>
<script>
    const csrf = document.querySelector('meta[name="csrf-token"]')?.content ?? '{{ csrf_token() }}';
    const alertBox = document.getElementById('pay-alert');

    function showAlert(msg, type) {
        alertBox.className = 'px-4 py-3 rounded-xl text-sm font-medium border ' +
            (type === 'ok' ? 'bg-emerald-50 border-emerald-200 text-emerald-800'
             : type === 'info' ? 'bg-yellow-50 border-yellow-200 text-yellow-800'
             : 'bg-red-50 border-red-200 text-red-800');
        alertBox.textContent = msg;
    }

    // Status tagihan baru berubah setelah Midtrans mengirim notifikasi ke server,
    // jadi setelah sukses kita muat ulang sebentar lagi.
    function reloadSoon() { setTimeout(() => window.location.reload(), 2500); }

    document.querySelectorAll('.pay-btn').forEach(btn => {
        btn.addEventListener('click', async () => {
            if (typeof window.snap === 'undefined') {
                showAlert('Layanan pembayaran belum siap. Periksa koneksi atau Client Key Midtrans.', 'err');
                return;
            }
            btn.disabled = true;
            try {
                const res = await fetch(btn.dataset.pay, {
                    method: 'POST',
                    headers: { 'X-CSRF-TOKEN': csrf, 'Accept': 'application/json' },
                });
                const data = await res.json();
                if (!res.ok) throw new Error(data.message || 'Gagal memulai pembayaran.');

                window.snap.pay(data.token, {
                    onSuccess: () => { showAlert('Pembayaran berhasil. Memperbarui status…', 'ok'); reloadSoon(); },
                    onPending: () => { showAlert('Menunggu pembayaran Anda. Selesaikan sesuai instruksi yang ditampilkan.', 'info'); btn.disabled = false; },
                    onError:   () => { showAlert('Pembayaran gagal. Silakan coba lagi.', 'err'); btn.disabled = false; },
                    onClose:   () => { btn.disabled = false; },
                });
            } catch (e) {
                showAlert(e.message, 'err');
                btn.disabled = false;
            }
        });
    });
</script>
@endsection
