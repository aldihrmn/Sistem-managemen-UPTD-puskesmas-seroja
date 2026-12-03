<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk Akun - Puskesmas Seroja</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Arial, sans-serif;
        }

        body {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 25px;
            background: linear-gradient(135deg, #065f46, #047857, #0f766e);
            overflow-x: hidden;
            position: relative;
        }

        body::before,
        body::after {
            content: '';
            position: fixed;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.07);
            pointer-events: none;
        }

        body::before {
            width: 350px;
            height: 350px;
            top: -100px;
            left: -100px;
        }

        body::after {
            width: 450px;
            height: 450px;
            bottom: -180px;
            right: -150px;
        }

        .container {
            width: 100%;
            max-width: 480px;
            padding: 38px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.25);
            border-radius: 24px;
            backdrop-filter: blur(18px);
            -webkit-backdrop-filter: blur(18px);
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.18);
            position: relative;
            z-index: 1;
        }

        .header {
            text-align: center;
            margin-bottom: 28px;
        }

        /* LOGO BULAT */
        .logo-wrapper {
            width: 108px;
            height: 108px;
            margin: 0 auto 16px;
            padding: 5px;
            background: white;
            border: 2px solid rgba(209, 250, 229, 0.9);
            border-radius: 50%;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.12);
        }

        .logo {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 50%;
            display: block;
        }

        .header h1 {
            color: white;
            font-size: 26px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .header p {
            color: rgba(255, 255, 255, 0.82);
            font-size: 14px;
            line-height: 1.6;
        }

        .form-group {
            margin-bottom: 18px;
        }

        .form-group label {
            display: block;
            color: white;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
        }

        .input-wrapper {
            position: relative;
        }

        .form-control {
            width: 100%;
            padding: 13px 15px;
            border: 1px solid rgba(255, 255, 255, 0.35);
            border-radius: 12px;
            background: rgba(255, 255, 255, 0.95);
            color: #1f2937;
            font-size: 14px;
            outline: none;
            transition: 0.3s;
        }

        .form-control:focus {
            border-color: #a7f3d0;
            box-shadow: 0 0 0 3px rgba(167, 243, 208, 0.25);
        }

        .password-input {
            padding-right: 65px;
        }

        .toggle-password {
            position: absolute;
            right: 13px;
            top: 50%;
            transform: translateY(-50%);
            border: none;
            background: transparent;
            cursor: pointer;
            color: #047857;
            font-size: 13px;
            font-weight: 600;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            color: white;
            font-size: 14px;
            margin-bottom: 20px;
            cursor: pointer;
        }

        .remember input {
            width: 16px;
            height: 16px;
            accent-color: #047857;
            cursor: pointer;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            border: none;
            border-radius: 12px;
            background: linear-gradient(135deg, #d1fae5, #a7f3d0);
            color: #065f46;
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 8px;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
            background: linear-gradient(135deg, #ecfdf5, #bbf7d0);
        }

        .footer {
            text-align: center;
            margin-top: 24px;
            color: rgba(255, 255, 255, 0.85);
            font-size: 14px;
        }

        .footer a {
            color: #d1fae5;
            font-weight: 700;
            text-decoration: none;
        }

        .footer a:hover {
            text-decoration: underline;
        }

        .alert-error {
            background: rgba(254, 226, 226, 0.95);
            color: #991b1b;
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-success {
            background: rgba(209, 250, 229, 0.95);
            color: #065f46;
            border-radius: 12px;
            padding: 12px 15px;
            margin-bottom: 20px;
            font-size: 13px;
        }

        .alert-error ul {
            padding-left: 18px;
        }

        @media (max-width: 480px) {
            body {
                padding: 15px;
            }

            .container {
                padding: 28px 22px;
            }

            .header h1 {
                font-size: 23px;
            }

            .logo-wrapper {
                width: 95px;
                height: 95px;
            }
        }
    </style>
</head>

<body>

<div class="container">

    {{-- HEADER LOGIN --}}
    <div class="header">

        <div class="logo-wrapper">
            <img
                src="{{ asset('images/logo-puskesmas-seroja.jpeg') }}"
                alt="Logo Puskesmas Seroja"
                class="logo"
            >
        </div>

        <h1>Masuk Akun</h1>

        <p>Sistem Manajemen Penjadwalan Laporan Pegawai</p>

        <p>UPTD Puskesmas Seroja</p>

    </div>

    {{-- PESAN ERROR --}}
    @if ($errors->any())
        <div class="alert-error">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PESAN STATUS --}}
    @if (session('status'))
        <div class="alert-success">
            {{ session('status') }}
        </div>
    @endif

    @if (session('success'))
        <div class="alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- FORM LOGIN --}}
    <form action="{{ route('login.attempt') }}" method="POST">

        @csrf

        {{-- EMAIL --}}
        <div class="form-group">

            <label for="email">Email</label>

            <input
                type="email"
                id="email"
                name="email"
                class="form-control"
                placeholder="Masukkan email"
                value="{{ old('email') }}"
                autocomplete="username"
                required
                autofocus
            >

        </div>

        {{-- PASSWORD --}}
        <div class="form-group">

            <label for="password">Password</label>

            <div class="input-wrapper">

                <input
                    type="password"
                    id="password"
                    name="password"
                    class="form-control password-input"
                    placeholder="Masukkan password"
                    autocomplete="current-password"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    id="togglePassword"
                >
                    Lihat
                </button>

            </div>

        </div>

        {{-- INGAT SAYA --}}
        <label class="remember">

            <input
                type="checkbox"
                name="remember"
                value="1"
            >

            Ingat saya

        </label>

        {{-- TOMBOL MASUK --}}
        <button type="submit" class="btn-login">
            Masuk ke Sistem
        </button>

    </form>

    {{-- LINK DAFTAR --}}
    <div class="footer">

        Belum memiliki akun?

        <a href="{{ url('/register') }}">
            Daftar akun
        </a>

    </div>

</div>

{{-- TAMPILKAN / SEMBUNYIKAN PASSWORD --}}
<script>
    document.getElementById('togglePassword')
        .addEventListener('click', function () {

            const password = document.getElementById('password');

            if (password.type === 'password') {
                password.type = 'text';
                this.textContent = 'Sembunyikan';
            } else {
                password.type = 'password';
                this.textContent = 'Lihat';
            }

        });
</script>

</body>
</html>
