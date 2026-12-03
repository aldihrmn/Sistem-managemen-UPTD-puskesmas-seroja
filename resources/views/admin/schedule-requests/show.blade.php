@extends('layouts.app')

@section('title', 'Detail Pengajuan Jadwal')

@section('content')
@php
    $typeLabels = [
        'ubah' => 'Ubah Jadwal',
        'minta' => 'Pengajuan Jadwal',
        'tukar' => 'Tukar Jadwal',
        'batal' => 'Batalkan Jadwal',
    ];

    $fmt = fn ($s) => $s
        ? $s->work_date->translatedFormat('d M Y')
            .' · '.substr($s->start_time, 0, 5)
            .'–'.substr($s->end_time, 0, 5)
            .($s->location ? ' · '.$s->location : '')
        : '-';

    $isMonthly = $r->type === 'minta' && $r->items->isNotEmpty();
@endphp

<div class="max-w-5xl space-y-6">

    {{-- Informasi Pengajuan --}}
    <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-3">
            <div>
                <h2 class="text-lg font-semibold text-gray-800">
                    {{ $typeLabels[$r->type] ?? ucfirst($r->type) }}
                </h2>

                <p class="text-sm text-gray-500 mt-1">
                    {{ $r->employee->full_name ?? '-' }}

                    @if($r->employee?->department)
                        · {{ $r->employee->department->name }}
                    @endif

                    · {{ $r->created_at->translatedFormat('d M Y H:i') }}
                </p>
            </div>

            <x-badge :status="$r->status" />
        </div>

        <dl class="mt-5 grid gap-4 text-sm">

            @if($r->request_month)
                <div>
                    <dt class="text-gray-500">Bulan Pengajuan</dt>
                    <dd class="font-medium text-gray-800">
                        {{ \Carbon\Carbon::parse($r->request_month)->translatedFormat('F Y') }}
                    </dd>
                </div>
            @endif

            <div>
                <dt class="text-gray-500">Alasan Pengajuan</dt>
                <dd class="font-medium whitespace-pre-line text-gray-800">
                    {{ $r->reason ?: '-' }}
                </dd>
            </div>

            @if($r->schedule)
                <div>
                    <dt class="text-gray-500">Jadwal Awal</dt>
                    <dd class="font-medium text-gray-800">
                        {{ $fmt($r->schedule) }}
                    </dd>
                </div>
            @endif

            @if(in_array($r->type, ['ubah', 'minta']) && !$r->items->count())
                <div>
                    <dt class="text-gray-500">Jadwal yang Diminta</dt>
                    <dd class="font-medium text-gray-800">
                        {{ $r->requested_date?->translatedFormat('d M Y') ?? '-' }}

                        @if($r->requested_start && $r->requested_end)
                            · {{ substr($r->requested_start, 0, 5) }}–{{ substr($r->requested_end, 0, 5) }}
                        @endif
                    </dd>
                </div>
            @endif

            @if($r->type === 'tukar')
                <div>
                    <dt class="text-gray-500">
                        Ditukar dengan ({{ $r->targetEmployee?->full_name ?? '-' }})
                    </dt>
                    <dd class="font-medium text-gray-800">
                        {{ $fmt($r->targetSchedule) }}
                    </dd>
                </div>
            @endif

            @if($r->attachment)
                <div>
                    <dt class="text-gray-500">Lampiran</dt>
                    <dd>
                        <a class="text-emerald-700 hover:underline font-medium"
                           href="{{ route('attachments.show', ['schedule', $r->id]) }}">
                            Unduh lampiran
                        </a>
                    </dd>
                </div>
            @endif

        </dl>
    </section>

    {{-- Daftar Pengajuan Bulanan --}}
    @if($isMonthly)
        <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-4">
                <h3 class="text-lg font-semibold text-gray-800">
                    Pengaturan Jam Kerja Pegawai
                </h3>

                <span class="rounded-full bg-emerald-50 px-3 py-1 text-sm font-medium text-emerald-700">
                    {{ $r->items->count() }} tanggal
                </span>
            </div>

            <p class="text-sm text-gray-500 mb-4">
                Tentukan jam mulai dan jam selesai untuk setiap tanggal pengajuan.
                Jadwal akan dibuat otomatis setelah pengajuan disetujui.
            </p>

            <div class="overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-gray-500 text-xs uppercase">
                        <tr>
                            <th class="px-4 py-3 text-left">No</th>
                            <th class="px-4 py-3 text-left">Tanggal</th>
                            <th class="px-4 py-3 text-left">Unit Pelayanan</th>
                            <th class="px-4 py-3 text-left">Jam Mulai</th>
                            <th class="px-4 py-3 text-left">Jam Selesai</th>
                            <th class="px-4 py-3 text-left">Catatan</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-gray-100">
                        @foreach($r->items->sortBy('requested_date') as $item)
                            <tr class="hover:bg-gray-50">

                                <td class="px-4 py-3 text-gray-500">
                                    {{ $loop->iteration }}
                                </td>

                                <td class="px-4 py-3 font-medium text-gray-800 whitespace-nowrap">
                                    {{ \Carbon\Carbon::parse($item->requested_date)->translatedFormat('d M Y') }}
                                </td>

                                <td class="px-4 py-3 text-gray-700">
                                    {{ $item->department?->name ?? '-' }}
                                </td>

                                <td class="px-4 py-3">
                                    @if($r->status === 'menunggu')
                                        <input
                                            type="time"
                                            name="items[{{ $item->id }}][requested_start]"
                                            form="approve-schedule-form"
                                            required
                                            value="{{ old('items.'.$item->id.'.requested_start', $item->requested_start ? substr($item->requested_start, 0, 5) : '') }}"
                                            class="w-32 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500"
                                        >
                                    @else
                                        <span class="text-gray-700">
                                            {{ $item->requested_start ? substr($item->requested_start, 0, 5) : '-' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3">
                                    @if($r->status === 'menunggu')
                                        <input
                                            type="time"
                                            name="items[{{ $item->id }}][requested_end]"
                                            form="approve-schedule-form"
                                            required
                                            value="{{ old('items.'.$item->id.'.requested_end', $item->requested_end ? substr($item->requested_end, 0, 5) : '') }}"
                                            class="w-32 rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500"
                                        >
                                    @else
                                        <span class="text-gray-700">
                                            {{ $item->requested_end ? substr($item->requested_end, 0, 5) : '-' }}
                                        </span>
                                    @endif
                                </td>

                                <td class="px-4 py-3 text-gray-600">
                                    {{ $item->notes ?: '-' }}
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

        </section>
    @endif

    {{-- Informasi pemeriksaan --}}
    @if($r->status === 'menunggu')

        @if($isMonthly)
            <div class="rounded-2xl border border-blue-200 bg-blue-50 p-5 text-sm text-blue-800">
                <div class="font-semibold mb-1">
                    Pengaturan jam kerja
                </div>
                Silakan isi jam mulai dan jam selesai untuk seluruh tanggal.
                Sistem akan memeriksa benturan jadwal ketika admin menyetujui pengajuan.
            </div>
        @elseif($problems)
            <div class="rounded-2xl border border-red-200 bg-red-50 p-5 text-sm text-red-800">
                <div class="font-semibold mb-2">
                    Pemeriksaan pengajuan
                </div>

                <ul class="list-disc pl-5 space-y-1">
                    @foreach($problems as $p)
                        <li>{{ $p }}</li>
                    @endforeach
                </ul>
            </div>
        @else
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 p-5 text-sm text-emerald-800">
                Pengajuan siap diperiksa oleh admin.
            </div>
        @endif

        {{-- Form keputusan --}}
        <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 grid gap-6 sm:grid-cols-2">

            {{-- Setujui --}}
            <form
                id="approve-schedule-form"
                method="POST"
                action="{{ route('admin.schedule-requests.approve', $r) }}"
                class="space-y-3"
                onsubmit="return confirm('Setujui pengajuan ini?')"
            >
                @csrf
                @method('PATCH')

                <label class="block text-sm font-medium text-gray-700">
                    Catatan Admin (opsional)
                </label>

                <textarea
                    name="decision_note"
                    rows="3"
                    maxlength="500"
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500"
                    placeholder="Tambahkan catatan keputusan jika diperlukan"
                >{{ old('decision_note') }}</textarea>

                <button
                    type="submit"
                    @disabled(!$isMonthly && $problems)
                    class="w-full rounded-lg bg-emerald-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-emerald-700 disabled:opacity-40 disabled:cursor-not-allowed"
                >
                    Setujui Pengajuan
                </button>
            </form>

            {{-- Tolak --}}
            <form
                method="POST"
                action="{{ route('admin.schedule-requests.reject', $r) }}"
                class="space-y-3"
                onsubmit="return confirm('Yakin ingin menolak pengajuan ini?')"
            >
                @csrf
                @method('PATCH')

                <label class="block text-sm font-medium text-gray-700">
                    Alasan Penolakan
                </label>

                <textarea
                    name="decision_note"
                    rows="3"
                    maxlength="500"
                    required
                    class="w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-red-500 focus:ring-red-500"
                    placeholder="Tuliskan alasan penolakan"
                >{{ old('decision_note') }}</textarea>

                <button
                    type="submit"
                    class="w-full rounded-lg bg-red-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-red-700"
                >
                    Tolak Pengajuan
                </button>
            </form>

        </section>

    @else

        {{-- Informasi pengajuan yang sudah diproses --}}
        <section class="bg-white rounded-2xl border border-gray-100 shadow-sm p-6 text-sm space-y-3">

            <h3 class="font-semibold text-gray-800">
                Informasi Pemrosesan
            </h3>

            <div>
                Diproses oleh:
                <strong>{{ $r->processor?->name ?? '-' }}</strong>
            </div>

            <div>
                Tanggal pemrosesan:
                {{ $r->processed_at?->translatedFormat('d M Y H:i') ?? '-' }}
            </div>

            <div>
                Catatan:
                <span class="whitespace-pre-line">{{ $r->decision_note ?: '-' }}</span>
            </div>

            @if($r->before_snapshot || $r->after_snapshot)
                <details class="mt-2">
                    <summary class="cursor-pointer text-emerald-700 font-medium">
                        Jadwal sebelum &amp; sesudah
                    </summary>

                    <pre class="mt-2 rounded-lg bg-gray-50 p-3 text-xs overflow-x-auto">{{ json_encode(['sebelum' => $r->before_snapshot, 'sesudah' => $r->after_snapshot], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </details>
            @endif

        </section>

    @endif

    {{-- Kembali --}}
    <a
        href="{{ route('admin.schedule-requests.index') }}"
        class="inline-flex items-center text-sm text-gray-600 hover:text-emerald-700 hover:underline"
    >
        &larr; Kembali ke daftar pengajuan
    </a>

</div>
@endsection
