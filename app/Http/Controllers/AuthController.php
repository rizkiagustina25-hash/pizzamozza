<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Menampilkan halaman login
    public function showLogin()
    {
        return view('auth.login');
    }

    // Proses login
    public function login(Request $request)
    {
        // Validasi input login
        $credentials = $request->validate([
            'email' => [
                'required',
                'string',
                'email:filter',
                'regex:/^[^@\s]+@[^@\s.]+(?:\.[^@\s.]+)+$/',
                'max:255',
            ],
            'password' => [
                'required',
            ],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Email harus menggunakan domain lengkap, contoh nama@gmail.com.',
            'email.max' => 'Email maksimal 255 karakter.',
            'password.required' => 'Password wajib diisi.',
        ]);

        // Memeriksa email dan password
        if (Auth::attempt($credentials)) {

            // Regenerasi session setelah login
            $request->session()->regenerate();

            // Mengambil pengguna yang sedang login
            $user = Auth::user();

            // Jika pengguna adalah admin
            if ($user->role === 'admin') {
                return redirect()->route('admin.dashboard');
            }

            // Jika pengguna adalah karyawan
            if ($user->role === 'karyawan') {
                return redirect()->route('karyawan.dashboard');
            }

            // Jika pengguna adalah pelanggan
            if ($user->role === 'pelanggan') {
                return redirect()->route('dashboard');
            }

            // Jika role tidak dikenali
            Auth::logout();

            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors([
                    'email' => 'Role akun tidak dikenali. Silakan hubungi admin.',
                ]);
        }

        // Jika email atau password salah
        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->withInput($request->only('email'));
    }

    // Menampilkan halaman registrasi
    public function showRegister()
    {
        return view('auth.register');
    }

    // Proses registrasi pelanggan
    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
            ],
            'email' => [
                'required',
                'string',
                'email:filter',
                'regex:/^[^@\s]+@[^@\s.]+(?:\.[^@\s.]+)+$/',
                'max:255',
                'unique:users,email',
            ],
            'no_hp' => [
                'required',
                'string',
                'max:20',
                'unique:users,no_hp',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
            'address' => [
                'required',
                'string',
                'max:1000',
            ],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.regex' => 'Email harus menggunakan domain lengkap, contoh nama@gmail.com.',
            'email.max' => 'Email maksimal 255 karakter.',
            'email.unique' => 'Email sudah terdaftar. Gunakan email lain.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.unique' => 'Nomor HP sudah terdaftar.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
            'address.required' => 'Alamat wajib diisi.',
        ]);

        // Membuat akun pelanggan baru
        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'],
            'password' => Hash::make($data['password']),
            'address' => $data['address'],
            'role' => 'pelanggan',
            'status' => 'active',
        ]);

        // Login otomatis setelah registrasi
        Auth::login($user);

        // Regenerasi session
        $request->session()->regenerate();

        // Mengarahkan pelanggan ke dashboard
        return redirect()->route('dashboard');
    }

    // Menampilkan halaman reset password
    public function showResetPassword()
    {
        return view('auth.reset-password');
    }

    // Proses reset password
    public function resetPassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => [
                'required',
                'current_password',
            ],
            'password' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'current_password.current_password' => 'Password lama tidak sesuai.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
            'password.min' => 'Password baru minimal 8 karakter.',
        ]);

        // Mengambil pengguna yang sedang login
        $user = User::findOrFail(Auth::id());

        // Memperbarui password
        $user->password = Hash::make($data['password']);
        $user->save();

        return redirect()
            ->route('dashboard', ['menu' => 'profile'])
            ->with('success', 'Password berhasil diubah.');
    }

    // Proses logout
    public function logout(Request $request)
    {
        // Mengeluarkan pengguna
        Auth::logout();

        // Menghapus session
        $request->session()->invalidate();

        // Membuat token CSRF baru
        $request->session()->regenerateToken();

        // Kembali ke halaman login
        return redirect()->route('login');
    }
}