@extends('layouts.app')
@section('title', 'Dashboard Pegawai')

@section('content')

@if(! $employee)

    <div class="bg-white rounded-2xl border border-gray-100 shadow-sm p-8 max-w-xl">

        <div class="w-14 h-14 rounded-2xl bg-amber-50 text-amber-500 flex items-center justify-center mb-4">
            <x-icon name="user" />
        </div>

        <h2 class="text-lg font-semibold text-gray-800">
            Halo, {{ auth()->user()->name }}
        </h2>

        <p class="mt-2 text-sm text-gray-600 leading-relaxed">
            Akun Anda belum dihubungkan dengan data pegawai.
            Silakan hubungi admin untuk menghubungkan akun Anda.
        </p>

    </div>

@else

<div class="space-y-6">

    {{-- HEADER --}}
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

        <div>

            <h1 class="text-2xl font-bold text-gray-800">
                Halo, {{ $employee->full_name }}
            </h1>

            <p class="text-sm text-gray-500 mt-2">
                Selamat datang di Sistem Manajemen Puskesmas Seroja.
            </p>

            <div class="flex flex-wrap items-center gap-2 mt-3">

                <span class="inline-flex items-center rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-medium text-emerald-700">
                    {{ $employee->department?->name ?? 'Unit belum diatur' }}
                </span>

                @if($employee->position)

                    <span class="inline-flex items-center rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-medium text-gray-600">
                        {{ $employee->position->name }}
                    </span>

                @endif

            </div>

        </div>

        <div class="bg-white border border-gray-100 shadow-sm rounded-xl px-4 py-3">

            <div class="text-xs text-gray-400">
                Hari ini
            </div>

            <div class="text-sm font-semibold text-emerald-700 mt-1">
                {{ now()->translatedFormat('l, d F Y') }}
            </div>

        </div>

    </div>

    {{-- TOMBOL AKSI --}}
    <div class="flex flex-col sm:flex-row flex-wrap gap-3">

        <a href="{{ route('pegawai.schedule-requests.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl bg-emerald-600 px-5 py-3 text-sm font-medium text-white shadow-sm hover:bg-emerald-700 transition">

            <x-icon name="calendar" />

            Ajukan Perubahan Jadwal

        </a>

        <a href="{{ route('pegawai.requests.create', 'leave') }}"
           class="inline-flex items-center justify-center gap-2 rounded-xl border border-gray-200 bg-white px-5 py-3 text-sm font-medium text-gray-700 hover:bg-gray-50 transition">

            <x-icon name="clipboard" />

            Ajukan Izin / Cuti

        </a>

    </div>

    {{-- STATISTIK --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-5">

            <div class="flex items-center justify-between">

                <div class="text-sm text-gray-500">
                    Pengajuan Menunggu
                </div>

                <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                    <x-icon name="clipboard" />
                </div>

            </div>

            <div class="mt-4 text-3xl font-bold text-gray-800">
                {{ $pendingCount }}
            </div>

            <div class="text-xs text-gray-400 mt-2">
                Pengajuan yang sedang diproses.
            </div>

        </div>

        <div class="bg-white border border-gray-100 shadow-sm rounded-2xl p-5">

            <div class="flex items-center justify-between">

                <div class="text-sm text-gray-500">
                    Pengajuan Jadwal Terakhir
                </div>

                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <x-icon name="calendar" />
                </div>

            </div>

            <div class="mt-4">

                @if($lastRequest)

                    <x-badge :status="$lastRequest->status" />

                @else

                    <span class="text-sm text-gray-400">
                        Belum ada pengajuan.
                    </span>

                @endif

            </div>

            <div class="text-xs text-gray-400 mt-2">
                Status pengajuan jadwal terbaru.
            </div>

        </div>

        <div class="bg-gradient-to-br from-emerald-600 to-teal-600 shadow-sm rounded-2xl p-5 text-white">

            <div class="flex items-center justify-between">

                <div class="text-sm text-emerald-50">
                    Informasi Pegawai
                </div>

                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center">
                    <x-icon name="user" />
                </div>

            </div>

            <div class="mt-4 text-lg font-semibold">
                {{ $employee->full_name }}
            </div>

            <div class="text-xs text-emerald-50 mt-2">
                {{ $employee->department?->name ?? 'Unit belum diatur' }}
            </div>

        </div>

    </div>

    {{-- JADWAL --}}
    <div class="grid gap-6 lg:grid-cols-2">

        {{-- JADWAL HARI INI --}}
        <section class="bg-white border border-gray-100 shadow-sm rounded-2xl overflow-hidden">

            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">

                <div>

                    <h2 class="font-semibold text-gray-800">
                        Jadwal Hari Ini
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Informasi jadwal kerja Anda.
                    </p>

                </div>

                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                    <x-icon name="calendar" />
                </div>

            </div>

            @forelse($todaySchedules as $s)

                <div class="px-5 py-4 border-b border-gray-50 last:border-0 hover:bg-gray-50 transition">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                        <div>

                            <div class="font-medium text-gray-800 text-sm">
                                {{ $s->location ?? $s->shift?->name ?? 'Jadwal kerja' }}
                            </div>

                            <div class="text-xs text-gray-400 mt-1">
                                Jadwal kerja hari ini
                            </div>

                        </div>

                        <div class="inline-flex items-center gap-2 rounded-xl bg-emerald-50 text-emerald-700 px-3 py-2 text-sm font-semibold">

                            <x-icon name="clock" />

                            {{ substr($s->start_time, 0, 5) }}
                            –
                            {{ substr($s->end_time, 0, 5) }}

                        </div>

                    </div>

                </div>

            @empty

                <div class="p-8 text-center">

                    <div class="w-12 h-12 rounded-xl bg-gray-50 text-gray-400 flex items-center justify-center mx-auto mb-3">
                        <x-icon name="calendar" />
                    </div>

                    <p class="text-sm text-gray-500">
                        Tidak ada jadwal hari ini.
                    </p>

                </div>

            @endforelse

        </section>

        {{-- JADWAL 7 HARI --}}
        <section class="bg-white border border-gray-100 shadow-sm rounded-2xl overflow-hidden">

            <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">

                <div>

                    <h2 class="font-semibold text-gray-800">
                        7 Hari Berikutnya
                    </h2>

                    <p class="text-xs text-gray-500 mt-1">
                        Jadwal kerja mendatang.
                    </p>

                </div>

                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center">
                    <x-icon name="calendar" />
                </div>

            </div>

            @forelse($upcoming as $s)

                <div class="px-5 py-4 border-b border-gray-50 last:border-0 hover:bg-gray-50 transition">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">

                        <div>

                            <div class="font-medium text-gray-800 text-sm">
                                {{ $s->work_date->translatedFormat('D, d M Y') }}
                            </div>

                            <div class="text-xs text-gray-500 mt-1">
                                {{ $s->location ?? $s->shift?->name ?? 'Jadwal kerja' }}
                            </div>

                        </div>

                        <div class="text-sm font-semibold text-blue-700 bg-blue-50 px-3 py-2 rounded-xl">

                            {{ substr($s->start_time, 0, 5) }}
                            –
                            {{ substr($s->end_time, 0, 5) }}

                        </div>

                    </div>

                </div>

            @empty

                <div class="p-8 text-center">

                    <div class="w-12 h-12 rounded-xl bg-gray-50 text-gray-400 flex items-center justify-center mx-auto mb-3">
                        <x-icon name="calendar" />
                    </div>

                    <p class="text-sm text-gray-500">
                        Belum ada jadwal dalam 7 hari ke depan.
                    </p>

                </div>

            @endforelse

        </section>

    </div>

    {{-- PENGUMUMAN --}}
    <section class="bg-white border border-gray-100 shadow-sm rounded-2xl overflow-hidden">

        <div class="px-5 py-4 border-b border-gray-100 flex items-center justify-between">

            <div>

                <h2 class="font-semibold text-gray-800">
                    Pengumuman
                </h2>

                <p class="text-xs text-gray-500 mt-1">
                    Informasi terbaru dari Puskesmas Seroja.
                </p>

            </div>

            <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                <x-icon name="megaphone" />
            </div>

        </div>

        @forelse($announcements as $n)

            <div class="px-5 py-4 border-b border-gray-50 last:border-0 hover:bg-gray-50 transition">

                <div class="flex gap-3">

                    <div class="w-10 h-10 shrink-0 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <x-icon name="megaphone" />
                    </div>

                    <div class="min-w-0">

                        <div class="font-medium text-sm text-gray-800">
                            {{ $n->title }}
                        </div>

                        <div class="text-sm text-gray-500 mt-2 leading-relaxed">
                            {{ \Illuminate\Support\Str::limit($n->body, 100) }}
                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="p-8 text-center text-sm text-gray-400">
                Belum ada pengumuman.
            </div>

        @endforelse

    </section>

</div>

@endif

@endsection
