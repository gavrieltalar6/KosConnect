@extends('layouts.app')
@section('title', 'Kelola Data')
@section('header', 'Kelola Data')

@section('content')
@php
    $cards = [
        [
            'key' => 'cleaning',
            'title' => 'Log Pembersihan',
            'buttonLabel' => 'Hapus Log Pembersihan',
            'description' => 'Riwayat jadwal & permintaan pembersihan kamar oleh penghuni.',
            'activeLabel' => 'Diajukan, Disetujui, Dijadwalkan Ulang',
            'inactiveLabel' => 'Selesai & Ditolak',
            'iconBg' => 'bg-indigo-50 text-indigo-600 border-indigo-100',
            'iconPath' => 'M9 12l2 2 4-4m5-6v16H4V4h16z',
            'stats' => $stats['cleaning'],
        ],
        [
            'key' => 'damage',
            'title' => 'Log Kerusakan',
            'buttonLabel' => 'Hapus Log Kerusakan',
            'description' => 'Riwayat laporan kerusakan kamar & fasilitas umum dari penghuni.',
            'activeLabel' => 'Menunggu & Sedang Diproses',
            'inactiveLabel' => 'Selesai & Dibatalkan',
            'iconBg' => 'bg-amber-50 text-amber-600 border-amber-100',
            'iconPath' => 'M14.7 6.3a5 5 0 00-6.4 6.4L3 18l3 3 5.3-5.3a5 5 0 006.4-6.4L14 12l-2-2 2.7-3.7z',
            'stats' => $stats['damage'],
        ],
        [
            'key' => 'transfer',
            'title' => 'Log Pindah Kamar',
            'buttonLabel' => 'Hapus Log Pindah Kamar',
            'description' => 'Riwayat ajuan perpindahan kamar beserta keputusan & tanggal pindah.',
            'activeLabel' => 'Diajukan (Menunggu Keputusan)',
            'inactiveLabel' => 'Disetujui & Ditolak',
            'iconBg' => 'bg-emerald-50 text-emerald-600 border-emerald-100',
            'iconPath' => 'M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4',
            'stats' => $stats['transfer'],
        ],
    ];

    $grandTotal = $stats['cleaning']['total'] + $stats['damage']['total'] + $stats['transfer']['total'];
    $grandActive = $stats['cleaning']['active'] + $stats['damage']['active'] + $stats['transfer']['active'];
    $grandInactive = $stats['cleaning']['inactive'] + $stats['damage']['inactive'] + $stats['transfer']['inactive'];
@endphp

