@php
    $user = auth()->user();

    $badge = fn ($m, $s = 'menunggu') =>
        $user->isAdmin() ? $m::where('status', $s)->count() : 0;

    $menu = $user->isAdmin() ? [
        ['Dashboard', route('admin.dashboard'), 'home', 'admin/dashboard'],
        ['Data Pegawai', route('admin.employees.index'), 'users', 'admin/employees*'],
        ['Unit Kerja', route('admin.master.index', 'department'), 'building', 'admin/master/department*'],
        ['Jabatan', route('admin.master.index', 'position'), 'briefcase', 'admin/master/position*'],
        ['Jadwal', route('admin.schedules.index'), 'calendar', 'admin/schedules*'],
        ['Jenis Jadwal', route('admin.shifts.index'), 'clock', 'admin/shifts*'],
        ['Pengajuan Jadwal', route('admin.schedule-requests.index'), 'clipboard', 'admin/schedule-requests*', $badge(\App\Models\ScheduleRequest::class)],
        ['Cuti / Izin / Sakit', route('admin.approvals.index', 'leave'), 'clipboard', 'admin/approvals/leave*', $badge(\App\Models\LeaveRequest::class)],
        ['Laporan Bulanan', route('admin.reports.index'), 'chart', 'admin/reports*'],
        ['Pengumuman', route('admin.announcements.index'), 'megaphone', 'admin/announcements*'],
        ['Riwayat Aktivitas', route('admin.activity-logs.index'), 'clipboard', 'admin/activity-logs*'],
        ['Pengaturan', route('admin.settings.index'), 'sliders', 'admin/settings*'],
    ] : [
        ['Dashboard', route('pegawai.dashboard'), 'home', 'pegawai/dashboard'],
        ['Jadwal', route('pegawai.schedules.index'), 'calendar', 'pegawai/schedules*'],
        ['Pengajuan Jadwal', route('pegawai.schedule-requests.index'), 'clipboard', 'pegawai/schedule-requests*'],
        ['Cuti / Izin / Sakit', route('pegawai.requests.index', 'leave'), 'clipboard', 'pegawai/requests/leave*'],
        ['Laporan Saya', route('pegawai.report.index'), 'chart', 'pegawai/report*'],
        ['Pengumuman', route('pegawai.announcements.index'), 'megaphone', 'pegawai/announcements*'],
        ['Profil', route('pegawai.profile.edit'), 'users', 'pegawai/profile*'],
    ];

    $unread = $user->unreadNotifications()->count();
@endphp

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Dashboard') — Puskesmas Seroja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800 antialiased">

<div id="overlay" class="fixed inset-0 z-30 bg-slate-950/50 backdrop-blur-sm hidden lg:hidden"></div>

