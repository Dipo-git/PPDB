@extends('layouts.siswa')

@section('title', 'Dashboard Calon Siswa')
@section('header_title', 'Dashboard Calon Siswa')

@section('siswa_content')
<!-- Welcome Banner -->
<div class="glass-card rounded-3xl p-6 sm:p-8 border border-white/10 bg-gradient-to-r from-indigo-950/40 via-slate-900/40 to-cyan-950/30 relative overflow-hidden">
    <div class="absolute -right-12 -top-12 w-64 h-64 bg-cyan-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
        <div>
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold bg-cyan-500/15 text-cyan-300 border border-cyan-500/30 mb-3 gap-1.5">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-cyan-400"></i>
                <span>Tahun Ajaran 2026 / 2027</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">
                Halo, {{ $user->name }}! 👋
            </h1>
            <p class="text-xs sm:text-sm text-slate-300 mt-1 max-w-xl leading-relaxed">
                Pantau progres tahapan PPDB Anda secara berkala melalui timeline di bawah ini. Pastikan seluruh berkas dan pembayaran diselesaikan sebelum batas waktu seleksi.
            </p>
        </div>

        <div class="shrink-0 flex items-center gap-3">
            <a href="{{ route('siswa.pendaftaran.form') }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-500 hover:to-indigo-500 text-white text-xs font-semibold shadow-lg shadow-cyan-600/30 transition-all flex items-center gap-2">
                <i data-lucide="edit-3" class="w-4 h-4"></i>
                <span>{{ $pendaftaran?->nik ? 'Edit Formulir' : 'Lengkapi Formulir' }}</span>
            </a>
        </div>
    </div>

    <!-- Stepper Progress Bar -->
    <div class="mt-8 pt-6 border-t border-white/10">
        <div class="flex items-center justify-between text-xs mb-2">
            <span class="font-semibold text-slate-300 flex items-center gap-1.5">
                <i data-lucide="trending-up" class="w-4 h-4 text-cyan-400"></i>
                Progres Tahapan Pendaftaran:
            </span>
            <span class="font-mono font-bold text-cyan-400 text-sm">{{ min(100, $progress) }}% Selesai</span>
        </div>
        <div class="w-full h-3 rounded-full bg-slate-800/80 p-0.5 overflow-hidden border border-white/10">
            <div class="h-full rounded-full bg-gradient-to-r from-cyan-500 via-indigo-500 to-emerald-400 transition-all duration-700 shadow-sm" style="width: {{ min(100, $progress) }}%"></div>
        </div>
    </div>
</div>

