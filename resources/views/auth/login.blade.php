<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk | Puskesmas Seroja</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: 'Segoe UI', sans-serif;
        }

        .page-bg {
            background:
                radial-gradient(circle at 0% 0%,
                    rgba(167,243,208,.18), transparent 30%),
                radial-gradient(circle at 100% 100%,
                    rgba(255,255,255,.10), transparent 35%),
                linear-gradient(135deg,
                    #065f46 0%,
                    #047857 45%,
                    #0f766e 100%);
        }

        .glass-card {
            background: rgba(255,255,255,.10);
            border: 1px solid rgba(255,255,255,.18);
            backdrop-filter: blur(20px);
            box-shadow: 0 30px 80px rgba(0,0,0,.12);
        }

        .input-box {
            width: 100%;
            height: 48px;
            padding: 0 15px;
            border-radius: 12px;
            background: #f8fafc;
            border: 1px solid #e5e7eb;
            color: #1f2937;
            outline: none;
            transition: .2s ease;
        }

        .input-box:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 3px rgba(16,185,129,.12);
        }

        .btn-submit {
            background: linear-gradient(135deg,
                #d1fae5, #ecfdf5);
            color: #065f46;
            transition: .2s ease;
        }

        .btn-submit:hover {
            transform: translateY(-1px);
            box-shadow: 0 8px 20px rgba(0,0,0,.12);
        }

        .logo-image {
            width: 108px;
            height: 108px;
            object-fit: contain;
            background: white;
            border-radius: 50%;
            padding: 4px;
            box-shadow: 0 8px 25px rgba(0,0,0,.12);
        }
    </style>
</head>

<body class="text-white">

<div class="page-bg min-h-screen relative overflow-hidden">

    {{-- ORNAMEN LATAR --}}
    <div class="absolute -top-32 -right-32
                w-96 h-96 rounded-full
                border border-white/10
                bg-white/[0.03]"></div>

    <div class="absolute -bottom-40 -left-32
                w-[420px] h-[420px] rounded-full
                border border-white/10
                bg-white/[0.03]"></div>

    <div class="absolute top-1/4 left-10
                w-16 h-16 rounded-2xl
                bg-white/[0.04] rotate-12"></div>

    <div class="absolute bottom-1/4 right-10
                w-20 h-20 rounded-3xl
                bg-white/[0.04] -rotate-12"></div>


    {{-- KONTEN UTAMA --}}
    <div class="relative z-10 min-h-screen
                flex flex-col items-center justify-center
                px-5 py-8 sm:px-8">


        {{-- IDENTITAS PUSKESMAS --}}
        <div class="text-center mb-7">

            <div class="flex justify-center mb-4">

                <img
                    src="{{ asset('images/logo-puskesmas-seroja.jpeg') }}"
                    alt="Logo Puskesmas Seroja"
                    class="logo-image">

            </div>

            <h1 class="text-xl sm:text-2xl
                       font-bold tracking-wide">

                Puskesmas Seroja

            </h1>

            <p class="text-sm text-white/75 mt-1">
                UPTD Puskesmas Seroja
            </p>

        </div>


        {{-- CARD LOGIN --}}
        <div class="glass-card w-full max-w-md
                    rounded-3xl p-6 sm:p-9">


            {{-- JUDUL --}}
            <div class="text-center mb-7">

                <h2 class="text-2xl sm:text-3xl
                           font-bold tracking-tight">

                    Selamat Datang

                </h2>

                <p class="text-sm text-white/75
                          mt-3 leading-relaxed">

                    Sistem Informasi Manajemen Pegawai
                    <br class="hidden sm:block">
                    Puskesmas Seroja

                </p>

            </div>


            {{-- MOTIVASI --}}
            <div class="rounded-2xl
                        bg-white/[0.07]
                        border border-white/10
                        px-4 py-4 mb-7
                        text-center">

                <p class="text-sm text-white/90
                          leading-relaxed italic">

                    "Pelayanan yang baik berawal dari
                    kerja sama, tanggung jawab,
                    dan kepedulian."

                </p>

                <p class="text-xs text-emerald-100 mt-2">
                    Bersama melayani masyarakat
                </p>

            </div>


            {{-- STATUS --}}
            @if (session('status'))
                <div class="mb-5 rounded-xl
                            bg-emerald-50
                            px-4 py-3 text-sm
                            text-emerald-700">

                    {{ session('status') }}

                </div>
            @endif


            {{-- ERROR --}}
            @if ($errors->any())
                <div class="mb-5 rounded-xl
                            bg-red-50
                            px-4 py-3 text-sm
                            text-red-700">

                    <ul class="list-disc pl-5 space-y-1">

                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach

                    </ul>

                </div>
            @endif


            {{-- FORM LOGIN --}}
            <form method="POST"
                  action="{{ route('login.attempt') }}"
                  class="space-y-5">

                @csrf


                {{-- EMAIL --}}
                <div>

                    <label for="email"
                           class="block text-sm
                                  font-semibold mb-2">

                        Email

                    </label>

                    <input
                        type="email"
                        name="email"
                        id="email"
                        value="{{ old('email') }}"
                        placeholder="nama@email.com"
                        required
                        autofocus
                        autocomplete="username"
                        class="input-box">

                </div>


                {{-- PASSWORD --}}
                <div>

                    <label for="password"
                           class="block text-sm
                                  font-semibold mb-2">

                        Password

                    </label>

                    <div class="relative">

                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Masukkan password"
                            required
                            autocomplete="current-password"
                            class="input-box pr-24">

                        <button
                            type="button"
                            id="togglePassword"
                            class="absolute right-4
                                   top-1/2 -translate-y-1/2
                                   text-xs text-gray-500
                                   font-medium">

                            Tampilkan

                        </button>

                    </div>

                </div>


                {{-- INGAT SAYA --}}
                <div>

                    <label class="flex items-center gap-2
                                  text-sm text-white/85
                                  cursor-pointer">

                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="rounded border-gray-300
                                   text-emerald-600
                                   focus:ring-emerald-500">

                        Ingat saya

                    </label>

                </div>


                {{-- BUTTON LOGIN --}}
                <button
                    type="submit"
                    class="btn-submit w-full
                           rounded-xl py-3.5
                           font-semibold text-sm">

                    Masuk ke Sistem

                </button>

            </form>


            {{-- DAFTAR --}}
            <div class="mt-6 pt-5
                        border-t border-white/15
                        text-center text-sm
                        text-white/80">

                Belum memiliki akun?

                <a href="{{ url('/register') }}"
                   class="font-semibold
                          text-emerald-100
                          hover:text-white">

                    Daftar akun

                </a>

            </div>

        </div>


        {{-- FOOTER --}}
        <div class="mt-7 text-center
                    text-xs text-white/60
                    leading-relaxed">

            &copy; {{ date('Y') }} Puskesmas Seroja
            <br>
            Sistem Informasi Manajemen Pegawai

        </div>

    </div>

</div>


{{-- TAMPILKAN / SEMBUNYIKAN PASSWORD --}}
<script>
    document.getElementById('togglePassword')
        .addEventListener('click', function () {

            const password =
                document.getElementById('password');

            if (password.type === 'password') {
                password.type = 'text';
                this.textContent = 'Sembunyikan';
            } else {
                password.type = 'password';
                this.textContent = 'Tampilkan';
            }
        });
</script>

</body>
</html>
