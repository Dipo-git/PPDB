@extends('layouts.app')

@section('title', 'Penerimaan Peserta Didik Baru 2026')

@section('content')
<!-- Navigation Bar -->
<nav class="sticky top-0 z-40 glass-card border-b border-white/10 bg-[#0B0F19]/60 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <div class="flex items-center space-x-3">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-indigo-600 to-cyan-500 flex items-center justify-center text-white shadow-lg shadow-indigo-500/25">
                    <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="font-extrabold text-lg text-white tracking-wide">SMK UNGGULAN</span>
                    <span class="block text-[11px] font-semibold text-cyan-400">PPDB TAHUN AJARAN 2026/2027</span>
                </div>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8 text-sm font-medium text-slate-300">
                <a href="#tentang" class="hover:text-white transition-colors">Tentang</a>
                <a href="#jurusan" class="hover:text-white transition-colors">Jurusan</a>
                <a href="#alur" class="hover:text-white transition-colors">Alur PPDB</a>
                <a href="#syarat" class="hover:text-white transition-colors">Persyaratan</a>
            </div>

            <div class="flex items-center space-x-3">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 text-white text-xs font-semibold shadow-lg shadow-indigo-600/30 hover:shadow-indigo-600/50 transition-all flex items-center gap-2">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            <span>Dashboard Admin</span>
                        </a>
                    @else
                        <a href="{{ route('siswa.dashboard') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-600 to-indigo-600 text-white text-xs font-semibold shadow-lg shadow-cyan-600/30 hover:shadow-cyan-600/50 transition-all flex items-center gap-2">
                            <i data-lucide="user" class="w-4 h-4"></i>
                            <span>Dashboard Saya</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-slate-300 hover:text-white hover:bg-white/5 border border-white/10 text-xs font-medium transition-all">
                        Masuk Portal
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white text-xs font-semibold shadow-lg shadow-indigo-600/25 transition-all">
                        Daftar Baru
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section class="relative pt-20 pb-28 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <!-- Badge Pill -->
        <div class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-medium glass-card border border-cyan-500/30 text-cyan-300 mb-8 backdrop-blur-md shadow-lg shadow-cyan-500/10 gap-2">
            <span class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></span>
            <span>Pendaftaran Gelombang 1 Dibuka Hingga 30 Juni 2026</span>
        </div>

        <h1 class="text-4xl sm:text-6xl font-extrabold text-white tracking-tight leading-[1.15] max-w-4xl mx-auto">
            Raih Masa Depan Digital di <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-400 via-cyan-400 to-emerald-400">
                SMK Pusat Keunggulan
            </span>
        </h1>

        <p class="mt-6 text-base sm:text-lg text-slate-300 max-w-2xl mx-auto font-normal leading-relaxed">
            Sistem Penerimaan Peserta Didik Baru (PPDB) terintegrasi berbasis teknologi modern. Proses seleksi transparan, akuntabel, dan ramah pengguna bagi seluruh calon peserta didik.
        </p>

        <!-- CTA Buttons -->
        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white font-semibold text-sm shadow-xl shadow-indigo-600/30 hover:shadow-indigo-600/50 transition-all flex items-center justify-center space-x-2">
                <span>Daftar Sekarang (Gratis Akun)</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
            <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-xl glass-card text-slate-200 hover:text-white hover:bg-white/10 font-semibold text-sm transition-all border border-white/15 flex items-center justify-center space-x-2">
                <i data-lucide="log-in" class="w-4 h-4 text-cyan-400"></i>
                <span>Login Peserta Terdaftar</span>
            </a>
        </div>

        <!-- Live Statistics Counter -->
        <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto">
            <div class="glass-card rounded-2xl p-5 border border-white/10">
                <div class="text-3xl font-extrabold text-transparent bg-clip-text bg-gradient-to-r from-cyan-400 to-indigo-400">{{ $totalPendaftar }}</div>
                <div class="text-xs text-slate-400 mt-1 font-medium">Pendaftar Terdaftar</div>
            </div>
            <div class="glass-card rounded-2xl p-5 border border-white/10">
                <div class="text-3xl font-extrabold text-indigo-400">{{ $totalKuota }}</div>
                <div class="text-xs text-slate-400 mt-1 font-medium">Total Kuota Tersedia</div>
            </div>
            <div class="glass-card rounded-2xl p-5 border border-white/10">
                <div class="text-3xl font-extrabold text-cyan-400">{{ $jurusan->count() }}</div>
                <div class="text-xs text-slate-400 mt-1 font-medium">Konsentrasi Keahlian</div>
            </div>
            <div class="glass-card rounded-2xl p-5 border border-white/10">
                <div class="text-3xl font-extrabold text-emerald-400">Akreditasi A</div>
                <div class="text-xs text-slate-400 mt-1 font-medium">Standar Industri</div>
            </div>
        </div>
    </div>