<!-- Process Status Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6">

    <!-- Card 1: Biodata Pendaftaran -->
    <div class="glass-card glass-card-hover rounded-2xl p-6 border border-white/10 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center">
                    <i data-lucide="file-text" class="w-5 h-5"></i>
                </div>
                <x-badge-status :status="$pendaftaran?->status_pendaftaran ?? 'draft'" />
            </div>
            <h3 class="font-bold text-white text-base">1. Formulir Pendaftaran</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                Jurusan: <strong class="text-slate-200">{{ $pendaftaran?->jurusan?->nama ?? 'Belum Dipilih' }}</strong><br>
                Jalur: <span class="capitalize text-slate-200">{{ $pendaftaran?->jalur ?? 'Reguler' }}</span>
            </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/10">
            <a href="{{ route('siswa.pendaftaran.form') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 flex items-center gap-1">
                <span>{{ $pendaftaran?->nik ? 'Lihat / Perbarui Biodata' : 'Isi Formulir Sekarang' }}</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>

    <!-- Card 2: Berkas Persyaratan -->
    <div class="glass-card glass-card-hover rounded-2xl p-6 border border-white/10 flex flex-col justify-between">
        @php
            $uploadedCount = $pendaftaran?->berkas()->count() ?? 0;
            $validCount = $pendaftaran?->berkas()->where('status_verifikasi', 'valid')->count() ?? 0;
        @endphp
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-cyan-500/20 text-cyan-400 flex items-center justify-center">
                    <i data-lucide="folder-up" class="w-5 h-5"></i>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full font-mono font-medium border {{ $uploadedCount >= 5 ? 'bg-emerald-500/20 text-emerald-300 border-emerald-500/30' : 'bg-slate-500/20 text-slate-300 border-slate-500/30' }}">
                    {{ $uploadedCount }} / 5 Terunggah
                </span>
            </div>
            <h3 class="font-bold text-white text-base">2. Berkas Dokumen</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                Status Verifikasi: <strong class="text-emerald-400">{{ $validCount }} Berkas Sah</strong><br>
                KK, Akta, Ijazah, Rapor, Pas Foto.
            </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/10">
            <a href="{{ route('siswa.berkas.index') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 flex items-center gap-1">
                <span>Kelola Dokumen Berkas</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>

    <!-- Card 3: Pembayaran -->
    <div class="glass-card glass-card-hover rounded-2xl p-6 border border-white/10 flex flex-col justify-between">
        @php
            $payStatus = $pendaftaran?->pembayaran?->status ?? 'belum_bayar';
        @endphp
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-purple-500/20 text-purple-400 flex items-center justify-center">
                    <i data-lucide="credit-card" class="w-5 h-5"></i>
                </div>
                <x-badge-status :status="$payStatus" />
            </div>
            <h3 class="font-bold text-white text-base">3. Biaya Pendaftaran</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                Biaya: <strong class="text-slate-200">Rp 150.000</strong><br>
                Metode: <span class="capitalize text-slate-200">{{ str_replace('_', ' ', $pendaftaran?->pembayaran?->metode_pembayaran ?? 'Transfer Bank') }}</span>
            </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/10">
            <a href="{{ route('siswa.pembayaran.index') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 flex items-center gap-1">
                <span>{{ $payStatus === 'belum_bayar' ? 'Upload Bukti Bayar' : 'Lihat Invoice' }}</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>

    <!-- Card 4: Jadwal Ujian -->
    <div class="glass-card glass-card-hover rounded-2xl p-6 border border-white/10 flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-sky-500/20 text-sky-400 flex items-center justify-center">
                    <i data-lucide="calendar" class="w-5 h-5"></i>
                </div>
                <span class="text-xs px-2.5 py-1 rounded-full font-medium border bg-sky-500/20 text-sky-300 border-sky-500/30">
                    {{ $pendaftaran?->seleksi?->status_kehadiran === 'hadir' ? 'Hadir Tes' : 'Ujian Seleksi' }}
                </span>
            </div>
            <h3 class="font-bold text-white text-base">4. Jadwal & Kartu Tes</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                Ruangan: <strong class="text-slate-200">{{ $pendaftaran?->seleksi?->ruangan ?? 'Belum Ditentukan' }}</strong><br>
                Waktu: <span class="text-slate-200">{{ $pendaftaran?->seleksi?->jadwal_ujian ? $pendaftaran->seleksi->jadwal_ujian->format('d M Y, H:i') : 'Menunggu Penetapan' }}</span>
            </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/10">
            <a href="{{ route('siswa.seleksi.kartu') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 flex items-center gap-1">
                <span>Cetak Kartu Peserta</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>

    <!-- Card 5: Pengumuman Kelulusan -->
    <div class="glass-card glass-card-hover rounded-2xl p-6 border border-white/10 flex flex-col justify-between">
        @php
            $hasil = $pendaftaran?->seleksi?->hasil ?? 'menunggu';
        @endphp
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-amber-500/20 text-amber-400 flex items-center justify-center">
                    <i data-lucide="award" class="w-5 h-5"></i>
                </div>
                <x-badge-status :status="$hasil" />
            </div>
            <h3 class="font-bold text-white text-base">5. Hasil Seleksi</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                Nilai Akhir: <strong class="text-slate-200 font-mono">{{ $pendaftaran?->seleksi?->nilai_akhir > 0 ? $pendaftaran->seleksi->nilai_akhir : 'Belum Terbit' }}</strong><br>
                Keputusan: <span class="capitalize text-slate-200 font-semibold">{{ $hasil }}</span>
            </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/10">
            <a href="{{ route('siswa.hasil.index') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 flex items-center gap-1">
                <span>Lihat Surat Keputusan</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>

    <!-- Card 6: Daftar Ulang -->
    <div class="glass-card glass-card-hover rounded-2xl p-6 border border-white/10 flex flex-col justify-between">
        @php
            $duStatus = $pendaftaran?->daftarUlang?->status ?? 'belum';
        @endphp
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-xl bg-emerald-500/20 text-emerald-400 flex items-center justify-center">
                    <i data-lucide="check-check" class="w-5 h-5"></i>
                </div>
                <x-badge-status :status="$duStatus" />
            </div>
            <h3 class="font-bold text-white text-base">6. Daftar Ulang</h3>
            <p class="text-xs text-slate-400 mt-1 leading-relaxed">
                Syarat: Berlaku bagi calon siswa yang dinyatakan <strong class="text-emerald-400">LULUS</strong> seleksi.
            </p>
        </div>
        <div class="mt-6 pt-4 border-t border-white/10">
            <a href="{{ route('siswa.daftar-ulang.index') }}" class="text-xs font-semibold text-cyan-400 hover:text-cyan-300 flex items-center gap-1">
                <span>Konfirmasi Daftar Ulang</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>

</div>
@endsection
