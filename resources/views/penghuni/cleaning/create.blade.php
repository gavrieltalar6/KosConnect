@extends('layouts.app')

@section('title', 'Ajukan Jadwal Kebersihan')
@section('header', 'Ajukan Jadwal Kebersihan')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Kartu Informasi Aturan Antrean -->
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-200/80 border-l-4 border-l-indigo-500">
        <h3 class="text-md font-semibold text-gray-800 mb-2 text-center">Informasi Pengajuan Kebersihan</h3>
        <p class="text-sm text-gray-600 text-center">
            Setiap jadwal membutuhkan jeda antrean minimal <strong>20 menit</strong> dari jadwal penghuni lain agar petugas dapat membersihkan kamar dengan optimal.
        </p>
    </div>

    <!-- Form Ajukan Jadwal -->
    <div class="bg-white p-4 sm:p-6 rounded-xl shadow-sm border border-gray-200/80">
        <div class="mb-5 text-center">
            <h4 class="text-lg font-semibold text-gray-800">Ajukan Jadwal Pembersihan Baru</h4>
            <p class="text-sm text-gray-600 mt-1">
                Pilih tanggal, waktu yang masih tersedia, dan konfirmasi keberadaan Anda di kamar.
            </p>
        </div>

        @if($errors->any())
            <div class="mb-4 rounded-xl bg-red-50 border border-red-200 p-4 text-red-700 text-sm">
                <strong class="font-semibold">Pengajuan Gagal!</strong>
                <ul class="mt-1.5 list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('penghuni.cleaning.store') }}" method="POST">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-4">
                <div>
                    <label for="requested_date" class="block text-sm font-medium text-gray-700">
                        Tanggal <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="requested_date"
                        name="requested_date"
                        min="{{ date('Y-m-d') }}"
                        value="{{ old('requested_date', date('Y-m-d')) }}"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                </div>

                <div>
                    <label for="requested_time" class="block text-sm font-medium text-gray-700">
                        Waktu (WIB) <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="time"
                        id="requested_time"
                        name="requested_time"
                        value="{{ old('requested_time') }}"
                        required
                        class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                    >
                    <span class="text-xs text-gray-500 mt-1 block">Jeda minimal 20 menit antar jadwal.</span>
                </div>
            </div>

            <!-- Info Slot Terisi Pada Tanggal Terpilih -->
            <div id="booked-slots-box" class="hidden mb-4 rounded-xl bg-amber-50 border border-amber-200 p-3.5 text-xs text-amber-900">
                <div class="font-semibold flex items-center gap-1.5">
                    <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <span>Jam yang sudah terisi pada tanggal ini:</span>
                </div>
                <div id="booked-slots-list" class="flex flex-wrap gap-1.5 mt-2"></div>
                <p class="mt-2 text-[11px] text-amber-700">
                    Pilih waktu minimal 20 menit sebelum atau sesudah jam di atas.
                </p>
            </div>

            <div class="mb-4">
                <label for="presence_status" class="block text-sm font-medium text-gray-700">
                    Status Keberadaan <span class="text-red-500">*</span>
                </label>
                <select
                    id="presence_status"
                    name="presence_status"
                    required
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm bg-white focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >
                    <option value="occupied" {{ old('presence_status') === 'occupied' ? 'selected' : '' }}>
                        Di Tempat (Penghuni ada di kamar)
                    </option>
                    <option value="vacant" {{ old('presence_status') === 'vacant' ? 'selected' : '' }}>
                        Tidak di Tempat (Kamar kosong)
                    </option>
                </select>
            </div>

            <div class="mb-6">
                <label for="note" class="block text-sm font-medium text-gray-700">
                    Catatan (Opsional)
                </label>
                <textarea
                    id="note"
                    name="note"
                    rows="3"
                    placeholder="Contoh: Tolong bersihkan kamar mandi dan sapu lantai..."
                    class="mt-1 block w-full border border-gray-300 rounded-md p-2.5 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500"
                >{{ old('note') }}</textarea>
            </div>

            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-4 border-t border-gray-200">
                <a href="{{ route('penghuni.cleaning.index') }}" class="w-full sm:w-auto text-center px-4 py-2 bg-gray-200 text-gray-700 rounded-md hover:bg-gray-300 text-sm font-medium transition">
                    Batal
                </a>
                <button type="submit" class="w-full sm:w-auto px-5 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 text-sm font-medium shadow-sm transition cursor-pointer">
                    Ajukan Jadwal
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    const bookedSlotsByDate = @json($bookedSlotsByDate);
    const dateInput = document.getElementById('requested_date');
    const slotsBox = document.getElementById('booked-slots-box');
    const slotsList = document.getElementById('booked-slots-list');

    function renderBookedSlots() {
        const selectedDate = dateInput.value;
        const slots = bookedSlotsByDate[selectedDate] || [];
        slotsList.innerHTML = '';

        if (slots.length === 0) {
            slotsBox.classList.add('hidden');
            return;
        }

        slots.forEach(time => {
            const badge = document.createElement('span');
            badge.className = 'inline-flex items-center px-2.5 py-1 rounded-md bg-white border border-amber-300 text-amber-800 font-semibold';
            badge.textContent = time + ' WIB';
            slotsList.appendChild(badge);
        });

        slotsBox.classList.remove('hidden');
    }

    dateInput.addEventListener('change', renderBookedSlots);
    renderBookedSlots();
</script>
@endsection
