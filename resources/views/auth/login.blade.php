@extends('layouts.app')

@section('title', 'Login Calon Siswa')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 py-12">
    
    <!-- Top Branding Line (Sesuai Frame Figma Login Calon Siswa 104:9206) -->
    <div class="text-center mb-8">
        <a href="{{ route('landing') }}" class="inline-flex items-center space-x-3 mb-4 group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/25 group-hover:scale-105 transition-transform">
                <i data-lucide="graduation-cap" class="w-6 h-6"></i>
            </div>
            <div class="text-left">
                <div class="font-extrabold text-xl text-slate-900 tracking-tight">PPDB Online</div>
                <div class="text-xs font-semibold text-indigo-600">SMK Pusat Keunggulan</div>
            </div>
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Portal Calon Siswa
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
            Masuk untuk mengisi formulir, mengunggah berkas, dan memantau seleksi PPDB 2026/2027.
        </p>
    </div>

    <!-- Centered Glass Card Form -->
    <div class="w-full max-w-md">
        <div class="glass-card bg-white/85 backdrop-blur-2xl border border-indigo-100/90 rounded-3xl p-6 sm:p-8 shadow-[0_12px_40px_-8px_rgba(79,70,229,0.08)]">
            
            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Input Username / Email / NISN -->
                <div>
                    <label for="login" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Username, NISN, atau Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus
                            placeholder="Ketik username atau email pendaftar..."
                            class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm @error('login') border-rose-400 focus:ring-rose-200 @enderror">
                    </div>
                    @error('login')
                        <p class="mt-1.5 text-xs text-rose-600 font-medium flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <!-- Input Kata Sandi -->
                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Kata Sandi
                        </label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            placeholder="Masukkan kata sandi..."
                            class="glass-input w-full pl-10 pr-10 py-2.5 rounded-xl text-sm">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                            <i id="password-eye-icon" data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me & Forgot Password -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="ml-2 text-xs font-medium text-slate-600">Ingat Saya</span>
                    </label>
                    <span class="text-xs text-slate-400 cursor-not-allowed" title="Hubungi panitia jika lupa password">
                        Lupa Kata Sandi?
                    </span>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold text-sm shadow-lg shadow-indigo-600/25 hover:shadow-indigo-600/35 transition-all flex items-center justify-center space-x-2 cursor-pointer mt-2">
                    <span>Masuk ke Portal Siswa</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>

            <!-- Quick Demo Helper -->
            <div class="mt-6 pt-5 border-t border-indigo-50 bg-indigo-50/50 -mx-6 -mb-6 p-6 rounded-b-3xl">
                <div class="flex items-center justify-between text-xs mb-2">
                    <span class="font-bold text-indigo-900 flex items-center gap-1.5">
                        <i data-lucide="sparkles" class="w-3.5 h-3.5 text-indigo-600"></i>
                        Uji Coba Cepat (Demo):
                    </span>
                    <button type="button" onclick="fillLogin('budi', 'password123')" class="px-2.5 py-1 rounded-lg bg-indigo-600 text-white font-mono font-semibold text-[11px] hover:bg-indigo-700 transition-all shadow-xs">
                        Gunakan Akun Siswa
                    </button>
                </div>
                <div class="text-[11px] text-slate-500">
                    Username: <span class="font-mono font-bold text-slate-700">budi</span> &bull; Pass: <span class="font-mono font-bold text-slate-700">password123</span>
                </div>
            </div>
        </div>

        <!-- Links to Register and Admin Login -->
        <div class="mt-6 text-center space-y-2">
            <p class="text-xs text-slate-600">
                Belum memiliki akun calon siswa?
                <a href="{{ route('register') }}" class="text-indigo-600 hover:text-indigo-700 font-bold underline underline-offset-4 ml-1">
                    Daftar Akun Baru
                </a>
            </p>
            <p class="text-xs text-slate-500">
                Panitia PPDB?
                <a href="{{ route('admin.login') }}" class="text-slate-700 hover:text-indigo-600 font-semibold underline underline-offset-4 ml-1">
                    Masuk ke Portal Admin &rarr;
                </a>
            </p>
        </div>
    </div>
</div>

<script>
    function fillLogin(user, pass) {
        document.getElementById('login').value = user;
        document.getElementById('password').value = pass;
    }

    function togglePasswordVisibility() {
        const passwordInput = document.getElementById('password');
        const eyeIcon = document.getElementById('password-eye-icon');
        if (passwordInput.type === 'password') {
            passwordInput.type = 'text';
            eyeIcon.setAttribute('data-lucide', 'eye-off');
        } else {
            passwordInput.type = 'password';
            eyeIcon.setAttribute('data-lucide', 'eye');
        }
        if (window.lucide) {
            window.lucide.createIcons();
        }
    }
</script>
@endsection
