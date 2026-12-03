<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255|unique:users,email',
            'role' => 'required|in:admin,pegawai',
            'password' => ['required', 'confirmed', Password::min(8)],
            'registration_key' => 'required_if:role,admin',
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'role.required' => 'Role wajib dipilih.',
            'role.in' => 'Role yang dipilih tidak valid.',
            'password.required' => 'Password wajib diisi.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'registration_key.required_if' => 'Kode verifikasi Admin wajib diisi.',
        ]);

        // Validasi kode pendaftaran Admin
        if ($request->role === 'admin') {
            $adminKey = (string) config('app.admin_registration_key');

            if (
                empty($adminKey) ||
                !hash_equals($adminKey, (string) $request->registration_key)
            ) {
                return back()
                    ->withInput($request->except(
                        'password',
                        'password_confirmation',
                        'registration_key'
                    ))
                    ->withErrors([
                        'registration_key' => 'Kode verifikasi Admin salah.',
                    ]);
            }
        }

        DB::beginTransaction();

        try {
            // Membuat akun User dan langsung mengaktifkannya
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'role' => $request->role,
                'is_active' => true,
            ]);

            // Jika mendaftar sebagai Pegawai, buat data Employee
            // dan langsung aktifkan akun
            if ($request->role === 'pegawai') {
                Employee::create([
                    'user_id' => $user->id,
                    'full_name' => $request->name,
                    'email' => $request->email,
                    'is_active' => true,
                ]);
            }

            DB::commit();

            return redirect()
                ->route('login')
                ->with('success', 'Pendaftaran berhasil. Silakan login menggunakan akun Anda.');

        } catch (\Throwable $e) {
            DB::rollBack();

            return back()
                ->withInput($request->except(
                    'password',
                    'password_confirmation',
                    'registration_key'
                ))
                ->withErrors([
                    'register' => 'Pendaftaran gagal. Silakan periksa kembali data Anda.',
                ]);
        }
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Login hanya untuk akun yang aktif
        if (Auth::attempt(
            array_merge($credentials, ['is_active' => true]),
            $request->boolean('remember')
        )) {
            $request->session()->regenerate();

            // Arahkan langsung berdasarkan role pengguna
            $user = Auth::user();

            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            if ($user->role === 'pegawai') {
                return redirect()->route('pegawai.dashboard');
            }

            // Jika role tidak sesuai
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors([
                'email' => 'Role akun tidak valid.',
            ]);
        }

        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
