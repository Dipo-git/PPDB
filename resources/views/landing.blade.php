@extends('layouts.app')

@section('title', 'Penerimaan Peserta Didik Baru 2026')

@section('content')
<!-- Navigation Bar -->
<nav class="sticky top-0 z-40 glass-card border-b border-indigo-100/80 bg-white/70 backdrop-blur-xl">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-20">
            <div class="flex items-center space-x-3">
                <div class="w-11 h-11 rounded-2xl bg-gradient-to-tr from-indigo-600 to-indigo-700 flex items-center justify-center text-white shadow-lg shadow-indigo-600/25">
                    <i data-lucide="graduation-cap" class="w-6 h-6"></i>
                </div>
                <div>
                    <span class="font-extrabold text-lg text-slate-900 tracking-tight">SMK UNGGULAN</span>
                    <span class="block text-[11px] font-bold text-indigo-600">PPDB TAHUN AJARAN 2026/2027</span>
                </div>
            </div>

            <!-- Desktop Menu -->
            <div class="hidden md:flex items-center space-x-8 text-sm font-semibold text-slate-600">
                <a href="#tentang" class="hover:text-indigo-600 transition-colors">Tentang</a>
                <a href="#jurusan" class="hover:text-indigo-600 transition-colors">Jurusan</a>
                <a href="#alur" class="hover:text-indigo-600 transition-colors">Alur PPDB</a>
                <a href="#syarat" class="hover:text-indigo-600 transition-colors">Persyaratan</a>
            </div>

            <div class="flex items-center space-x-3">
                @auth
                    @if(auth()->user()->isAdmin())
                        <a href="{{ route('admin.dashboard') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2 active:scale-95">
                            <i data-lucide="layout-dashboard" class="w-4 h-4"></i>
                            <span>Dashboard Admin</span>
                        </a>
                    @else
                        <a href="{{ route('siswa.dashboard') }}" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-md shadow-indigo-600/20 transition-all flex items-center gap-2 active:scale-95">
                            <i data-lucide="user" class="w-4 h-4"></i>
                            <span>Dashboard Saya</span>
                        </a>
                    @endif
                @else
                    <a href="{{ route('login') }}" class="px-4 py-2 rounded-xl text-slate-700 hover:text-indigo-600 hover:bg-indigo-50/60 border border-slate-200 text-xs font-semibold transition-all">
                        Masuk Portal
                    </a>
                    <a href="{{ route('register') }}" class="px-5 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold shadow-md shadow-indigo-600/20 transition-all active:scale-95">
                        Daftar Baru
                    </a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<!-- Hero Section -->
