@extends('layouts.siswa')

@section('title', 'Kartu Tanda Peserta Ujian')
@section('header_title', 'Kartu Tanda Peserta Ujian Seleksi')

@push('styles')
<style>
@media print {
    body { background: white !important; color: black !important; }
    aside, header, #sidebar-backdrop, .no-print { display: none !important; }
    main { padding: 0 !important; margin: 0 !important; }
    .print-card {
        background: white !important;
        border: 2px solid black !important;
        color: black !important;
        box-shadow: none !important;
        backdrop-filter: none !important;
    }
    .print-card * {
        color: black !important;
    }
}
</style>
@endpush

@section('siswa_content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Top Action Bar -->
    <div class="glass-card rounded-2xl p-4 border border-white/10 flex items-center justify-between no-print">
        <div>
            <h1 class="text-base font-bold text-white flex items-center gap-2">
                <i data-lucide="printer" class="w-4 h-4 text-cyan-400"></i>
                <span>Kartu Peserta Tes Seleksi PPDB</span>
            </h1>
            <p class="text-xs text-slate-400">Wajib dicetak dan dibawa saat menghadiri sesi tes seleksi di sekolah.</p>
        </div>
        <button onclick="window.print()" class="px-5 py-2 rounded-xl bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-500 hover:to-indigo-500 text-white font-semibold text-xs shadow-lg shadow-cyan-600/30 flex items-center gap-1.5 transition-all">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak Kartu Ujian (PDF)</span>
        </button>
    </div>

    <!-- Official Printable Card -->
    <div class="glass-card print-card rounded-3xl p-8 border border-white/20 bg-gradient-to-b from-[#111827] to-[#0B0F19] relative overflow-hidden shadow-2xl">
        <!-- Watermark Badge -->
        <div class="absolute right-6 top-6 opacity-10 pointer-events-none">
            <i data-lucide="graduation-cap" class="w-40 h-40 text-cyan-400"></i>
        </div>

        <!-- Card Header -->
        <div class="border-b-2 border-white/20 pb-5 mb-6 flex items-center justify-between">
            <div class="flex items-center space-x-3.5">
                <div class="w-14 h-14 rounded-2xl bg-indigo-600 flex items-center justify-center text-white font-bold text-2xl shadow-lg">
                    SMK
                </div>
                <div>
                    <h2 class="text-lg font-black tracking-wide text-white uppercase">SMK PUSAT KEUNGGULAN</h2>
                    <h3 class="text-xs font-bold text-cyan-400 uppercase tracking-widest">PENERIMAAN PESERTA DIDIK BARU 2026/2027</h3>
                    <p class="text-[11px] text-slate-400">Jl. Terusan Pendidikan No. 45, Bandung • Telp (022) 7654321</p>
                </div>
            </div>
            <div class="text-right">
                <div class="text-[10px] uppercase tracking-wider text-slate-400">KARTU PESERTA</div>
                <div class="font-mono font-bold text-lg text-cyan-400">{{ $pendaftaran->no_pendaftaran }}</div>
            </div>
        </div>

        <!-- Card Body -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-start">
            <!-- Photo Box -->
            <div class="sm:col-span-1 flex flex-col items-center text-center">
                @php
                    $foto = $pendaftaran->berkas()->where('jenis_berkas', 'pas_foto')->first();
                @endphp
                <div class="w-36 h-48 rounded-xl border-2 border-white/20 bg-slate-800/60 overflow-hidden flex items-center justify-center mb-2 shadow-inner">
                    @if($foto)
                        <img src="{{ asset('storage/' . $foto->file_path) }}" alt="Pas Foto" class="w-full h-full object-cover">
                    @else
                        <div class="text-center p-3 text-slate-400">
                            <i data-lucide="user" class="w-12 h-12 mx-auto text-slate-500 mb-1"></i>
                            <span class="text-[11px] block">Foto 3x4</span>
                        </div>
                    @endif
                </div>
                <span class="text-[10px] text-slate-400">Cap Stempel Panitia</span>
            </div>

            <!-- Bio Details -->
            <div class="sm:col-span-2 space-y-2.5 text-xs">
                <div class="grid grid-cols-3 py-1 border-b border-white/10">
                    <span class="text-slate-400 font-medium">Nama Lengkap</span>
                    <span class="col-span-2 font-bold text-white uppercase">{{ auth()->user()->name }}</span>
                </div>
                <div class="grid grid-cols-3 py-1 border-b border-white/10">
                    <span class="text-slate-400 font-medium">NISN / NIK</span>
                    <span class="col-span-2 font-mono text-slate-200">{{ $pendaftaran->nisn ?? '-' }} / {{ $pendaftaran->nik ?? '-' }}</span>
                </div>
                <div class="grid grid-cols-3 py-1 border-b border-white/10">
                    <span class="text-slate-400 font-medium">Asal Sekolah</span>
                    <span class="col-span-2 font-medium text-slate-200">{{ $pendaftaran->asal_sekolah ?? '-' }}</span>
                </div>
                <div class="grid grid-cols-3 py-1 border-b border-white/10">
                    <span class="text-slate-400 font-medium">Pilihan Jurusan</span>
                    <span class="col-span-2 font-bold text-cyan-400">{{ $pendaftaran->jurusan?->nama ?? '-' }} ({{ $pendaftaran->jurusan?->kode ?? '-' }})</span>
                </div>
                <div class="grid grid-cols-3 py-1 border-b border-white/10">
                    <span class="text-slate-400 font-medium">Jalur Seleksi</span>
                    <span class="col-span-2 capitalize font-medium text-slate-200">{{ $pendaftaran->jalur }}</span>
                </div>
                <div class="grid grid-cols-3 py-1 border-b border-white/10">
                    <span class="text-slate-400 font-medium">Jadwal Ujian</span>
                    <span class="col-span-2 font-semibold text-emerald-400">
                        {{ $seleksi?->jadwal_ujian ? $seleksi->jadwal_ujian->format('l, d F Y - H:i') . ' WIB' : 'Menunggu Pengumuman Panitia' }}
                    </span>
                </div>
                <div class="grid grid-cols-3 py-1 border-b border-white/10">
                    <span class="text-slate-400 font-medium">Ruang / Sesi</span>
                    <span class="col-span-2 font-medium text-slate-200">
                        {{ $seleksi?->ruangan ?? 'Lab Komputer 1' }} • Sesi: {{ $seleksi?->sesi ?? 'Sesi 1 (Pagi)' }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Card Footer -->
        <div class="mt-8 pt-4 border-t border-white/15 flex items-end justify-between text-xs">
            <div class="text-[11px] text-slate-400 max-w-sm space-y-0.5">
                <p><strong>Tata Tertib Ujian:</strong></p>
                <p>1. Hadir 30 menit sebelum jadwal ujian dimulai.</p>
                <p>2. Membawa kartu peserta asli ini dan kartu identitas.</p>
                <p>3. Mengenakan seragam sekolah asal rapi dan bersepatu.</p>
            </div>

            <div class="text-center font-medium">
                <p class="text-[11px] text-slate-400 mb-8">Ketua Panitia PPDB,</p>
                <p class="font-bold text-white underline underline-offset-4">Drs. H. Mulyadi, M.Pd.</p>
                <p class="text-[10px] text-slate-500 font-mono">NIP. 19780512 200501 1 004</p>
            </div>
        </div>
    </div>
</div>
@endsection
