@extends('layouts.app')

@section('title', 'Login Administrator PPDB')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 py-12">
    
    <!-- Top Branding Line (Sesuai Frame Figma Login Admin 104:5574) -->
    <div class="text-center mb-8">
        <a href="{{ route('landing') }}" class="inline-flex items-center space-x-3 mb-4 group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-slate-900 to-indigo-900 flex items-center justify-center text-white shadow-lg shadow-indigo-950/30 group-hover:scale-105 transition-transform">
                <i data-lucide="shield-check" class="w-6 h-6 text-indigo-400"></i>
            </div>
            <div class="text-left">
                <div class="font-extrabold text-xl text-slate-900 tracking-tight">PPDB Online</div>
                <div class="text-xs font-semibold text-indigo-600">Portal Administrasi Panitia</div>
            </div>
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Login Panitia PPDB
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-sm mx-auto leading-relaxed">
            Akses khusus panitia, verifikator dokumen, bagian keuangan, dan pimpinan seleksi.
        </p>
    </div>

    <!-- Centered Glass Card Form -->
    <div class="w-full max-w-md">
        <div class="glass-card bg-white/85 backdrop-blur-2xl border border-indigo-100/90 rounded-3xl p-6 sm:p-8 shadow-[0_12px_40px_-8px_rgba(79,70,229,0.08)]">
            
            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Input Username / Email -->
                <div>
                    <label for="login" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Username atau Email Panitia
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user-check" class="w-4 h-4"></i>
                        </div>
                        <input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus
                            placeholder="admin@ppdb.test atau admin"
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
                            Kata Sandi Panitia
                        </label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            placeholder="••••••••"
                            class="glass-input w-full pl-10 pr-10 py-2.5 rounded-xl text-sm">
                        <button type="button" onclick="togglePasswordVisibility()" class="absolute inset-y-0 right-0 pr-3.5 flex items-center text-slate-400 hover:text-slate-600">
                            <i id="password-eye-icon" data-lucide="eye" class="w-4 h-4"></i>
                        </button>
                    </div>
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center cursor-pointer select-none">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                        <span class="ml-2 text-xs font-medium text-slate-600">Tetap Masuk</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-slate-900 via-indigo-950 to-indigo-900 hover:from-slate-800 hover:to-indigo-800 text-white font-bold text-sm shadow-lg shadow-indigo-950/20 transition-all flex items-center justify-center space-x-2 cursor-pointer mt-2">
                    <i data-lucide="log-in" class="w-4 h-4 text-indigo-300"></i>
                    <span>Masuk ke Panel Admin</span>
                </button>
            </form>

            <!-- Quick Demo Helper for Admin -->
            <div class="mt-6 pt-5 border-t border-indigo-50 bg-slate-50/70 -mx-6 -mb-6 p-6 rounded-b-3xl">
                <div class="flex items-center justify-between text-xs mb-2">
                    <span class="font-bold text-slate-800 flex items-center gap-1.5">
                        <i data-lucide="key" class="w-3.5 h-3.5 text-indigo-600"></i>
                        Akses Akun Default:
                    </span>
                    <button type="button" onclick="fillLogin('admin', 'admin123')" class="px-2.5 py-1 rounded-lg bg-slate-800 text-white font-mono font-semibold text-[11px] hover:bg-slate-700 transition-all shadow-xs">
                        Isi Otomatis
                    </button>
                </div>
                <div class="text-[11px] text-slate-500">
                    Username: <span class="font-mono font-bold text-slate-700">admin</span> &bull; Pass: <span class="font-mono font-bold text-slate-700">admin123</span>
                </div>
            </div>
        </div>

        <!-- Back Link to Siswa Login -->
        <div class="mt-6 text-center">
            <a href="{{ route('login') }}" class="text-xs text-slate-600 hover:text-indigo-600 font-semibold inline-flex items-center gap-1.5 transition-colors">
                <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                <span>Kembali ke Portal Masuk Siswa</span>
            </a>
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
