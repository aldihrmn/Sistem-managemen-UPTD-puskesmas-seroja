@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')

<div class="space-y-7">

    {{-- HEADER DASHBOARD --}}
    <section class="relative overflow-hidden rounded-3xl
        bg-gradient-to-r from-emerald-800 via-emerald-700 to-teal-700
        p-6 sm:p-8 shadow-lg shadow-emerald-900/10">

        {{-- DEKORASI --}}
        <div class="absolute -right-10 -top-16 w-64 h-64
            rounded-full border-[35px] border-white/5"></div>

        <div class="absolute right-32 -bottom-24 w-48 h-48
            rounded-full bg-white/5"></div>

        <div class="relative z-10 flex flex-col md:flex-row
            md:items-center md:justify-between gap-5">

            <div>

                <div class="inline-flex items-center gap-2
                    px-3 py-1.5 rounded-full bg-white/10
                    border border-white/10 text-emerald-50
                    text-xs font-medium mb-4">

                    <span class="w-2 h-2 rounded-full bg-green-300"></span>

                    Sistem Manajemen Pegawai

                </div>

                <h2 class="text-2xl sm:text-3xl font-bold text-white">
                    Selamat Datang, Administrator!
                </h2>

                <p class="text-sm text-emerald-100 mt-2 max-w-xl leading-relaxed">
                    Pantau aktivitas pegawai, jadwal kerja, pengajuan,
                    dan informasi Puskesmas Seroja melalui dashboard ini.
                </p>

            </div>

            <div class="shrink-0 bg-white/10 backdrop-blur-md
                border border-white/20 rounded-2xl px-5 py-4">

                <div class="text-xs text-emerald-100 mb-1">
                    Hari ini
                </div>

                <div class="text-base font-bold text-white">
                    {{ now()->translatedFormat('l') }}
                </div>

                <div class="text-sm text-emerald-100 mt-1">
                    {{ now()->translatedFormat('d F Y') }}
                </div>

            </div>

        </div>

    </section>


    {{-- JUDUL STATISTIK --}}
    <section>

        <div class="flex items-center justify-between mb-4">

            <div>

                <h2 class="text-lg font-bold text-slate-800">
                    Ringkasan Statistik
                </h2>

                <p class="text-sm text-slate-500 mt-1">
                    Informasi terkini data pegawai dan jadwal kerja.
                </p>

            </div>

            <span class="hidden sm:inline-flex items-center gap-2
                text-xs font-medium text-emerald-700
                bg-emerald-50 px-3 py-2 rounded-xl">

                <span class="w-2 h-2 rounded-full bg-emerald-500"></span>
                Data Sistem

            </span>

        </div>


        {{-- KARTU STATISTIK --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">

            <x-stat-card
                label="Total Pegawai"
                :value="$totalEmployees"
                icon="users"
                tone="emerald"
                :href="route('admin.employees.index')"
            />

            <x-stat-card
                label="Pegawai Aktif"
                :value="$activeEmployees"
                icon="user-check"
                tone="blue"
                :href="route('admin.employees.index', ['status' => 'aktif'])"
            />

            <x-stat-card
                label="Terjadwal Hari Ini"
                :value="$scheduledToday"
                icon="calendar"
                tone="teal"
                :href="route('admin.schedules.index')"
            />

            <x-stat-card
                label="Pengajuan Menunggu"
                :value="$pendingRequests"
                icon="clipboard"
                tone="amber"
                :href="route('admin.schedule-requests.index', ['status' => 'menunggu'])"
            />

        </div>

    </section>


    {{-- JADWAL KERJA HARI INI --}}
    <section class="bg-white border border-slate-100
        rounded-3xl shadow-sm overflow-hidden">

        <div class="p-5 sm:p-6 flex flex-col sm:flex-row
            sm:items-center sm:justify-between gap-4
            border-b border-slate-100">

            <div class="flex items-center gap-3">

                <div class="w-12 h-12 rounded-2xl
                    bg-emerald-100 text-emerald-700
                    flex items-center justify-center">

                    <x-icon name="calendar" class="w-6 h-6"/>

                </div>

                <div>

                    <h2 class="font-bold text-slate-800 text-base">
                        Jadwal Kerja Hari Ini
                    </h2>

                    <p class="text-xs text-slate-500 mt-1">
                        Daftar pegawai yang memiliki jadwal kerja hari ini.
                    </p>

                </div>

            </div>

            <a href="{{ route('admin.schedules.index') }}"
                class="inline-flex items-center gap-2
                text-sm font-semibold text-emerald-700
                hover:text-emerald-900 bg-emerald-50
                hover:bg-emerald-100 px-4 py-2.5
                rounded-xl transition">

                Lihat Semua Jadwal

                <span>→</span>

            </a>

        </div>


        @forelse($todaySchedules as $s)

            <div class="px-5 sm:px-6 py-4
                flex flex-col sm:flex-row
                sm:items-center sm:justify-between gap-4
                border-b border-slate-50 last:border-0
                hover:bg-emerald-50/40 transition">

                <div class="flex items-center gap-3">

                    <div class="w-12 h-12 shrink-0 rounded-2xl
                        bg-gradient-to-br from-emerald-100 to-teal-100
                        text-emerald-800 flex items-center
                        justify-center font-bold text-lg">

                        {{ strtoupper(substr($s->employee->full_name ?? 'P', 0, 1)) }}

                    </div>

                    <div class="min-w-0">

                        <div class="font-semibold text-slate-800">
                            {{ $s->employee->full_name ?? 'Pegawai' }}
                        </div>

                        <div class="text-xs text-slate-500 mt-1">
                            {{ $s->employee->department?->name ?? 'Belum ada unit kerja' }}
                        </div>

                    </div>

                </div>


                <div class="flex flex-wrap items-center gap-2 sm:justify-end">

                    <span class="inline-flex items-center gap-2
                        text-xs px-3 py-2 rounded-xl
                        bg-slate-100 text-slate-600">

                        <x-icon name="map-pin" class="w-4 h-4"/>

                        {{ $s->location ?? $s->shift?->name ?? 'Jadwal kerja' }}

                    </span>

                    <span class="inline-flex items-center gap-2
                        text-sm font-bold px-3 py-2 rounded-xl
                        bg-emerald-50 text-emerald-700">

                        <x-icon name="clock" class="w-4 h-4"/>

                        {{ substr($s->start_time, 0, 5) }}
                        –
                        {{ substr($s->end_time, 0, 5) }}

                    </span>

                </div>

            </div>

        @empty

            <div class="p-10 text-center">

                <div class="w-16 h-16 mx-auto rounded-2xl
                    bg-emerald-50 text-emerald-600
                    flex items-center justify-center mb-4">

                    <x-icon name="calendar" class="w-8 h-8"/>

                </div>

                <p class="text-sm font-semibold text-slate-700">
                    Belum ada jadwal kerja hari ini.
                </p>

                <p class="text-xs text-slate-400 mt-2">
                    Jadwal pegawai akan ditampilkan di bagian ini.
                </p>

            </div>

        @endforelse

    </section>


    {{-- GRAFIK DAN UNIT KERJA --}}
    <div class="grid gap-6 lg:grid-cols-2">


        {{-- STATISTIK JADWAL --}}
        <section class="bg-white border border-slate-100
            rounded-3xl shadow-sm overflow-hidden">

            <div class="p-5 sm:p-6 border-b border-slate-100">

                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-xl
                        bg-blue-100 text-blue-700
                        flex items-center justify-center">

                        <x-icon name="chart" class="w-5 h-5"/>

                    </div>

                    <div>

                        <h2 class="font-bold text-slate-800">
                            Statistik Jadwal
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Jumlah jadwal pegawai selama 6 bulan terakhir.
                        </p>

                    </div>

                </div>

            </div>


            @php
                $max = max(1, $chart->max('count'));
            @endphp

            <div class="p-5 sm:p-6">

                @if($chart->sum('count') == 0)

                    <div class="py-12 text-center">

                        <div class="w-14 h-14 mx-auto rounded-2xl
                            bg-blue-50 text-blue-500
                            flex items-center justify-center mb-3">

                            <x-icon name="chart" class="w-7 h-7"/>

                        </div>

                        <p class="text-sm text-slate-500">
                            Belum ada data jadwal.
                        </p>

                    </div>

                @else

                    <div class="flex items-end gap-3 h-52">

                        @foreach($chart as $c)

                            <div class="flex-1 flex flex-col
                                items-center justify-end h-full">

                                <span class="text-xs font-bold
                                    text-slate-600 mb-2">

                                    {{ $c['count'] }}

                                </span>

                                <div
                                    class="w-full max-w-14 rounded-t-xl
                                    bg-gradient-to-t from-emerald-700
                                    via-emerald-500 to-teal-300
                                    shadow-sm transition-all duration-500"
                                    style="height: {{ max(4, round($c['count'] / $max * 100)) }}%"
                                ></div>

                            </div>

                        @endforeach

                    </div>


                    <div class="flex gap-3 mt-4 pt-3
                        border-t border-slate-100">

                        @foreach($chart as $c)

                            <div class="flex-1 text-center
                                text-xs font-medium text-slate-500">

                                {{ $c['label'] }}

                            </div>

                        @endforeach

                    </div>

                @endif

            </div>

        </section>


        {{-- UNIT KERJA --}}
        <section class="bg-white border border-slate-100
            rounded-3xl shadow-sm overflow-hidden">

            <div class="p-5 sm:p-6 border-b border-slate-100">

                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-xl
                        bg-teal-100 text-teal-700
                        flex items-center justify-center">

                        <x-icon name="building" class="w-5 h-5"/>

                    </div>

                    <div>

                        <h2 class="font-bold text-slate-800">
                            Pegawai Aktif per Unit Kerja
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Jumlah pegawai aktif berdasarkan unit pelayanan.
                        </p>

                    </div>

                </div>

            </div>


            @forelse($departments as $d)

                <div class="px-5 sm:px-6 py-4
                    border-b border-slate-50 last:border-0
                    flex items-center justify-between gap-3
                    hover:bg-teal-50/40 transition">

                    <div class="flex items-center gap-3 min-w-0">

                        <div class="w-10 h-10 shrink-0
                            rounded-xl bg-teal-50
                            text-teal-700 flex items-center justify-center">

                            <x-icon name="building" class="w-5 h-5"/>

                        </div>

                        <span class="text-sm font-medium text-slate-700">
                            {{ $d->name }}
                        </span>

                    </div>

                    <span class="shrink-0 text-xs font-bold
                        bg-teal-50 text-teal-700
                        px-3 py-2 rounded-xl">

                        {{ $d->employees_count }} Pegawai

                    </span>

                </div>

            @empty

                <div class="p-10 text-center text-sm text-slate-400">
                    Belum ada data unit kerja.
                </div>

            @endforelse

        </section>

    </div>


    {{-- PENGAJUAN, AKTIVITAS DAN PENGUMUMAN --}}
    <div class="grid gap-6 lg:grid-cols-3">


        {{-- PENGAJUAN TERBARU --}}
        <section class="bg-white border border-slate-100
            rounded-3xl shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-100">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl
                        bg-amber-100 text-amber-700
                        flex items-center justify-center">

                        <x-icon name="clipboard" class="w-5 h-5"/>

                    </div>

                    <div>

                        <h2 class="font-bold text-slate-800">
                            Pengajuan Terbaru
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Pengajuan jadwal pegawai.
                        </p>

                    </div>

                </div>

            </div>


            @forelse($latestRequests as $r)

                <div class="px-5 py-4
                    border-b border-slate-50 last:border-0
                    hover:bg-amber-50/30 transition">

                    <div class="flex items-center
                        justify-between gap-3">

                        <div class="min-w-0">

                            <div class="text-sm font-semibold
                                text-slate-800 truncate">

                                {{ $r->employee->full_name ?? 'Pegawai' }}

                            </div>

                            <div class="text-xs text-slate-400 mt-1">

                                {{ $r->created_at->diffForHumans() }}

                            </div>

                        </div>

                        <x-badge :status="$r->status"/>

                    </div>

                </div>

            @empty

                <div class="p-8 text-center text-sm text-slate-400">
                    Belum ada pengajuan.
                </div>

            @endforelse

        </section>


        {{-- AKTIVITAS TERBARU --}}
        <section class="bg-white border border-slate-100
            rounded-3xl shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-100">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl
                        bg-blue-100 text-blue-700
                        flex items-center justify-center">

                        <x-icon name="activity" class="w-5 h-5"/>

                    </div>

                    <div>

                        <h2 class="font-bold text-slate-800">
                            Aktivitas Terbaru
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Riwayat aktivitas sistem.
                        </p>

                    </div>

                </div>

            </div>


            @forelse($activities as $a)

                <div class="px-5 py-4
                    border-b border-slate-50 last:border-0
                    hover:bg-blue-50/30 transition">

                    <div class="flex gap-3">

                        <div class="w-9 h-9 shrink-0
                            rounded-xl bg-blue-50
                            text-blue-600 flex items-center justify-center">

                            <x-icon name="activity" class="w-4 h-4"/>

                        </div>

                        <div class="min-w-0">

                            <div class="text-sm text-slate-700 leading-relaxed">
                                {{ $a->description }}
                            </div>

                            <div class="text-xs text-slate-400 mt-2">

                                {{ $a->user?->name ?? 'Sistem' }}

                                ·

                                {{ $a->created_at->diffForHumans() }}

                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="p-8 text-center text-sm text-slate-400">
                    Belum ada aktivitas.
                </div>

            @endforelse

        </section>


        {{-- PENGUMUMAN --}}
        <section class="bg-white border border-slate-100
            rounded-3xl shadow-sm overflow-hidden">

            <div class="p-5 border-b border-slate-100">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl
                        bg-purple-100 text-purple-700
                        flex items-center justify-center">

                        <x-icon name="megaphone" class="w-5 h-5"/>

                    </div>

                    <div>

                        <h2 class="font-bold text-slate-800">
                            Pengumuman
                        </h2>

                        <p class="text-xs text-slate-500 mt-1">
                            Informasi terbaru dari sistem.
                        </p>

                    </div>

                </div>

            </div>


            @forelse($announcements as $n)

                <div class="px-5 py-4
                    border-b border-slate-50 last:border-0
                    hover:bg-purple-50/30 transition">

                    <div class="flex gap-3">

                        <div class="w-9 h-9 shrink-0
                            rounded-xl bg-purple-50
                            text-purple-600 flex items-center justify-center">

                            <x-icon name="megaphone" class="w-4 h-4"/>

                        </div>

                        <div class="min-w-0">

                            <div class="text-sm font-semibold text-slate-800">
                                {{ $n->title }}
                            </div>

                            <div class="text-xs text-slate-500 mt-2 leading-relaxed">
                                {{ \Illuminate\Support\Str::limit($n->body, 100) }}
                            </div>

                        </div>

                    </div>

                </div>

            @empty

                <div class="p-8 text-center text-sm text-slate-400">
                    Belum ada pengumuman.
                </div>

            @endforelse

        </section>

    </div>

</div>

@endsection