</section>

<!-- Jurusan Section -->
<section id="jurusan" class="py-20 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <div class="text-xs font-bold uppercase tracking-wider text-cyan-400 mb-2">Program Keahlian</div>
            <h2 class="text-3xl font-bold text-white tracking-tight">Pilihan Jurusan Masa Depan</h2>
            <p class="text-sm text-slate-400 mt-3">Kurikulum berbasis standar industri global dengan fasilitas laboratorium modern</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($jurusan as $j)
                <div class="glass-card glass-card-hover rounded-2xl p-6 border border-white/10 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-3 py-1 rounded-lg bg-indigo-600/30 text-indigo-300 font-mono font-bold text-xs border border-indigo-500/30">
                                {{ $j->kode }}
                            </span>
                            <span class="text-xs text-slate-400 flex items-center gap-1 font-medium">
                                <i data-lucide="users" class="w-3.5 h-3.5 text-cyan-400"></i>
                                Kuota: {{ $j->kuota }}
                            </span>
                        </div>
                        <h3 class="text-lg font-bold text-white mb-2">{{ $j->nama }}</h3>
                        <p class="text-xs text-slate-400 leading-relaxed mb-6">{{ $j->deskripsi }}</p>
                    </div>

                    <a href="{{ route('register') }}" class="w-full py-2.5 rounded-xl bg-white/5 hover:bg-white/10 text-slate-300 hover:text-white border border-white/10 text-xs font-semibold text-center transition-all flex items-center justify-center gap-1.5">
                        <span>Pilih Jurusan Ini</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Alur PPDB Section -->
