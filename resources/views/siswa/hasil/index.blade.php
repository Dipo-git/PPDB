@extends('layouts.siswa')

@section('title', 'Hasil Seleksi PPDB')
@section('header_title', 'Pengumuman Hasil Seleksi PPDB')

@section('siswa_content')
<div class="max-w-3xl mx-auto space-y-6">

    @php
        $hasil = $seleksi?->hasil ?? 'menunggu';
    @endphp

    @if($hasil === 'lulus')
        <!-- LULUS STATE BANNER -->
        <div class="glass-card rounded-3xl p-8 border border-emerald-500/40 bg-gradient-to-br from-emerald-950/40 via-slate-900/60 to-cyan-950/40 text-center relative overflow-hidden shadow-2xl">
            <div class="w-16 h-16 rounded-2xl bg-emerald-500/20 text-emerald-400 mx-auto flex items-center justify-center mb-4 border border-emerald-500/30">
                <i data-lucide="party-popper" class="w-8 h-8"></i>
            </div>

            <div class="inline-flex px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 mb-3">
                Keputusan Resmi Panitia
            </div>

            <h1 class="text-3xl font-black text-white tracking-tight">SELAMAT! ANDA DINYATAKAN LULUS</h1>
            <p class="text-sm text-slate-300 mt-2 max-w-xl mx-auto">
                Berdasarkan hasil rapat pleno panitia PPDB, Anda diterima sebagai Calon Peserta Didik Baru pada kompetensi keahlian:
            </p>

            <div class="my-6 p-4 rounded-2xl bg-white/5 border border-white/10 max-w-md mx-auto">
                <div class="font-extrabold text-lg text-cyan-400">{{ $pendaftaran->jurusan?->nama }}</div>
                <div class="text-xs text-slate-400 mt-0.5">Program Keahlian {{ $pendaftaran->jurusan?->kode }}</div>
            </div>

            <a href="{{ route('siswa.daftar-ulang.index') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl bg-gradient-to-r from-emerald-600 to-cyan-600 hover:from-emerald-500 hover:to-cyan-500 text-white font-bold text-sm shadow-xl shadow-emerald-600/30 transition-all">
                <span>Lanjutkan Konfirmasi Daftar Ulang</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

    @elseif($hasil === 'tidak_lulus')
        <!-- TIDAK LULUS STATE BANNER -->
        <div class="glass-card rounded-3xl p-8 border border-rose-500/40 bg-gradient-to-br from-rose-950/40 via-slate-900/60 to-slate-950/40 text-center relative overflow-hidden shadow-2xl">
            <div class="w-16 h-16 rounded-2xl bg-rose-500/20 text-rose-400 mx-auto flex items-center justify-center mb-4 border border-rose-500/30">
                <i data-lucide="frown" class="w-8 h-8"></i>
            </div>

            <h1 class="text-2xl font-bold text-white tracking-tight">Mohon Maaf, Anda Belum Lulus</h1>
            <p class="text-sm text-slate-300 mt-2 max-w-lg mx-auto">
                Terima kasih atas partisipasi Anda dalam seleksi PPDB tahun ini. Nilai akumulasi Anda belum memenuhi batas kuota penerimaan pada jurusan yang dipilih.
            </p>
        </div>

    @else
        <!-- MENUNGGU STATE BANNER -->
        <div class="glass-card rounded-3xl p-8 border border-amber-500/30 bg-gradient-to-br from-amber-950/30 via-slate-900/60 to-slate-950/40 text-center relative overflow-hidden shadow-2xl">
            <div class="w-16 h-16 rounded-2xl bg-amber-500/20 text-amber-400 mx-auto flex items-center justify-center mb-4 border border-amber-500/30">
                <i data-lucide="clock" class="w-8 h-8"></i>
            </div>

            <h1 class="text-2xl font-bold text-white tracking-tight">Hasil Seleksi Sedang Dalam Proses</h1>
            <p class="text-sm text-slate-300 mt-2 max-w-lg mx-auto">
                Panitia seleksi saat ini sedang merekapitulasi seluruh nilai tes potensi akademik dan wawancara. Pengumuman resmi akan dipublikasikan sesuai jadwal kalender PPDB.
            </p>
        </div>
    @endif

    <!-- Score Breakdown Card -->
    <div class="glass-card rounded-2xl p-6 border border-white/10 space-y-4">
        <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300 border-b border-white/10 pb-3 flex items-center gap-2">
            <i data-lucide="bar-chart-2" class="w-4 h-4 text-cyan-400"></i>
            <span>Rincian Rekapitulasi Skor Penilaian Seleksi</span>
        </h2>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
            <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                <span class="text-xs text-slate-400 block mb-1">Tes Potensi Akademik (60%)</span>
                <span class="text-2xl font-bold font-mono text-cyan-400">{{ $seleksi?->nilai_akademik ?? '0.00' }}</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                <span class="text-xs text-slate-400 block mb-1">Tes Wawancara / Minat (40%)</span>
                <span class="text-2xl font-bold font-mono text-indigo-400">{{ $seleksi?->nilai_wawancara ?? '0.00' }}</span>
            </div>
            <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                <span class="text-xs text-slate-400 block mb-1">Skor Akhir Akumulasi</span>
                <span class="text-2xl font-bold font-mono text-emerald-400">{{ $seleksi?->nilai_akhir ?? '0.00' }}</span>
            </div>
        </div>

        @if($seleksi?->catatan)
            <div class="mt-4 p-3 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300">
                <strong class="text-cyan-400">Catatan Dewan Penguji:</strong> {{ $seleksi->catatan }}
            </div>
        @endif
    </div>
</div>
@endsection
