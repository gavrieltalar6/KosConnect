@extends('layouts.app')
@section('title', 'Manajemen Tagihan')
@section('header', 'Manajemen Tagihan')

@section('content')
<div class="space-y-6">
    <!-- Filter & Search Toolbar Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200/80 p-4 sm:p-5">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
            <!-- Filter Tabs -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('pemilik.invoices.index', ['status' => 'all', 'search' => $search]) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ $statusFilter === 'all' ? 'bg-indigo-600 text-white shadow-xs' : 'bg-gray-100 text-gray-600 hover:bg-gray-200' }}">
                    Semua Status ({{ $totalCount }})
                </a>
                <a href="{{ route('pemilik.invoices.index', ['status' => 'unpaid', 'search' => $search]) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ $statusFilter === 'unpaid' ? 'bg-red-600 text-white shadow-xs' : 'bg-red-50 text-red-700 hover:bg-red-100' }}">
                    Belum Lunas ({{ $unpaidCount }})
                </a>
                <a href="{{ route('pemilik.invoices.index', ['status' => 'paid', 'search' => $search]) }}"
                   class="px-3 py-1.5 text-xs font-semibold rounded-lg transition-colors {{ $statusFilter === 'paid' ? 'bg-emerald-600 text-white shadow-xs' : 'bg-emerald-50 text-emerald-700 hover:bg-emerald-100' }}">
                    Lunas ({{ $paidCount }})
                </a>
            </div>

            <!-- Search Form -->
            <form action="{{ route('pemilik.invoices.index') }}" method="GET" class="flex flex-wrap sm:flex-nowrap items-center gap-2 w-full md:w-auto">
                <input type="hidden" name="status" value="{{ $statusFilter }}">
                <div class="relative flex-1 sm:flex-initial">
                    <input type="text"
                           name="search"
                           value="{{ $search }}"
                           placeholder="Cari penghuni, kamar, periode..."
                           class="w-full sm:w-64 pl-9 pr-3 py-1.5 text-xs bg-gray-50 border border-gray-200 rounded-lg focus:bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500 transition">
                    <svg class="w-4 h-4 text-gray-400 absolute left-2.5 top-2" width="16" height="16" style="width: 16px; height: 16px;" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <button type="submit" class="px-3 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold rounded-lg shadow-xs transition cursor-pointer">
                    Cari
                </button>
                @if($search)
                    <a href="{{ route('pemilik.invoices.index', ['status' => $statusFilter]) }}" class="px-2.5 py-1.5 text-xs text-gray-500 hover:text-gray-700 bg-gray-100 hover:bg-gray-200 rounded-lg transition">
                        Reset
                    </a>
                @endif
            </form>
        </div>
    </div>

    <!-- Main Table Card -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200/80 overflow-hidden">
        <!-- Card Header -->
        <div class="px-4 sm:px-6 py-5 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h3 class="text-lg font-bold text-gray-900">Semua Tagihan</h3>
                <p class="text-sm text-gray-500 mt-0.5">Kelola tagihan sewa kamar bulanan dan catat pembayaran penghuni.</p>
            </div>
            <a href="{{ route('pemilik.invoices.create') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white text-sm font-semibold rounded-lg shadow-sm transition-colors duration-150 shrink-0 w-full sm:w-auto">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                </svg>
                Buat Tagihan Baru
            </a>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead>
                    <tr class="bg-gray-50/75">
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Penghuni</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Kamar</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Periode</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jumlah</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Jatuh Tempo</th>
                        <th scope="col" class="px-6 py-3.5 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                        <th scope="col" class="px-6 py-3.5 text-right text-xs font-semibold text-gray-500 uppercase tracking-wider">Aksi</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($invoices as $invoice)
                        @php
                            $isPaid = $invoice->status->value === 'paid';
                        @endphp
                        <tr class="hover:bg-gray-50/80 transition-colors duration-150">
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="font-semibold text-gray-900">{{ $invoice->tenant->full_name ?? '-' }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                @if($invoice->room)
                                    <span class="inline-flex items-center px-2.5 py-1 rounded-md text-xs font-semibold bg-indigo-50 text-indigo-700 border border-indigo-100">
                                        Kamar {{ $invoice->room->room_number }}
                                    </span>
                                @else
                                    <span class="text-xs text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700 font-medium">{{ $invoice->period }}</td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm font-semibold text-gray-900">
                                Rp {{ number_format($invoice->amount, 0, ',', '.') }}
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-700">{{ $invoice->due_date->format('d-m-Y') }}</td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold border {{ $isPaid ? 'bg-emerald-50 text-emerald-700 border-emerald-200' : 'bg-red-50 text-red-700 border-red-200' }}">
                                    <span class="w-1.5 h-1.5 rounded-full {{ $isPaid ? 'bg-emerald-500' : 'bg-red-500' }}"></span>
                                    {{ $isPaid ? 'Lunas' : 'Belum Lunas' }}
                                </span>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                @if($invoice->status->value === 'unpaid')
                                    <a href="{{ route('pemilik.invoices.payment.create', $invoice) }}"
                                       class="inline-flex items-center gap-1 px-2.5 py-1 bg-blue-50 text-blue-700 hover:bg-blue-600 hover:text-white border border-blue-200 rounded text-xs font-medium transition">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                                        </svg>
                                        Bayar
                                    </a>
                                @else
                                    @php
                                        $latestPayment = $invoice->payments->sortByDesc('id')->first();
                                        $isManualPayment = $latestPayment && !is_null($latestPayment->recorded_by);
                                        $paymentMethod = $latestPayment?->method
                                            ?: ($isManualPayment ? 'Manual (Pengurus)' : 'Midtrans');
                                        $paymentNote = $latestPayment?->note ?: '-';
                                        $paidAtLabel = ($latestPayment?->paid_at ?? $invoice->paid_at)?->format('d M Y, H:i') ?? '-';
                                        $recordedBy = $isManualPayment ? ($latestPayment->recorder?->name ?? 'Pengurus') : 'Otomatis (Midtrans)';
                                    @endphp
                                    <button type="button"
                                            onclick="openPaymentDetailModal({{ json_encode([
                                                'tenant' => $invoice->tenant->full_name ?? '-',
                                                'room' => $invoice->room ? 'Kamar ' . $invoice->room->room_number : '-',
                                                'period' => $invoice->period,
                                                'amount' => 'Rp ' . number_format($invoice->amount, 0, ',', '.'),
                                                'paidAt' => $paidAtLabel,
                                                'method' => $paymentMethod,
                                                'recordedBy' => $recordedBy,
                                                'note' => $paymentNote,
                                            ]) }})"
                                            class="inline-flex items-center gap-1 px-2.5 py-1 bg-indigo-50 text-indigo-700 hover:bg-indigo-600 hover:text-white border border-indigo-200 rounded text-xs font-medium transition cursor-pointer">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                        </svg>
                                        Detail Pembayaran
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-12 text-center text-sm text-gray-500">
                                {{ $search ? 'Tidak ada tagihan yang sesuai dengan pencarian.' : 'Belum ada data tagihan.' }}
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($invoices->hasPages())
            <div class="p-4 border-t border-gray-100 bg-gray-50/50">
                {{ $invoices->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal Detail Pembayaran -->
<div id="paymentDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen p-4">
        <div id="paymentDetailBackdrop" onclick="closePaymentDetailModal()" class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs transition-opacity duration-300 opacity-0"></div>
        <div id="paymentDetailPanel" class="relative z-10 w-full max-w-md bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all duration-300 opacity-0 scale-95 translate-y-4">
            <div class="bg-indigo-700 px-6 py-4 flex items-center justify-between text-white">
                <div class="flex items-center gap-2">
                    <svg class="w-5 h-5 text-indigo-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <h3 class="text-base font-bold text-white">Detail Pembayaran</h3>
                </div>
                <button type="button" onclick="closePaymentDetailModal()" class="text-indigo-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

            <div class="p-6 space-y-4">
                <div class="grid grid-cols-2 gap-4 bg-gray-50 p-4 rounded-xl border border-gray-100 text-sm">
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Penghuni</span>
                        <p id="pdTenant" class="font-bold text-gray-900 mt-0.5"></p>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Kamar</span>
                        <p id="pdRoom" class="font-semibold text-indigo-700 mt-0.5"></p>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Periode</span>
                        <p id="pdPeriod" class="font-semibold text-gray-800 mt-0.5"></p>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Total Dibayar</span>
                        <p id="pdAmount" class="font-bold text-emerald-700 mt-0.5"></p>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Tanggal Bayar</span>
                        <p id="pdPaidAt" class="text-xs font-medium text-gray-700 mt-0.5"></p>
                    </div>
                    <div>
                        <span class="text-[11px] font-semibold text-gray-400 uppercase">Metode Bayar</span>
                        <p id="pdMethod" class="text-xs font-bold text-indigo-700 mt-0.5"></p>
                    </div>
                </div>

                <div>
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Diproses / Dicatat Oleh</span>
                    <p id="pdRecordedBy" class="text-sm font-medium text-gray-800 mt-1"></p>
                </div>

                <div>
                    <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Catatan Pembayaran</span>
                    <div id="pdNote" class="mt-1.5 p-3.5 bg-gray-50 rounded-xl text-sm text-gray-700 leading-relaxed whitespace-pre-line border border-gray-100"></div>
                </div>
            </div>

            <div class="bg-gray-50 px-6 py-3.5 flex justify-end border-t border-gray-100">
                <button type="button" onclick="closePaymentDetailModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-800 text-sm font-semibold rounded-lg transition cursor-pointer">
                    Tutup
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    function openPaymentDetailModal(data) {
        document.getElementById('pdTenant').textContent = data.tenant;
        document.getElementById('pdRoom').textContent = data.room;
        document.getElementById('pdPeriod').textContent = data.period;
        document.getElementById('pdAmount').textContent = data.amount;
        document.getElementById('pdPaidAt').textContent = data.paidAt;
        document.getElementById('pdMethod').textContent = data.method;
        document.getElementById('pdRecordedBy').textContent = data.recordedBy;
        document.getElementById('pdNote').textContent = data.note;

        const modal = document.getElementById('paymentDetailModal');
        const backdrop = document.getElementById('paymentDetailBackdrop');
        const panel = document.getElementById('paymentDetailPanel');
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';

        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                backdrop.classList.add('opacity-100');
                panel.classList.remove('opacity-0', 'scale-95', 'translate-y-4');
                panel.classList.add('opacity-100', 'scale-100', 'translate-y-0');
            });
        });
    }

    function closePaymentDetailModal() {
        const modal = document.getElementById('paymentDetailModal');
        const backdrop = document.getElementById('paymentDetailBackdrop');
        const panel = document.getElementById('paymentDetailPanel');
        backdrop.classList.remove('opacity-100');
        backdrop.classList.add('opacity-0');
        panel.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
        panel.classList.add('opacity-0', 'scale-95', 'translate-y-4');
        setTimeout(() => {
            modal.classList.add('hidden');
            document.body.style.overflow = '';
        }, 280);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape' && !document.getElementById('paymentDetailModal').classList.contains('hidden')) {
            closePaymentDetailModal();
        }
    });
</script>
@endsection