<section id="alur" class="py-20 bg-black/20 border-y border-white/5 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <div class="text-xs font-bold uppercase tracking-wider text-indigo-400 mb-2">Tahapan Pendaftaran</div>
            <h2 class="text-3xl font-bold text-white tracking-tight">Alur Penerimaan Peserta Didik</h2>
            <p class="text-sm text-slate-400 mt-3">Panduan langkah demi langkah proses seleksi mulai dari registrasi hingga daftar ulang</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 lg:grid-cols-6 gap-4">
            @php
                $steps = [
                    ['no' => '01', 'title' => 'Buat Akun', 'desc' => 'Daftar akun siswa dengan email & nomor WhatsApp aktif.'],
                    ['no' => '02', 'title' => 'Isi Formulir', 'desc' => 'Lengkapi data diri, nilai rapor, dan pilih jurusan.'],
                    ['no' => '03', 'title' => 'Unggah Berkas', 'desc' => 'Upload scan KK, Akta, Ijazah/SKL, dan pas foto.'],
                    ['no' => '04', 'title' => 'Biaya Pendaftaran', 'desc' => 'Konfirmasi transfer biaya tes seleksi Rp 150.000.'],
                    ['no' => '05', 'title' => 'Ujian Seleksi', 'desc' => 'Cetak kartu peserta & ikuti tes potensi akademik.'],
                    ['no' => '06', 'title' => 'Daftar Ulang', 'desc' => 'Pengumuman kelulusan dan konfirmasi penerimaan.'],
                ];
            @endphp

            @foreach($steps as $s)
                <div class="glass-card rounded-2xl p-5 border border-white/10 text-left relative overflow-hidden">
                    <div class="text-2xl font-black text-indigo-500/30 mb-2 font-mono">{{ $s['no'] }}</div>
                    <h4 class="text-sm font-bold text-white mb-1.5">{{ $s['title'] }}</h4>
                    <p class="text-[12px] text-slate-400 leading-snug">{{ $s['desc'] }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Persyaratan Berkas Section -->
<section id="syarat" class="py-20 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
            <div>
                <div class="text-xs font-bold uppercase tracking-wider text-cyan-400 mb-2">Dokumen Administrasi</div>
                <h2 class="text-3xl font-bold text-white tracking-tight">Persyaratan Pendaftaran</h2>
                <p class="text-sm text-slate-400 mt-3 leading-relaxed">
                    Siapkan dokumen dalam bentuk digital (scan PDF/JPG, maksimal ukuran 2MB per file) sebelum mengisi formulir:
                </p>

                <div class="mt-6 space-y-3">
                    <div class="flex items-start space-x-3 glass-card p-3 rounded-xl border border-white/10">
                        <div class="p-2 rounded-lg bg-emerald-500/20 text-emerald-400 shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white">Kartu Keluarga (KK) & Akta Kelahiran</div>
                            <div class="text-xs text-slate-400">Scan dokumen asli dengan tulisan terbaca jelas.</div>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3 glass-card p-3 rounded-xl border border-white/10">
                        <div class="p-2 rounded-lg bg-emerald-500/20 text-emerald-400 shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white">Ijazah / Surat Keterangan Lulus (SKL)</div>
                            <div class="text-xs text-slate-400">Dari sekolah asal SMP/MTs yang dilegalisir.</div>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3 glass-card p-3 rounded-xl border border-white/10">
                        <div class="p-2 rounded-lg bg-emerald-500/20 text-emerald-400 shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white">Buku Rapor Semester 1 s.d. 5</div>
                            <div class="text-xs text-slate-400">Nilai mata pelajaran Matematika, Bahasa Indonesia, & IPA.</div>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3 glass-card p-3 rounded-xl border border-white/10">
                        <div class="p-2 rounded-lg bg-emerald-500/20 text-emerald-400 shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white">Pas Foto Berwarna (Latar Merah / Biru)</div>
                            <div class="text-xs text-slate-400">Format gambar 3x4 formal mengenakan seragam sekolah.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Callout Card -->
            <div class="glass-card rounded-3xl p-8 border border-indigo-500/30 bg-gradient-to-br from-indigo-950/40 to-slate-900/60 relative overflow-hidden">
                <div class="absolute -right-10 -bottom-10 w-48 h-48 bg-cyan-500/20 rounded-full blur-3xl pointer-events-none"></div>

                <div class="inline-flex p-3 rounded-2xl bg-indigo-600/30 text-indigo-400 mb-6 border border-indigo-500/30">
                    <i data-lucide="sparkles" class="w-8 h-8"></i>
                </div>

                <h3 class="text-2xl font-bold text-white">Sudah Siap Mendaftar?</h3>
                <p class="text-sm text-slate-300 mt-2 leading-relaxed">
                    Jangan lewatkan kesempatan menjadi bagian dari lulusan terampil bersertifikasi internasional. Kuota pendaftaran terbatas untuk masing-masing keahlian.
                </p>

                <div class="mt-8">
                    <a href="{{ route('register') }}" class="block text-center py-3.5 px-6 rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 hover:from-indigo-500 hover:to-cyan-500 text-white font-semibold text-sm shadow-xl shadow-indigo-600/30 transition-all">
                        Daftar Akun Siswa Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="glass-card border-t border-white/10 bg-[#0B0F19]/80 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500 space-y-2">
        <p class="font-medium text-slate-400">© 2026 PPDB Online SMK Unggulan. Seluruh Hak Cipta Dilindungi.</p>
        <p>Dibangun untuk implementasi tugas Pemrograman 2 dengan Laravel 12 + Tailwind CSS + MySQL.</p>
    </div>
</footer>
@endsection