<div class="space-y-6">

    {{-- Header & Ringkasan --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 p-6">
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">
            <div class="flex items-start gap-4">
                <div class="w-12 h-12 rounded-2xl bg-indigo-50 border border-indigo-100 text-indigo-600 flex items-center justify-center shrink-0">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Pemeliharaan & Pembersihan Log Sistem</h3>
                    <p class="text-sm text-gray-500 mt-1 max-w-2xl">
                        Bersihkan riwayat log operasional yang sudah menumpuk untuk menjaga performa dan kerapian data kos. Anda dapat memilih untuk tetap menyisakan data yang masih aktif atau menghapus seluruhnya.
                    </p>
                </div>
            </div>

            {{-- Mini Summary --}}
            <div class="grid grid-cols-3 gap-3 shrink-0">
                <div class="px-4 py-2.5 rounded-xl bg-gray-50 border border-gray-200/80 text-center">
                    <div class="text-xs font-semibold text-gray-500">Total Log</div>
                    <div class="text-lg font-extrabold text-gray-900 mt-0.5">{{ number_format($grandTotal) }}</div>
                </div>
                <div class="px-4 py-2.5 rounded-xl bg-amber-50/70 border border-amber-200/80 text-center">
                    <div class="text-xs font-semibold text-amber-700">Aktif</div>
                    <div class="text-lg font-extrabold text-amber-700 mt-0.5">{{ number_format($grandActive) }}</div>
                </div>
                <div class="px-4 py-2.5 rounded-xl bg-indigo-50/70 border border-indigo-200/80 text-center">
                    <div class="text-xs font-semibold text-indigo-700">Selesai/Tertolak</div>
                    <div class="text-lg font-extrabold text-indigo-700 mt-0.5">{{ number_format($grandInactive) }}</div>
                </div>
            </div>
        </div>

        <div class="mt-5 bg-amber-50 border border-amber-200 rounded-xl px-4 py-3 flex items-start gap-3">
            <svg class="w-5 h-5 text-amber-600 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <p class="text-xs text-amber-800 leading-relaxed">
                <strong>Catatan Penting:</strong> Penghapusan data log bersifat permanen dan tidak dapat dibatalkan. Data kamar, penghuni, tagihan, dan pembayaran tidak akan terpengaruh oleh pembersihan log ini.
            </p>
        </div>
    </div>

    {{-- 3 Kartu Kategori Log --}}
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        @foreach($cards as $card)
            @php
                $total = $card['stats']['total'];
                $active = $card['stats']['active'];
                $inactive = $card['stats']['inactive'];
            @endphp
            <div class="bg-white rounded-2xl shadow-sm border border-gray-200/80 flex flex-col justify-between overflow-hidden hover:shadow-md transition-shadow">
                <div class="p-6 space-y-5">
                    {{-- Card Header --}}
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-3.5">
                            <div class="w-11 h-11 rounded-xl border flex items-center justify-center shrink-0 {{ $card['iconBg'] }}">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $card['iconPath'] }}"/>
                                </svg>
                            </div>
                            <div>
                                <h4 class="text-base font-bold text-gray-900">{{ $card['title'] }}</h4>
                                <span class="inline-flex items-center text-[11px] font-semibold text-gray-500">
                                    {{ number_format($total) }} total catatan
                                </span>
                            </div>
                        </div>
                    </div>

                    <p class="text-xs text-gray-600 leading-relaxed">
                        {{ $card['description'] }}
                    </p>

                    {{-- Rincian Status --}}
                    <div class="space-y-2.5 pt-1">
                        <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-amber-50/60 border border-amber-200/60">
                            <div>
                                <div class="text-xs font-bold text-gray-800">Masih Aktif</div>
                                <div class="text-[11px] text-gray-500">{{ $card['activeLabel'] }}</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold bg-white text-amber-700 border border-amber-200 shadow-2xs">
                                {{ number_format($active) }}
                            </span>
                        </div>

                        <div class="flex items-center justify-between px-3.5 py-2.5 rounded-xl bg-gray-50 border border-gray-200/80">
                            <div>
                                <div class="text-xs font-bold text-gray-800">Selesai / Tertolak</div>
                                <div class="text-[11px] text-gray-500">{{ $card['inactiveLabel'] }}</div>
                            </div>
                            <span class="px-2.5 py-1 rounded-lg text-xs font-extrabold bg-white text-gray-700 border border-gray-200 shadow-2xs">
                                {{ number_format($inactive) }}
                            </span>
                        </div>
                    </div>
                </div>

                {{-- Footer Action --}}
                <div class="px-6 py-4 bg-gray-50/80 border-t border-gray-100">
                    @if($total > 0)
                        <button type="button"
                                onclick="openDeleteLogModal('{{ $card['key'] }}', '{{ $card['title'] }}', {{ $total }}, {{ $active }}, {{ $inactive }})"
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white text-xs font-bold rounded-xl shadow-sm transition cursor-pointer">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                            <span>{{ $card['buttonLabel'] }}</span>
                        </button>
                    @else
                        <button type="button" disabled
                                class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 bg-gray-200 text-gray-500 text-xs font-bold rounded-xl cursor-not-allowed">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            <span>Data Log Kosong</span>
                        </button>
                    @endif
                </div>
            </div>
        @endforeach
    </div>

</div>

