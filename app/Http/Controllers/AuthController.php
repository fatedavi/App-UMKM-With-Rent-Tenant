<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // ─── Login ──────────────────────────────────────────────────────
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => 'required|email',
            'password' => 'required|min:6',
        ], [
            'email.required'    => 'Email wajib diisi.',
            'email.email'       => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min'      => 'Kata sandi minimal 6 karakter.',
        ]);

        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            $user = Auth::user();

            if ($user->status_akun === 'menunggu_verifikasi') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda sedang menunggu verifikasi dari admin.',
                ])->withInput();
            }

            if ($user->status_akun === 'nonaktif') {
                Auth::logout();
                return back()->withErrors([
                    'email' => 'Akun Anda telah dinonaktifkan. Hubungi admin.',
                ])->withInput();
            }

            return $this->redirectByRole($user)->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau kata sandi tidak cocok.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success', 'Anda berhasil keluar.');
    }

    // ─── Register ───────────────────────────────────────────────────
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name'       => 'required|string|max:100',
            'nama_toko'  => 'required|string|max:100',
            'email'      => 'required|email|unique:users,email',
            'telepon'    => 'required|string|max:20',
            'alamat'     => 'required|string|max:255',
            'password'   => 'required|min:8|confirmed',
        ], [
            'name.required'      => 'Nama lengkap wajib diisi.',
            'nama_toko.required' => 'Nama toko wajib diisi.',
            'email.required'     => 'Email wajib diisi.',
            'email.unique'       => 'Email sudah terdaftar.',
            'telepon.required'   => 'Nomor telepon wajib diisi.',
            'alamat.required'    => 'Alamat wajib diisi.',
            'password.required'  => 'Kata sandi wajib diisi.',
            'password.min'       => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        User::create([
            'name'           => $request->name,
            'nama_toko'      => $request->nama_toko,
            'email'          => $request->email,
            'telepon'        => $request->telepon,
            'alamat'         => $request->alamat,
            'password'       => Hash::make($request->password),
            'role'           => 'pedagang',
            'status_akun'    => 'menunggu_verifikasi',
            'tanggal_daftar' => now()->toDateString(),
        ]);

        return redirect()->route('login')
            ->with('info', 'Pendaftaran berhasil! Akun Anda sedang menunggu verifikasi dari admin. Kami akan menghubungi Anda segera.');
    }

    // ─── Private helper ─────────────────────────────────────────────
    private function redirectByRole(User $user)
    {
        return $user->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pedagang.dashboard');
    }
}
