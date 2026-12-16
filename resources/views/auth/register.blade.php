@extends('layouts.app')

@section('title', 'Pendaftaran Akun Calon Siswa')

@section('content')
<div class="min-h-screen flex flex-col items-center justify-center p-4 sm:p-6 py-12">
    
    <!-- Top Branding Line (Sesuai Frame Figma Registrasi Calon Siswa 104:9110) -->
    <div class="text-center mb-8">
        <a href="{{ route('landing') }}" class="inline-flex items-center space-x-3 mb-4 group">
            <div class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-white shadow-lg shadow-indigo-500/25 group-hover:scale-105 transition-transform">
                <i data-lucide="user-plus" class="w-6 h-6"></i>
            </div>
            <div class="text-left">
                <div class="font-extrabold text-xl text-slate-900 tracking-tight">PPDB Online</div>
                <div class="text-xs font-semibold text-indigo-600">SMK Pusat Keunggulan</div>
            </div>
        </a>
        <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
            Pendaftaran Akun Baru
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-md mx-auto leading-relaxed">
            Daftarkan akun calon siswa untuk mengisi formulir pendaftaran, memilih jurusan keahlian, dan mengunggah dokumen.
        </p>
    </div>

    <!-- Centered Glass Card Form -->
    <div class="w-full max-w-xl">
        <div class="glass-card bg-white/85 backdrop-blur-2xl border border-indigo-100/90 rounded-3xl p-6 sm:p-8 shadow-[0_12px_40px_-8px_rgba(79,70,229,0.08)]">
            
            <form action="{{ route('register.post') }}" method="POST" class="space-y-4">
                @csrf

                <!-- Nama Lengkap -->
                <div>
                    <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Nama Lengkap Siswa <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="user" class="w-4 h-4"></i>
                        </div>
                        <input type="text" id="name" name="name" value="{{ old('name') }}" required
                            placeholder="Contoh: Ahmad Fauzan"
                            class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm @error('name') border-rose-400 @enderror">
                    </div>
                    @error('name')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Username & WhatsApp Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="username" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Username Unik <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="at-sign" class="w-4 h-4"></i>
                            </div>
                            <input type="text" id="username" name="username" value="{{ old('username') }}" required
                                placeholder="ahmadfauzan"
                                class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm font-mono @error('username') border-rose-400 @enderror">
                        </div>
                        @error('username')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="phone" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            No. WhatsApp / HP <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="phone" class="w-4 h-4"></i>
                            </div>
                            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required
                                placeholder="081234567890"
                                class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm @error('phone') border-rose-400 @enderror">
                        </div>
                        @error('phone')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Email -->
                <div>
                    <label for="email" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Alamat Email Aktif <span class="text-rose-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                            <i data-lucide="mail" class="w-4 h-4"></i>
                        </div>
                        <input type="email" id="email" name="email" value="{{ old('email') }}" required
                            placeholder="ahmad@contoh.com"
                            class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm @error('email') border-rose-400 @enderror">
                    </div>
                    @error('email')
                        <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password & Confirmation Grid -->
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Kata Sandi <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="lock" class="w-4 h-4"></i>
                            </div>
                            <input type="password" id="password" name="password" required
                                placeholder="Min. 6 karakter"
                                class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm @error('password') border-rose-400 @enderror">
                        </div>
                        @error('password')
                            <p class="mt-1 text-xs text-rose-600 font-medium">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                            Ulangi Sandi <span class="text-rose-500">*</span>
                        </label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                                <i data-lucide="check" class="w-4 h-4"></i>
                            </div>
                            <input type="password" id="password_confirmation" name="password_confirmation" required
                                placeholder="Konfirmasi kata sandi"
                                class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm">
                        </div>
                    </div>
                </div>

                <!-- Terms notice -->
                <div class="pt-2">
                    <p class="text-[11px] text-slate-500 leading-relaxed">
                        Dengan menekan tombol pendaftaran di bawah, Anda menyatakan bahwa data yang diisikan adalah benar dan dapat dipertanggungjawabkan sesuai tata tertib panitia PPDB.
                    </p>
                </div>

                <!-- Submit Button -->
                <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-500 hover:to-violet-500 text-white font-bold text-sm shadow-lg shadow-indigo-600/25 hover:shadow-indigo-600/35 transition-all flex items-center justify-center space-x-2 cursor-pointer mt-3">
                    <span>Daftar Akun Calon Siswa</span>
                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                </button>
            </form>
        </div>

        <!-- Links to Login -->
        <div class="mt-6 text-center space-y-2">
            <p class="text-xs text-slate-600">
                Sudah memiliki akun pendaftaran?
                <a href="{{ route('login') }}" class="text-indigo-600 hover:text-indigo-700 font-bold underline underline-offset-4 ml-1">
                    Masuk ke Akun
                </a>
            </p>
        </div>
    </div>
</div>
@endsection