{{-- Modal Pilihan Penghapusan Log --}}
<div id="deleteLogModal" class="fixed inset-0 z-50 hidden overflow-y-auto" role="dialog" aria-modal="true">
    <div class="flex items-center justify-center min-h-screen px-4 py-6">
        <div id="deleteLogBackdrop"
             class="fixed inset-0 bg-gray-900/60 backdrop-blur-xs opacity-0 transition-opacity duration-300"
             onclick="closeDeleteLogModal()"></div>

        <div id="deleteLogPanel"
             class="relative bg-white rounded-2xl shadow-2xl max-w-lg w-full overflow-hidden text-left transform opacity-0 scale-95 translate-y-4 transition-all duration-300">

            {{-- Modal Header --}}
            <div class="bg-indigo-700 px-6 py-4 flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-xl bg-red-400/30 flex items-center justify-center text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                    </div>
                    <div>
                        <h3 id="modalCategoryTitle" class="text-base font-bold text-white">Hapus Log</h3>
                        <p class="text-[11px] text-indigo-200">Pilih cakupan data yang ingin dibersihkan</p>
                    </div>
                </div>
                <button type="button" onclick="closeDeleteLogModal()"
                        class="text-indigo-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form action="{{ route('pemilik.data_management.destroy_logs') }}" method="POST">
                @csrf
                @method('DELETE')
                <input type="hidden" name="category" id="modalCategoryInput" value="">

                <div class="p-6 space-y-4">
                    {{-- Ringkasan Jumlah Data --}}
                    <div class="grid grid-cols-3 gap-2.5 text-center">
                        <div class="bg-gray-50 border border-gray-200 rounded-xl p-2.5">
                            <div class="text-[11px] font-semibold text-gray-500">Total</div>
                            <div id="modalStatTotal" class="text-base font-extrabold text-gray-900">0</div>
                        </div>
                        <div class="bg-amber-50 border border-amber-200 rounded-xl p-2.5">
                            <div class="text-[11px] font-semibold text-amber-700">Aktif</div>
                            <div id="modalStatActive" class="text-base font-extrabold text-amber-700">0</div>
                        </div>
                        <div class="bg-indigo-50 border border-indigo-200 rounded-xl p-2.5">
                            <div class="text-[11px] font-semibold text-indigo-700">Selesai/Tertolak</div>
                            <div id="modalStatInactive" class="text-base font-extrabold text-indigo-700">0</div>
                        </div>
                    </div>

                    <div class="space-y-3 pt-1">
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">
                            Pilih Metode Pembersihan
                        </label>

                        {{-- Opsi 1: Sisakan yang aktif --}}
                        <label id="optionKeepActiveLabel"
                               class="flex items-start gap-3.5 p-4 rounded-xl border-2 border-gray-200 hover:border-indigo-300 cursor-pointer transition has-[:checked]:border-indigo-600 has-[:checked]:bg-indigo-50/50">
                            <input type="radio" name="mode" id="modeKeepActive" value="keep_active"
                                   class="mt-1 h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300">
                            <div class="flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm font-bold text-gray-900">Sisakan yang aktif</span>
                                    <span id="badgeKeepActiveCount"
                                          class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-indigo-100 text-indigo-700">
                                        0 dihapus
                                    </span>
                                </div>
                                <p id="descKeepActive" class="text-xs text-gray-500 mt-1 leading-relaxed">
                                    Data yang sudah selesai, disetujui, dibatalkan, atau ditolak akan dihapus. Data yang masih aktif tetap dipertahankan.
                                </p>
                            </div>
                        </label>

                        {{-- Opsi 2: Hapus semuanya --}}
                        <label id="optionAllLabel"
                               class="flex items-start gap-3.5 p-4 rounded-xl border-2 border-gray-200 hover:border-red-300 cursor-pointer transition has-[:checked]:border-red-600 has-[:checked]:bg-red-50/50">
                            <input type="radio" name="mode" id="modeAll" value="all"
                                   class="mt-1 h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300">
                            <div class="flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-sm font-bold text-gray-900">Hapus semuanya</span>
                                    <span id="badgeAllCount"
                                          class="px-2 py-0.5 rounded-md text-[11px] font-bold bg-red-100 text-red-700">
                                        0 dihapus
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 mt-1 leading-relaxed">
                                    Seluruh catatan pada kategori ini akan dihapus permanen, termasuk yang masih berstatus aktif.
                                </p>
                            </div>
                        </label>
                    </div>
                </div>

                <div class="bg-gray-50 px-6 py-4 border-t border-gray-100 flex items-center justify-end gap-3">
                    <button type="button" onclick="closeDeleteLogModal()"
                            class="px-4 py-2 text-xs font-bold text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-100 transition cursor-pointer">
                        Batal
                    </button>
                    <button type="submit" id="confirmDeleteLogBtn"
                            class="px-4 py-2 text-xs font-bold text-white bg-red-600 hover:bg-red-700 rounded-lg shadow-sm transition cursor-pointer">
                        Hapus Log Terpilih
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function openDeleteLogModal(category, title, total, active, inactive) {
        const modal = document.getElementById('deleteLogModal');
        const backdrop = document.getElementById('deleteLogBackdrop');
        const panel = document.getElementById('deleteLogPanel');

        document.getElementById('modalCategoryTitle').textContent = 'Hapus ' + title;
        document.getElementById('modalCategoryInput').value = category;
        document.getElementById('modalStatTotal').textContent = total.toLocaleString('id-ID');
        document.getElementById('modalStatActive').textContent = active.toLocaleString('id-ID');
        document.getElementById('modalStatInactive').textContent = inactive.toLocaleString('id-ID');

        document.getElementById('badgeKeepActiveCount').textContent = inactive.toLocaleString('id-ID') + ' dihapus';
        document.getElementById('badgeAllCount').textContent = total.toLocaleString('id-ID') + ' dihapus';

        const modeKeepActive = document.getElementById('modeKeepActive');
        const modeAll = document.getElementById('modeAll');
        const keepActiveLabel = document.getElementById('optionKeepActiveLabel');
        const descKeepActive = document.getElementById('descKeepActive');

        if (inactive === 0) {
            modeKeepActive.disabled = true;
            modeKeepActive.checked = false;
            keepActiveLabel.classList.add('opacity-50', 'cursor-not-allowed', 'bg-gray-50');
            keepActiveLabel.classList.remove('cursor-pointer', 'hover:border-indigo-300');
            descKeepActive.textContent = 'Tidak ada log selesai/tertolak yang bisa dihapus pada kategori ini.';
            modeAll.checked = true;
        } else {
            modeKeepActive.disabled = false;
            modeKeepActive.checked = true;
            keepActiveLabel.classList.remove('opacity-50', 'cursor-not-allowed', 'bg-gray-50');
            keepActiveLabel.classList.add('cursor-pointer', 'hover:border-indigo-300');
            descKeepActive.textContent = 'Menghapus ' + inactive.toLocaleString('id-ID') + ' data yang selesai/tertolak, sedangkan ' + active.toLocaleString('id-ID') + ' data aktif tetap dipertahankan.';
        }

        modal.classList.remove('hidden');
        requestAnimationFrame(() => {
            requestAnimationFrame(() => {
                backdrop.classList.remove('opacity-0');
                panel.classList.remove('opacity-0', 'scale-95', 'translate-y-4');
                panel.classList.add('opacity-100', 'scale-100', 'translate-y-0');
            });
        });
    }

    function closeDeleteLogModal() {
        const modal = document.getElementById('deleteLogModal');
        const backdrop = document.getElementById('deleteLogBackdrop');
        const panel = document.getElementById('deleteLogPanel');

        backdrop.classList.add('opacity-0');
        panel.classList.remove('opacity-100', 'scale-100', 'translate-y-0');
        panel.classList.add('opacity-0', 'scale-95', 'translate-y-4');

        setTimeout(() => modal.classList.add('hidden'), 300);
    }

    document.addEventListener('keydown', function (e) {
        if (e.key === 'Escape') {
            const modal = document.getElementById('deleteLogModal');
            if (modal && !modal.classList.contains('hidden')) {
                closeDeleteLogModal();
            }
        }
    });
</script>
@endpush
