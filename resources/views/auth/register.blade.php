@extends('layouts.app')

@section('title', 'Pendaftaran Akun Baru')

@section('content')
<div class="min-h-screen flex items-center justify-center p-4 py-12">
    <div class="w-full max-w-lg">
        <!-- Brand Header -->
        <div class="text-center mb-8">
            <a href="{{ route('landing') }}" class="inline-flex items-center justify-center space-x-3 mb-3">
                <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-cyan-500 to-indigo-600 flex items-center justify-center text-white shadow-xl shadow-cyan-500/30">
                    <i data-lucide="user-plus" class="w-7 h-7"></i>
                </div>
                <div class="text-left">
                    <div class="font-extrabold text-xl text-white tracking-wider">PPDB SMK 2026</div>
                    <div class="text-xs font-semibold text-cyan-400">Pendaftaran Akun Calon Siswa</div>
                </div>
            </a>
            <h1 class="text-2xl font-bold text-white tracking-tight">Buat Akun Pendaftar</h1>
            <p class="text-sm text-slate-400 mt-1">Langkah awal untuk memulai proses pendaftaran siswa baru</p>
        </div>

        <!-- Glass Card Form -->
        <div class="glass-card rounded-2xl p-6 sm:p-8 backdrop-blur-2xl">
            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Nama Lengkap Siswa <span class="text-rose-400">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            placeholder="Contoh: Budi Pratama"
                            class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm transition-all focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="username" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                            Username Unik <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="at-sign" class="w-4 h-4"></i>
                            </div>
                            <input type="text" id="username" name="username" value="{{ old('username') }}" required
                                placeholder="budipratama"
                                class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm transition-all focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500 font-mono">
                        </div>
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                            No. WhatsApp / HP <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="phone" class="w-4 h-4"></i>
                            </div>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                                placeholder="081234567890"
                                class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm transition-all focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                        </div>
                    </div>
                </div>

                <div>
                    <label for="email" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Alamat Email Aktif <span class="text-rose-400">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            placeholder="budi@email.com"
                            class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm transition-all focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                            Kata Sandi <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input type="password" id="password" name="password" required
                                placeholder="Min. 6 karakter"
                                class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm transition-all focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                        </div>
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                            Ulangi Sandi <span class="text-rose-400">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="check-check" class="w-4 h-4"></i>
                            </div>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                placeholder="Ulangi sandi"
                                class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm transition-all focus:border-cyan-500 focus:ring-1 focus:ring-cyan-500">
                        </div>
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-500 hover:to-indigo-500 text-white font-semibold text-sm shadow-lg shadow-cyan-600/30 hover:shadow-cyan-600/50 transition-all flex items-center justify-center space-x-2">
                        <span>Buat Akun & Dapatkan Nomor Registrasi</span>
                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                    </button>
                </div>
            </form>

            <div class="mt-6 pt-6 border-t border-white/10 text-center">
                <p class="text-xs text-slate-400">
                    Sudah memiliki akun?
                    <a href="{{ route('login') }}" class="text-cyan-400 hover:text-cyan-300 font-semibold underline underline-offset-4 ml-1">
                        Masuk di Sini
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
@endsection
