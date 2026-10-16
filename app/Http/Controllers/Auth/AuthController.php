<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Seleksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin() 
                ? redirect()->route('admin.dashboard') 
                : redirect()->route('siswa.dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        $loginField = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$loginField => $credentials['login'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            if (Auth::user()->isAdmin()) {
                return redirect()->intended(route('admin.dashboard'))->with('success', 'Selamat datang di Dashboard Admin PPDB!');
            }

            return redirect()->intended(route('siswa.dashboard'))->with('success', 'Selamat datang kembali, ' . Auth::user()->name . '!');
        }

        return back()->withErrors([
            'login' => 'Email/Username atau password yang dimasukkan tidak sesuai.',
        ])->onlyInput('login');
    }

    public function showRegisterForm()
    {
        if (Auth::check()) {
            return Auth::user()->isAdmin() 
                ? redirect()->route('admin.dashboard') 
                : redirect()->route('siswa.dashboard');
        }
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'min:4', 'max:50', 'unique:users', 'alpha_dash'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(6)],
        ]);

        $user = User::create([
            'name' => $data['name'],
            'username' => strtolower($data['username']),
            'email' => strtolower($data['email']),
            'phone' => $data['phone'],
            'password' => Hash::make($data['password']),
            'role' => 'siswa',
        ]);

        // Auto-generate No. Pendaftaran: PPDB-2026-XXXX
        $noPendaftaran = 'PPDB-' . date('Y') . '-' . str_pad($user->id, 4, '0', STR_PAD_LEFT);

        $pendaftaran = Pendaftaran::create([
            'user_id' => $user->id,
            'no_pendaftaran' => $noPendaftaran,
            'status_pendaftaran' => 'draft',
            'tanggal_daftar' => now()->toDateString(),
        ]);

        // Inisialisasi record invoice pembayaran
        Pembayaran::create([
            'pendaftaran_id' => $pendaftaran->id,
            'invoice_number' => 'INV-' . $noPendaftaran,
            'nominal' => 150000,
            'status' => 'belum_bayar',
        ]);

        // Inisialisasi record seleksi
        Seleksi::create([
            'pendaftaran_id' => $pendaftaran->id,
            'status_kehadiran' => 'terjadwal',
            'hasil' => 'menunggu',
        ]);

        Auth::login($user);

        return redirect()->route('siswa.dashboard')->with('success', 'Pendaftaran akun berhasil! Silakan lengkapi formulir pendaftaran Anda.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('landing')->with('success', 'Anda telah berhasil logout.');
    }
}
