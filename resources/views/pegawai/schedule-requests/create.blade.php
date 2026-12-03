@extends('layouts.app')

@section('title', 'Buat Pengajuan Jadwal')

@section('content')
<div class="max-w-6xl mx-auto space-y-6">

    {{-- HEADER --}}
    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">
        <div class="flex items-center gap-3 mb-2">
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-700 flex items-center justify-center text-xl font-bold">
                J
            </div>

            <div>
                <h2 class="text-xl font-bold text-gray-800">
                    Pengajuan Jadwal Bulanan
                </h2>
                <p class="text-sm text-gray-500">
                    Ajukan jadwal kerja dalam satu pengajuan untuk satu bulan.
                </p>
            </div>
        </div>

        <div class="mt-4 rounded-xl bg-emerald-50 border border-emerald-100 p-4 text-sm text-emerald-800">
            <strong>Petunjuk:</strong>
            Pilih bulan, centang tanggal yang ingin diajukan, lalu pilih unit pelayanan.
            Jadwal resmi tidak berubah sebelum pengajuan disetujui admin.
        </div>
    </div>

    {{-- FORM --}}
    <form
        id="scheduleRequestForm"
        method="POST"
        action="{{ route('pegawai.schedule-requests.store') }}"
        enctype="multipart/form-data"
        class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6"
    >
        @csrf

        <input type="hidden" name="type" value="minta">

        {{-- PESAN ERROR --}}
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-300 bg-red-50 p-4 text-sm text-red-700">
                <h3 class="font-bold mb-2">
                    Pengajuan belum berhasil dikirim:
                </h3>

                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- PESAN SUKSES --}}
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-green-300 bg-green-50 p-4 text-sm text-green-700">
                {{ session('success') }}
            </div>
        @endif

        {{-- PILIH BULAN --}}
        <div class="mb-6">
            <label for="request_month" class="block text-sm font-semibold text-gray-700 mb-2">
                Bulan Pengajuan
            </label>

            <input
                type="month"
                id="request_month"
                name="request_month"
                value="{{ old('request_month', now()->addMonth()->format('Y-m')) }}"
                class="w-full md:w-72 rounded-xl border border-gray-300 px-3 py-3 text-sm focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"
                required
            >

            @error('request_month')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <p class="mt-2 text-xs text-gray-500">
                Pilih bulan yang akan diajukan.
            </p>
        </div>

        {{-- PILIH TANGGAL --}}
        <div class="mb-4">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4">
                <div>
                    <h3 class="font-bold text-gray-800">
                        Daftar Tanggal Pengajuan
                    </h3>
                    <p class="text-xs text-gray-500 mt-1">
                        Centang tanggal yang ingin diajukan dan tentukan unit pelayanannya.
                    </p>
                </div>

                <div class="flex gap-2">
                    <button
                        type="button"
                        id="selectAll"
                        class="rounded-lg bg-emerald-600 px-3 py-2 text-xs font-semibold text-white hover:bg-emerald-700"
                    >
                        Pilih Semua
                    </button>

                    <button
                        type="button"
                        id="deselectAll"
                        class="rounded-lg bg-gray-100 px-3 py-2 text-xs font-semibold text-gray-700 hover:bg-gray-200"
                    >
                        Hapus Pilihan
                    </button>
                </div>
            </div>

            <div class="overflow-x-auto border border-gray-200 rounded-xl">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 text-center w-16">
                                Pilih
                            </th>

                            <th class="px-4 py-3 text-left min-w-32">
                                Tanggal
                            </th>

                            <th class="px-4 py-3 text-left min-w-56">
                                Unit Pelayanan
                            </th>

                            <th class="px-4 py-3 text-left min-w-48">
                                Catatan
                            </th>
                        </tr>
                    </thead>

                    <tbody
                        id="scheduleRows"
                        class="divide-y divide-gray-100"
                    >
                    </tbody>
                </table>
            </div>

            @error('items')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @error('items.*')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="mt-3 flex flex-wrap gap-4 text-xs text-gray-500">
            <span>
                <span class="inline-block w-3 h-3 rounded bg-emerald-100 mr-1"></span>
                Tanggal dipilih
            </span>

            <span>
                <span class="inline-block w-3 h-3 rounded bg-gray-100 mr-1"></span>
                Tanggal tidak dipilih
            </span>

            <span>
                <span class="inline-block w-3 h-3 rounded bg-red-100 mr-1"></span>
                Tanggal tidak tersedia
            </span>
        </div>

        {{-- ALASAN --}}
        <div class="mt-6">
            <label for="reason" class="block text-sm font-semibold text-gray-700 mb-2">
                Alasan Pengajuan
            </label>

            <textarea
                name="reason"
                id="reason"
                rows="4"
                required
                maxlength="1000"
                class="w-full rounded-xl border px-3 py-3 text-sm {{ $errors->has('reason') ? 'border-red-400' : 'border-gray-300' }}"
                placeholder="Tuliskan alasan pengajuan jadwal bulanan..."
            >{{ old('reason') }}</textarea>

            @error('reason')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror

            <p class="mt-1 text-xs text-gray-500">
                Maksimal 1.000 karakter.
            </p>
        </div>

        {{-- LAMPIRAN --}}
        <div class="mt-6">
            <label for="attachment" class="block text-sm font-semibold text-gray-700 mb-2">
                Lampiran (Opsional)
            </label>

            <input
                type="file"
                name="attachment"
                id="attachment"
                accept=".jpg,.jpeg,.png,.pdf"
                class="w-full rounded-xl border border-gray-300 px-3 py-3 text-sm"
            >

            <p class="mt-1 text-xs text-gray-500">
                Lampirkan file pendukung jika diperlukan.
            </p>

            @error('attachment')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        {{-- TOMBOL --}}
        <div class="mt-8 flex flex-col-reverse sm:flex-row sm:justify-end gap-3">
            <a
                href="{{ route('pegawai.schedule-requests.index') }}"
                class="rounded-xl border border-gray-300 px-5 py-3 text-center text-sm font-semibold text-gray-700 hover:bg-gray-50"
            >
                Batal
            </a>

            <button
                type="submit"
                id="submitButton"
                class="rounded-xl bg-emerald-600 px-5 py-3 text-sm font-semibold text-white hover:bg-emerald-700"
            >
                Kirim Pengajuan
            </button>
        </div>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const departments = @json(
        $departments->map(fn($d) => [
            'id' => $d->id,
            'name' => $d->name
        ])->values()
    );

    const monthInput = document.getElementById('request_month');
    const scheduleRows = document.getElementById('scheduleRows');
    const form = document.getElementById('scheduleRequestForm');
    const submitButton = document.getElementById('submitButton');

    // Batas tanggal mengikuti validasi controller.
    const minDate = @json(today()->toDateString());
    const maxDate = @json(today()->addMonth()->toDateString());

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, function(char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function makeOptions(data, placeholder) {
        let html = `<option value="">${placeholder}</option>`;

        data.forEach(item => {
            html += `<option value="${item.id}">${escapeHtml(item.name)}</option>`;
        });

        return html;
    }

    function updateRow(row) {
        const checkbox = row.querySelector('.day-checkbox');
        const department = row.querySelector('.department-input');
        const notes = row.querySelector('.notes-input');

        if (checkbox.checked) {
            row.classList.add('bg-emerald-50');
            row.classList.remove('bg-gray-50');

            department.disabled = false;
            department.required = true;
            notes.disabled = false;
        } else {
            row.classList.remove('bg-emerald-50');
            row.classList.add('bg-gray-50');

            department.disabled = true;
            department.required = false;
            department.value = '';

            notes.disabled = true;
            notes.value = '';
        }
    }

    function renderRows() {
        const value = monthInput.value;

        scheduleRows.innerHTML = '';

        if (!value) {
            return;
        }

        const [year, month] = value.split('-').map(Number);
        const totalDays = new Date(year, month, 0).getDate();

        const dayNames = [
            'Minggu',
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu'
        ];

        for (let day = 1; day <= totalDays; day++) {

            const date =
                `${year}-${String(month).padStart(2, '0')}-${String(day).padStart(2, '0')}`;

            const dateObject = new Date(year, month - 1, day);
            const dayName = dayNames[dateObject.getDay()];

            const unavailable = date < minDate || date > maxDate;

            const row = document.createElement('tr');

            row.dataset.date = date;
            row.className = 'schedule-row bg-gray-50';

            row.innerHTML = `
                <td class="px-4 py-3 text-center">
                    <input
                        type="checkbox"
                        class="day-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"
                        ${unavailable ? 'disabled' : ''}
                    >
                </td>

                <td class="px-4 py-3">
                    <div class="font-medium ${unavailable ? 'text-gray-400' : 'text-gray-800'}">
                        ${day}
                    </div>

                    <div class="text-xs text-gray-500">
                        ${dayName}
                    </div>

                    ${unavailable ? `
                        <div class="text-xs text-red-500 mt-1">
                            Tidak tersedia
                        </div>
                    ` : ''}
                </td>

                <td class="px-4 py-3">
                    <select
                        class="department-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                        disabled
                    >
                        ${makeOptions(departments, '-- Pilih Unit --')}
                    </select>
                </td>

                <td class="px-4 py-3">
                    <input
                        type="text"
                        class="notes-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                        placeholder="Catatan (opsional)"
                        maxlength="1000"
                        disabled
                    >
                </td>
            `;

            scheduleRows.appendChild(row);
            updateRow(row);
        }
    }

    // Perubahan pilihan tanggal.
    scheduleRows.addEventListener('change', function(event) {
        if (event.target.classList.contains('day-checkbox')) {
            updateRow(event.target.closest('tr'));
        }
    });

    // Pilih semua tanggal yang masih tersedia.
    document.getElementById('selectAll').addEventListener('click', function() {
        document.querySelectorAll('.day-checkbox:not(:disabled)').forEach(checkbox => {
            checkbox.checked = true;
            updateRow(checkbox.closest('tr'));
        });
    });

    // Hapus semua pilihan.
    document.getElementById('deselectAll').addEventListener('click', function() {
        document.querySelectorAll('.day-checkbox').forEach(checkbox => {
            checkbox.checked = false;
            updateRow(checkbox.closest('tr'));
        });
    });

    monthInput.addEventListener('change', renderRows);

    // Siapkan data items[] sebelum dikirim ke controller.
    form.addEventListener('submit', function(event) {

        const selectedRows = document.querySelectorAll('.schedule-row');

        let selectedCount = 0;
        let missingDepartment = false;

        selectedRows.forEach(row => {
            const checkbox = row.querySelector('.day-checkbox');

            if (!checkbox.checked) {
                return;
            }

            selectedCount++;

            const date = row.dataset.date;
            const department = row.querySelector('.department-input');
            const notes = row.querySelector('.notes-input');

            if (!department.value) {
                missingDepartment = true;
                department.classList.add('border-red-500');
                return;
            }

            department.classList.remove('border-red-500');

            checkbox.name = `items[${date}][selected]`;
            checkbox.value = '1';

            department.name = `items[${date}][department_id]`;
            notes.name = `items[${date}][notes]`;
        });

        if (selectedCount === 0) {
            event.preventDefault();
            alert('Pilih minimal satu tanggal pengajuan.');
            return;
        }

        if (missingDepartment) {
            event.preventDefault();
            alert('Silakan pilih unit pelayanan untuk setiap tanggal yang dicentang.');
            return;
        }

        submitButton.disabled = true;
        submitButton.textContent = 'Mengirim Pengajuan...';
    });

    // Tampilkan daftar tanggal saat halaman dibuka.
    renderRows();

});
</script>
@endsection