<div class="min-h-screen lg:flex">

    {{-- SIDEBAR --}}
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 w-72 -translate-x-full transition-transform duration-300
        lg:translate-x-0 lg:sticky lg:top-0 lg:h-screen shrink-0
        bg-white border-r border-slate-200 flex flex-col">

        {{-- LOGO PUSKESMAS --}}
        <div class="h-20 px-6 flex items-center gap-3 border-b border-slate-100">

            {{-- LOGO BULAT --}}
            <div class="w-14 h-14 shrink-0 rounded-full
                bg-white p-1
                border-2 border-emerald-100
                shadow-sm
                flex items-center justify-center
                overflow-hidden">

                <img
                    src="{{ asset('images/logo-puskesmas-seroja.jpeg') }}"
                    alt="Logo Puskesmas Seroja"
                    class="w-full h-full rounded-full object-contain"
                >

            </div>

            <div class="min-w-0">
                <h2 class="text-lg font-bold text-slate-800 tracking-tight">
                    Puskesmas Seroja
                </h2>

                <p class="text-xs text-slate-400">
                    Sistem Manajemen Pegawai
                </p>
            </div>

        </div>

        {{-- MENU --}}
        <nav class="flex-1 px-4 py-5 space-y-1.5 overflow-y-auto">

            <p class="px-3 mb-3 text-[11px] font-bold tracking-widest text-slate-400 uppercase">
                Menu Utama
            </p>

            @foreach($menu as $m)

                @php
                    $active = request()->is($m[3]);
                @endphp

                <a href="{{ $m[1] }}"
                    class="group flex items-center gap-3 px-3 py-3 rounded-xl text-sm font-medium transition-all duration-200
                    {{ $active
                        ? 'bg-emerald-50 text-emerald-700 shadow-sm ring-1 ring-emerald-100'
                        : 'text-slate-600 hover:bg-slate-50 hover:text-emerald-700' }}">

                    <span class="flex items-center justify-center w-9 h-9 rounded-lg transition
                        {{ $active
                            ? 'bg-emerald-600 text-white shadow-md shadow-emerald-200'
                            : 'bg-slate-100 text-slate-500 group-hover:bg-emerald-100 group-hover:text-emerald-700' }}">

                        <x-icon :name="$m[2]" class="w-5 h-5"/>

                    </span>

                    <span class="flex-1">
                        {{ $m[0] }}
                    </span>

                    @if(($m[4] ?? 0) > 0)

                        <span class="min-w-6 h-6 flex items-center justify-center rounded-full
                            bg-amber-100 text-amber-700 text-xs font-bold px-2">

                            {{ $m[4] }}

                        </span>

                    @endif

                    @if($active)

                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>

                    @endif

                </a>

            @endforeach

        </nav>

        {{-- SIDEBAR FOOTER --}}
        <div class="p-4 border-t border-slate-100">

            <div class="rounded-2xl bg-emerald-50 p-4">

                <div class="flex items-center gap-3">

                    <div class="w-10 h-10 rounded-xl bg-emerald-600 text-white flex items-center justify-center">
                        <x-icon name="users" class="w-5 h-5"/>
                    </div>

                    <div>

                        <p class="text-sm font-bold text-emerald-800">
                            {{ $user->isAdmin() ? 'Administrator' : 'Pegawai' }}
                        </p>

                        <p class="text-xs text-emerald-600">
                            Puskesmas Seroja
                        </p>

                    </div>

                </div>

            </div>

            <p class="text-center text-xs text-slate-400 mt-4">
                &copy; {{ date('Y') }} Puskesmas Seroja
            </p>

        </div>

    </aside>


    {{-- CONTENT AREA --}}
    <div class="flex-1 min-w-0">

        {{-- NAVBAR --}}
        <header class="h-20 bg-white/90 backdrop-blur-md border-b border-slate-200
            px-4 sm:px-6 lg:px-8 flex items-center justify-between
            sticky top-0 z-20">

            {{-- LEFT --}}
            <div class="flex items-center gap-4">

                <button id="menuBtn"
                    type="button"
                    class="lg:hidden flex items-center justify-center w-10 h-10 rounded-xl
                    bg-slate-100 hover:bg-emerald-50 hover:text-emerald-700 transition"
                    aria-label="Menu">

                    <x-icon name="menu" class="w-5 h-5"/>

                </button>

                <div>

                    <h1 class="text-lg sm:text-xl font-bold text-slate-800">
                        @yield('title', 'Dashboard')
                    </h1>

                    <p class="hidden sm:block text-xs text-slate-400 mt-1">
                        Sistem Manajemen Puskesmas Seroja
                    </p>

                </div>

            </div>


            {{-- RIGHT --}}
            <div class="flex items-center gap-3 sm:gap-5">

                {{-- NOTIFICATION --}}
                <a href="{{ route('notifications.index') }}"
                    class="relative flex items-center justify-center w-10 h-10 rounded-xl
                    text-slate-500 bg-slate-100 hover:bg-emerald-50
                    hover:text-emerald-700 transition"
                    title="Notifikasi">

                    <x-icon name="bell" class="w-5 h-5"/>

                    @if($unread > 0)

                        <span class="absolute -top-1 -right-1 min-w-5 h-5 px-1
                            rounded-full bg-red-500 text-white text-[10px]
                            font-bold flex items-center justify-center">

                            {{ $unread }}

                        </span>

                    @endif

                </a>


                {{-- USER PROFILE --}}
                <details class="relative">

                    <summary class="list-none cursor-pointer flex items-center gap-3">

                        <span class="w-10 h-10 rounded-xl bg-emerald-600
                            text-white flex items-center justify-center
                            font-bold shadow-md shadow-emerald-200">

                            {{ strtoupper(mb_substr($user->name, 0, 1)) }}

                        </span>

                        <span class="hidden sm:block text-left">

                            <span class="block text-sm font-semibold text-slate-700">
                                {{ $user->name }}
                            </span>

                            <span class="block text-xs text-slate-400">
                                {{ $user->isAdmin() ? 'Administrator' : 'Pegawai' }}
                            </span>

                        </span>

                        <span class="hidden sm:block text-slate-400">
                            <x-icon name="chevron-down" class="w-4 h-4"/>
                        </span>

                    </summary>


                    {{-- DROPDOWN --}}
                    <div class="absolute right-0 mt-3 w-64 rounded-2xl
                        bg-white border border-slate-100 shadow-xl
                        shadow-slate-200/50 p-2">

                        <div class="px-3 py-3 border-b border-slate-100 mb-2">

                            <p class="font-semibold text-sm text-slate-800 truncate">
                                {{ $user->name }}
                            </p>

                            <p class="text-xs text-slate-400 mt-1 truncate">
                                {{ $user->email }}
                            </p>

                        </div>

                        <form method="POST" action="{{ route('logout') }}">

                            @csrf

                            <button type="submit"
                                class="w-full flex items-center gap-3 rounded-xl
                                px-3 py-3 text-sm font-medium text-red-600
                                hover:bg-red-50 transition">

                                <x-icon name="logout" class="w-5 h-5"/>

                                Keluar dari Aplikasi

                            </button>

                        </form>

                    </div>

                </details>

            </div>

        </header>


        {{-- MAIN --}}
        <main class="p-4 sm:p-6 lg:p-8">

            {{-- SUCCESS MESSAGE --}}
            @if(session('success'))

                <div class="mb-6 rounded-2xl border border-emerald-100
                    bg-emerald-50 px-5 py-4 text-sm text-emerald-800">

                    <div class="flex items-center gap-3">

                        <x-icon name="check-circle" class="w-5 h-5"/>

                        <span>
                            {{ session('success') }}
                        </span>

                    </div>

                </div>

            @endif


            {{-- ERROR MESSAGE --}}
            @if(session('error'))

                <div class="mb-6 rounded-2xl border border-red-100
                    bg-red-50 px-5 py-4 text-sm text-red-800">

                    <div class="flex items-center gap-3">

                        <x-icon name="alert-circle" class="w-5 h-5"/>

                        <span>
                            {{ session('error') }}
                        </span>

                    </div>

                </div>

            @endif


            {{-- PAGE CONTENT --}}
            @yield('content')

        </main>

    </div>

</div>


{{-- MOBILE SIDEBAR --}}
<script>

    const sb = document.getElementById('sidebar');
    const ov = document.getElementById('overlay');
    const menuBtn = document.getElementById('menuBtn');

    const toggle = () => {
        sb.classList.toggle('-translate-x-full');
        ov.classList.toggle('hidden');
    };

    if (menuBtn) {
        menuBtn.addEventListener('click', toggle);
    }

    if (ov) {
        ov.addEventListener('click', toggle);
    }

</script>

</body>
</html>
