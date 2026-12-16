@extends('layouts.siswa')

@section('title', 'Hasil Seleksi PPDB')
@section('header_title', 'Pengumuman Hasil Seleksi PPDB')

@section('siswa_content')
<div class="max-w-3xl mx-auto space-y-6">

    @php
        $hasil = $seleksi?->hasil ?? 'menunggu';
    @endphp

    @if($hasil === 'lulus')
        <!-- LULUS STATE BANNER (Sesuai Frame Figma Hasil Seleksi Calon Siswa 104:6152) -->
        <div class="glass-card bg-gradient-to-br from-emerald-50 via-white to-teal-50 rounded-3xl p-8 sm:p-10 border border-emerald-200 text-center relative overflow-hidden shadow-lg">
            <div class="w-16 h-16 rounded-3xl bg-emerald-500 text-white mx-auto flex items-center justify-center mb-4 shadow-lg shadow-emerald-500/30">
                <i data-lucide="party-popper" class="w-8 h-8"></i>
            </div>

            <div class="inline-flex px-3.5 py-1 rounded-full text-xs font-bold uppercase tracking-wider bg-emerald-100 text-emerald-800 border border-emerald-200 mb-3">
                Keputusan Resmi Dewan Penguji
            </div>

            <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">
                SELAMAT! ANDA DINYATAKAN LULUS
            </h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-2 max-w-lg mx-auto leading-relaxed">
                Berdasarkan hasil rapat pleno seleksi panitia PPDB 2026/2027, Anda resmi diterima sebagai Calon Peserta Didik Baru pada:
            </p>

            <div class="my-6 p-5 rounded-2xl bg-white border border-emerald-100 max-w-md mx-auto shadow-sm">
                <div class="text-xs font-bold text-slate-400 uppercase tracking-wider">Program Keahlian Diterima</div>
                <div class="font-black text-xl text-indigo-600 mt-0.5">{{ $pendaftaran->jurusan?->nama }}</div>
                <div class="text-xs font-semibold text-slate-500 mt-0.5">Kode Jurusan: {{ $pendaftaran->jurusan?->kode }} &bull; Jalur {{ ucfirst($pendaftaran->jalur) }}</div>
            </div>

            <a href="{{ route('siswa.daftar-ulang.index') }}" class="inline-flex items-center gap-2 px-8 py-3.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-sm shadow-lg shadow-emerald-600/25 transition-all cursor-pointer">
                <span>Lanjutkan Konfirmasi Daftar Ulang</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>

    @elseif($hasil === 'tidak_lulus')
        <!-- TIDAK LULUS STATE BANNER -->
        <div class="glass-card bg-gradient-to-br from-rose-50 via-white to-orange-50 rounded-3xl p-8 sm:p-10 border border-rose-200 text-center relative overflow-hidden shadow-sm">
            <div class="w-16 h-16 rounded-3xl bg-rose-500 text-white mx-auto flex items-center justify-center mb-4 shadow-lg shadow-rose-500/25">
                <i data-lucide="frown" class="w-8 h-8"></i>
            </div>

            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Mohon Maaf, Belum Memenuhi Kuota</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-2 max-w-md mx-auto leading-relaxed">
                Terima kasih atas partisipasi dan perjuangan Anda dalam seleksi PPDB tahun ini. Nilai akumulasi Anda belum dapat dialokasikan pada kuota jurusan yang dipilih.
            </p>
        </div>

    @else
        <!-- MENUNGGU STATE BANNER -->
        <div class="glass-card bg-gradient-to-br from-amber-50 via-white to-yellow-50 rounded-3xl p-8 sm:p-10 border border-amber-200 text-center relative overflow-hidden shadow-sm">
            <div class="w-16 h-16 rounded-3xl bg-amber-500 text-white mx-auto flex items-center justify-center mb-4 shadow-lg shadow-amber-500/25">
                <i data-lucide="clock" class="w-8 h-8"></i>
            </div>

            <h1 class="text-2xl font-black text-slate-900 tracking-tight">Hasil Seleksi Sedang Dalam Proses Pleno</h1>
            <p class="text-xs sm:text-sm text-slate-600 mt-2 max-w-md mx-auto leading-relaxed">
                Panitia seleksi saat ini sedang merekapitulasi seluruh nilai tes potensi akademik dan wawancara peserta. Pengumuman resmi akan diumumkan secara serentak.
            </p>
        </div>
    @endif

    <!-- Score Breakdown Card -->
    <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] space-y-5">
        <div class="flex items-center justify-between pb-4 border-b border-indigo-50">
            <div class="flex items-center space-x-2.5">
                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i data-lucide="bar-chart-2" class="w-4 h-4"></i>
                </div>
                <h2 class="text-sm font-extrabold uppercase tracking-wider text-slate-900">
                    Rekapitulasi Skor Penilaian Ujian
                </h2>
            </div>
            <span class="text-xs font-bold text-slate-400">Skala 0 - 100</span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 text-center">
            <div class="p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100">
                <span class="text-xs text-slate-500 block mb-1">Tes Potensi Akademik (60%)</span>
                <span class="text-2xl font-black font-mono text-indigo-600">{{ $seleksi?->nilai_akademik ?? '0.00' }}</span>
            </div>
            <div class="p-4 rounded-2xl bg-purple-50/50 border border-purple-100">
                <span class="text-xs text-slate-500 block mb-1">Tes Wawancara & Minat (40%)</span>
                <span class="text-2xl font-black font-mono text-purple-600">{{ $seleksi?->nilai_wawancara ?? '0.00' }}</span>
            </div>
            <div class="p-4 rounded-2xl bg-emerald-50/60 border border-emerald-200">
                <span class="text-xs text-slate-500 block mb-1">Skor Akhir Terbobot</span>
                <span class="text-2xl font-black font-mono text-emerald-700">{{ $seleksi?->nilai_akhir ?? '0.00' }}</span>
            </div>
        </div>

        @if($seleksi?->catatan)
            <div class="mt-4 p-4 rounded-2xl bg-indigo-50/60 border border-indigo-100 text-xs text-slate-700">
                <strong class="text-indigo-900 font-bold">Catatan Dewan Penguji:</strong> {{ $seleksi->catatan }}
            </div>
        @endif
    </div>
</div>
@endsection
