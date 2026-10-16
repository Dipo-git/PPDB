@extends('layouts.app')

@section('title', 'Login Masuk')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4">
    <div class="w-full max-w-md">
        <!-- Brand Header -->
        <div class="text-center mb-8">
            <a href="{{ route('landing') }}" class="inline-flex items-center justify-center space-x-3 mb-3">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-cyan-500 flex items-center justify-center text-white shadow-xl shadow-indigo-500/30">
                    <i data-lucide="graduation-cap" class="w-7 h-7"></i>
                </div>
                <div class="text-left">
                    <div class="font-extrabold text-xl text-white tracking-wider">PPDB SMK 2026</div>
                    <div class="text-xs font-semibold text-cyan-400">SMK Pusat Keunggulan</div>
                </div>
            </a>
            <h1 class="text-2xl font-bold text-white tracking-tight">Selamat Datang Kembali</h1>
            <p class="text-sm text-slate-400 mt-1">Masuk untuk mengakses portal pendaftaran atau manajemen PPDB</p>
        </div>

        <!-- Glass Card Form -->
        <div class="glass-card rounded-2xl p-6 sm:p-8 backdrop-blur-2xl">
            <!-- Demo Quick Fill Pill -->
            <div class="mb-6 p-3 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300">
                <div class="font-semibold text-cyan-400 mb-1 flex items-center gap-1.5">
                    <i data-lucide="info" class="w-3.5 h-3.5"></i>
                    <span>Akun Demo Cepat:</span>
                </div>
                <div class="flex flex-wrap gap-2 mt-2">
                    <button type="button" onclick="fillLogin('admin', 'admin123')" class="px-2.5 py-1 rounded-lg bg-indigo-600/30 hover:bg-indigo-600/50 text-indigo-300 border border-indigo-500/30 transition-all font-mono">
                        🔑 Admin (admin / admin123)
                    </button>
                    <button type="button" onclick="fillLogin('budi', 'password123')" class="px-2.5 py-1 rounded-lg bg-cyan-600/30 hover:bg-cyan-600/50 text-cyan-300 border border-cyan-500/30 transition-all font-mono">
                        👤 Siswa (budi / password123)
                    </button>
                </div>
            </div>

            <form action="{{ route('login.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="login" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">
                        Username atau Email
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <input type="text" id="login" name="login" value="{{ old('login') }}" required autofocus
                            placeholder="Ketik username / email..."
                            class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm transition-all focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 @error('login') border-rose-500/60 @enderror">
                    </div>
                    @error('login')
                        <p class="mt-1.5 text-xs text-rose-400 flex items-center gap-1">
                            <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i>
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                <div>
                    <div class="flex items-center justify-between mb-2">
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300">
                            Kata Sandi
                        </label>
                    </div>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="lock" class="w-4 h-4"></i>
                        </div>
                        <input type="password" id="password" name="password" required
                            placeholder="••••••••"
                            class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm transition-all focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                    </div>
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label class="flex items-center cursor-pointer">
                        <input type="checkbox" name="remember" class="w-4 h-4 rounded bg-slate-900 border-white/20 text-indigo-600 focus:ring-indigo-500 focus:ring-offset-0">
                        <span class="ml-2 text-xs text-slate-300">Ingat Saya</span>
                    </label>
                </div>

                <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white font-semibold text-sm shadow-lg shadow-indigo-600/30 hover:shadow-indigo-600/50 transition-all flex items-center justify-center space-x-2">
                    <span>Masuk ke Akun</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>

            <div class="mt-6 pt-6 border-t border-white/10 text-center">
                <p class="text-xs text-slate-400">
                    Belum punya akun calon siswa?
                    <a href="{{ route('register') }}" class="text-cyan-400 hover:text-cyan-300 font-semibold underline underline-offset-4 ml-1">
                        Daftar Akun Baru
                    </a>
                </p>
                <div class="mt-3">
                    <a href="{{ route('landing') }}" class="text-xs text-slate-500 hover:text-slate-300 flex items-center justify-center gap-1">
                        <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                        <span>Kembali ke Beranda</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    function fillLogin(user, pass) {
        document.getElementById('login').value = user;
        document.getElementById('password').value = pass;
    }
</script>
@endsection