<section id="tentang" class="relative pt-16 pb-24 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center relative z-10">
        <!-- Badge Pill -->
        <div class="inline-flex items-center px-4 py-1.5 rounded-full text-xs font-semibold glass-card border border-indigo-200 text-indigo-700 mb-8 backdrop-blur-md shadow-sm gap-2">
            <span class="w-2 h-2 rounded-full bg-indigo-600 animate-pulse"></span>
            <span>Pendaftaran Gelombang 1 Dibuka Hingga 30 Juni 2026</span>
        </div>

        <h1 class="text-4xl sm:text-6xl font-extrabold text-slate-900 tracking-tight leading-[1.15] max-w-4xl mx-auto">
            Raih Masa Depan Digital di <br>
            <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 via-indigo-700 to-indigo-900">
                SMK Pusat Keunggulan
            </span>
        </h1>

        <p class="mt-6 text-base sm:text-lg text-slate-600 max-w-2xl mx-auto font-normal leading-relaxed">
            Sistem Penerimaan Peserta Didik Baru (PPDB) terintegrasi berbasis teknologi modern. Proses seleksi transparan, akuntabel, dan ramah pengguna bagi seluruh calon peserta didik.
        </p>

        <!-- CTA Buttons -->
        <div class="mt-10 flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="{{ route('register') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-lg shadow-indigo-600/25 transition-all flex items-center justify-center space-x-2 active:scale-95">
                <span>Daftar Sekarang (Gratis Akun)</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
            <a href="{{ route('login') }}" class="w-full sm:w-auto px-8 py-3.5 rounded-xl glass-card text-slate-700 hover:text-slate-900 hover:bg-white font-semibold text-sm transition-all border border-indigo-100 flex items-center justify-center space-x-2 shadow-sm">
                <i data-lucide="log-in" class="w-4 h-4 text-indigo-600"></i>
                <span>Login Calon Siswa</span>
            </a>
        </div>

        <!-- Live Statistics Counter -->
        <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4 max-w-4xl mx-auto">
            <div class="glass-card rounded-2xl p-5 border border-indigo-100/70 shadow-sm">
                <div class="text-3xl font-extrabold text-indigo-600">{{ $totalPendaftar }}</div>
                <div class="text-xs text-slate-500 mt-1 font-semibold">Pendaftar Terdaftar</div>
            </div>
            <div class="glass-card rounded-2xl p-5 border border-indigo-100/70 shadow-sm">
                <div class="text-3xl font-extrabold text-slate-900">{{ $totalKuota }}</div>
                <div class="text-xs text-slate-500 mt-1 font-semibold">Total Kuota Tersedia</div>
            </div>
            <div class="glass-card rounded-2xl p-5 border border-indigo-100/70 shadow-sm">
                <div class="text-3xl font-extrabold text-indigo-600">{{ $jurusan->count() }}</div>
                <div class="text-xs text-slate-500 mt-1 font-semibold">Konsentrasi Keahlian</div>
            </div>
            <div class="glass-card rounded-2xl p-5 border border-indigo-100/70 shadow-sm">
                <div class="text-3xl font-extrabold text-emerald-600">Akreditasi A</div>
                <div class="text-xs text-slate-500 mt-1 font-semibold">Standar Industri</div>
            </div>
        </div>
    </div>
</section>

<!-- Jurusan Section -->
<section id="jurusan" class="py-20 relative">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <div class="text-xs font-bold uppercase tracking-wider text-indigo-600 mb-2">Program Keahlian</div>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Pilihan Jurusan Masa Depan</h2>
            <p class="text-sm text-slate-500 mt-2">Kurikulum berbasis standar industri global dengan fasilitas laboratorium modern</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($jurusan as $j)
                <div class="glass-card glass-card-hover rounded-2xl p-6 border border-indigo-100/80 flex flex-col justify-between shadow-sm">
                    <div>
                        <div class="flex items-center justify-between mb-4">
                            <span class="px-2.5 py-1 rounded-lg bg-indigo-50 text-indigo-700 font-mono font-bold text-xs border border-indigo-100">
                                {{ $j->kode }}
                            </span>
                            <span class="text-xs text-slate-500 flex items-center gap-1 font-medium">
                                <i data-lucide="users" class="w-3.5 h-3.5 text-indigo-500"></i>
                                Kuota: {{ $j->kuota }}
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-slate-900 mb-2">{{ $j->nama }}</h3>
                        <p class="text-xs text-slate-500 leading-relaxed mb-6 line-clamp-3">{{ $j->deskripsi }}</p>
                    </div>

                    <a href="{{ route('register') }}" class="w-full py-2.5 rounded-xl bg-slate-50 hover:bg-indigo-50 text-slate-700 hover:text-indigo-600 border border-slate-200 hover:border-indigo-200 text-xs font-semibold text-center transition-all flex items-center justify-center gap-1.5">
                        <span>Pilih Jurusan Ini</span>
                        <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                    </a>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- Alur PPDB Section -->
<section id="alur" class="py-20 relative bg-white/40 border-y border-indigo-100/60 backdrop-blur-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-3xl mx-auto mb-14">
            <div class="text-xs font-bold uppercase tracking-wider text-indigo-600 mb-2">Tahapan Pendaftaran</div>
            <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Alur Penerimaan Peserta Didik</h2>
            <p class="text-sm text-slate-500 mt-2">Panduan langkah demi langkah proses seleksi mulai dari registrasi hingga daftar ulang</p>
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
                <div class="glass-card rounded-2xl p-5 border border-indigo-100/70 text-left relative overflow-hidden shadow-sm">
                    <div class="text-2xl font-black text-indigo-200 mb-2 font-mono">{{ $s['no'] }}</div>
                    <h4 class="text-sm font-bold text-slate-900 mb-1.5">{{ $s['title'] }}</h4>
                    <p class="text-[12px] text-slate-500 leading-snug">{{ $s['desc'] }}</p>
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
                <div class="text-xs font-bold uppercase tracking-wider text-indigo-600 mb-2">Dokumen Administrasi</div>
                <h2 class="text-3xl font-extrabold text-slate-900 tracking-tight">Persyaratan Pendaftaran</h2>
                <p class="text-sm text-slate-500 mt-2 leading-relaxed">
                    Siapkan dokumen dalam bentuk digital (scan PDF/JPG, maksimal ukuran 2MB per file) sebelum mengisi formulir:
                </p>

                <div class="mt-6 space-y-3">
                    <div class="flex items-start space-x-3 glass-card p-3.5 rounded-xl border border-indigo-100/70 shadow-sm">
                        <div class="p-2 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-slate-900">Kartu Keluarga (KK) & Akta Kelahiran</div>
                            <div class="text-xs text-slate-500">Scan dokumen asli dengan tulisan terbaca jelas.</div>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3 glass-card p-3.5 rounded-xl border border-indigo-100/70 shadow-sm">
                        <div class="p-2 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-slate-900">Ijazah / Surat Keterangan Lulus (SKL)</div>
                            <div class="text-xs text-slate-500">Dari sekolah asal SMP/MTs yang dilegalisir.</div>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3 glass-card p-3.5 rounded-xl border border-indigo-100/70 shadow-sm">
                        <div class="p-2 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-slate-900">Buku Rapor Semester 1 s.d. 5</div>
                            <div class="text-xs text-slate-500">Nilai mata pelajaran Matematika, Bahasa Indonesia, & IPA.</div>
                        </div>
                    </div>
                    <div class="flex items-start space-x-3 glass-card p-3.5 rounded-xl border border-indigo-100/70 shadow-sm">
                        <div class="p-2 rounded-lg bg-emerald-50 text-emerald-600 border border-emerald-100 shrink-0">
                            <i data-lucide="check" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="text-sm font-bold text-slate-900">Pas Foto Berwarna (Latar Merah / Biru)</div>
                            <div class="text-xs text-slate-500">Format gambar 3x4 formal mengenakan seragam sekolah.</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Callout Card -->
            <div class="glass-card rounded-3xl p-8 border border-indigo-100 shadow-xl bg-gradient-to-br from-indigo-50/80 via-white to-purple-50/50 relative overflow-hidden">
                <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center mb-6 shadow-md shadow-indigo-600/25">
                    <i data-lucide="sparkles" class="w-6 h-6"></i>
                </div>

                <h3 class="text-2xl font-extrabold text-slate-900">Sudah Siap Mendaftar?</h3>
                <p class="text-sm text-slate-600 mt-2 leading-relaxed">
                    Jangan lewatkan kesempatan menjadi bagian dari lulusan terampil bersertifikasi internasional. Kuota pendaftaran terbatas untuk masing-masing keahlian.
                </p>

                <div class="mt-8">
                    <a href="{{ route('register') }}" class="block text-center py-3.5 px-6 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-semibold text-sm shadow-lg shadow-indigo-600/25 transition-all active:scale-95">
                        Daftar Akun Calon Siswa Sekarang
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Footer -->
<footer class="glass-card border-t border-indigo-100/80 bg-white/60 py-10">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center text-xs text-slate-500 space-y-2">
        <p class="font-semibold text-slate-700">© 2026 PPDB Online SMK Unggulan. Seluruh Hak Cipta Dilindungi.</p>
        <p>Sistem Penerimaan Peserta Didik Baru Terintegrasi Berbasis Web.</p>
    </div>
</footer>
@endsection

