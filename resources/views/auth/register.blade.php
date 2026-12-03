<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - Puskesmas Seroja</title>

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

        select.form-control {
            cursor: pointer;
        }

        .password-input {
            padding-right: 48px;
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

        .btn-register {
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

        .btn-register:hover {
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

        .role-info {
            color: rgba(255, 255, 255, 0.82);
            font-size: 12px;
            margin-top: 7px;
            line-height: 1.5;
        }

        .admin-key {
            display: none;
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

    <div class="header">

        {{-- LOGO PUSKESMAS BULAT --}}
        <div class="logo-wrapper">

            <img
                src="{{ asset('images/logo-puskesmas-seroja.jpeg') }}"
                alt="Logo Puskesmas Seroja"
                class="logo"
            >

        </div>

        <h1>Daftar Akun</h1>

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

    {{-- PESAN BERHASIL --}}
    @if (session('success'))

        <div class="alert-success">
            {{ session('success') }}
        </div>

    @endif

    {{-- FORM PENDAFTARAN --}}
    <form action="{{ route('register.store') }}" method="POST">

        @csrf

        {{-- NAMA --}}
        <div class="form-group">

            <label for="name">Nama Lengkap</label>

            <input
                type="text"
                id="name"
                name="name"
                class="form-control"
                placeholder="Masukkan nama lengkap"
                value="{{ old('name') }}"
                required
            >

        </div>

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
                required
            >

        </div>

        {{-- ROLE --}}
        <div class="form-group">

            <label for="role">Daftar Sebagai</label>

            <select
                name="role"
                id="role"
                class="form-control"
                required
            >

                <option value="">-- Pilih Role --</option>

                <option value="pegawai" {{ old('role') == 'pegawai' ? 'selected' : '' }}>
                    Pegawai
                </option>

                <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                    Admin
                </option>

            </select>

            <p class="role-info" id="roleInfo">
                Silakan pilih role akun yang ingin dibuat.
            </p>

        </div>

        {{-- KODE VERIFIKASI ADMIN --}}
        <div class="form-group admin-key" id="adminKeyGroup">

            <label for="registration_key">
                Kode Verifikasi Admin
            </label>

            <input
                type="password"
                name="registration_key"
                id="registration_key"
                class="form-control password-input"
                placeholder="Masukkan kode verifikasi Admin"
            >

            <button
                type="button"
                class="toggle-password"
                onclick="togglePassword('registration_key', this)"
            >
                Lihat
            </button>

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
                    placeholder="Minimal 8 karakter"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('password', this)"
                >
                    Lihat
                </button>

            </div>

        </div>

        {{-- KONFIRMASI PASSWORD --}}
        <div class="form-group">

            <label for="password_confirmation">
                Konfirmasi Password
            </label>

            <div class="input-wrapper">

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    class="form-control password-input"
                    placeholder="Masukkan ulang password"
                    required
                >

                <button
                    type="button"
                    class="toggle-password"
                    onclick="togglePassword('password_confirmation', this)"
                >
                    Lihat
                </button>

            </div>

        </div>

        {{-- TOMBOL DAFTAR --}}
        <button type="submit" class="btn-register">
            Daftar Akun
        </button>

    </form>

    {{-- LINK LOGIN --}}
    <div class="footer">

        Sudah memiliki akun?

        <a href="{{ route('login') }}">
            Login di sini
        </a>

    </div>

</div>

<script>

    const roleSelect = document.getElementById('role');

    const adminKeyGroup = document.getElementById('adminKeyGroup');

    const adminKeyInput = document.getElementById('registration_key');

    const roleInfo = document.getElementById('roleInfo');


    function updateRoleForm() {

        if (roleSelect.value === 'admin') {

            adminKeyGroup.style.display = 'block';

            adminKeyInput.required = true;

            roleInfo.textContent =
                'Pendaftaran Admin memerlukan kode verifikasi.';

        } else {

            adminKeyGroup.style.display = 'none';

            adminKeyInput.required = false;

            adminKeyInput.value = '';

            if (roleSelect.value === 'pegawai') {

                roleInfo.textContent =
                    'Akun Pegawai akan langsung aktif setelah pendaftaran.';

            } else {

                roleInfo.textContent =
                    'Silakan pilih role akun yang ingin dibuat.';

            }

        }

    }


    roleSelect.addEventListener('change', updateRoleForm);

    // Memeriksa role ketika halaman pertama kali dibuka
    updateRoleForm();


    // TAMPILKAN / SEMBUNYIKAN PASSWORD
    function togglePassword(inputId, button) {

        const input = document.getElementById(inputId);

        if (input.type === 'password') {

            input.type = 'text';

            button.textContent = 'Sembunyikan';

        } else {

            input.type = 'password';

            button.textContent = 'Lihat';

        }

    }

</script>

</body>
</html>
