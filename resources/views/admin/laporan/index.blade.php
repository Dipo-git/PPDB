@extends('layouts.admin')

@section('title', 'Laporan Rekapitulasi PPDB')
@section('header_title', 'Laporan & Rekapitulasi PPDB')

@section('admin_content')
<!-- Action Bar: Filters & Print Button (Hidden on Print) -->
<div class="print:hidden space-y-6 mb-6">
    <div class="glass-card rounded-2xl p-5 flex flex-col md:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <select name="jurusan_id" class="glass-input px-3.5 py-2 rounded-xl text-xs min-w-[160px]">
                <option value="">Semua Jurusan</option>
                @foreach($jurusan as $j)
                    <option value="{{ $j->id }}" {{ ($jurusanId ?? '') == $j->id ? 'selected' : '' }}>{{ $j->kode }} - {{ $j->nama }}</option>
                @endforeach
            </select>
            <input type="date" name="start_date" value="{{ $startDate ?? '' }}" class="glass-input px-3.5 py-2 rounded-xl text-xs text-slate-300">
            <span class="text-xs text-slate-500">s/d</span>
            <input type="date" name="end_date" value="{{ $endDate ?? '' }}" class="glass-input px-3.5 py-2 rounded-xl text-xs text-slate-300">
            <button type="submit" class="px-4 py-2 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-xs font-semibold transition-all shadow-lg shadow-indigo-500/25">
                <i data-lucide="filter" class="w-3.5 h-3.5 inline mr-1"></i>Filter
            </button>
            @if($jurusanId || $startDate || $endDate)
                <a href="{{ route('admin.laporan.index') }}" class="px-3 py-2 rounded-xl border border-white/10 hover:bg-white/5 text-slate-400 hover:text-white text-xs transition-all">
                    Reset
                </a>
            @endif
        </form>

        <button onclick="window.print()" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-emerald-500 to-teal-600 hover:from-emerald-600 hover:to-teal-700 text-white text-xs font-bold shadow-lg shadow-emerald-500/25 transition-all flex items-center gap-2">
            <i data-lucide="printer" class="w-4 h-4"></i> Cetak Dokumen / PDF
        </button>
    </div>

    <!-- Quick Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="glass-card rounded-2xl p-5 border-l-4 border-l-indigo-500">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Pendaftar Keseluruhan</span>
            <div class="text-2xl font-bold text-white mt-1">{{ $pendaftarList->total() }} <span class="text-xs font-normal text-slate-400">Peserta</span></div>
        </div>
        <div class="glass-card rounded-2xl p-5 border-l-4 border-l-emerald-500">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pembayaran Terverifikasi (Kas Masuk)</span>
            <div class="text-2xl font-bold text-emerald-400 mt-1">Rp {{ number_format($totalTerverifikasi, 0, ',', '.') }}</div>
        </div>
        <div class="glass-card rounded-2xl p-5 border-l-4 border-l-amber-500">
            <span class="text-xs font-semibold uppercase tracking-wider text-slate-400">Pembayaran Menunggu Verifikasi</span>
            <div class="text-2xl font-bold text-amber-400 mt-1">Rp {{ number_format($totalMenunggu, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<!-- PRINT HEADER (Only visible on print) -->
<div class="hidden print:block mb-8 text-black border-b-2 border-black pb-4 text-center">
    <h1 class="text-2xl font-bold uppercase tracking-wider">PANITIA PENERIMAAN PESERTA DIDIK BARU (PPDB)</h1>
    <h2 class="text-lg font-semibold">SMK INFORMATIKA TERPADU</h2>
    <p class="text-xs text-gray-600">Jl. Pendidikan No. 100, Jakarta - Telp. (021) 7654321 - Website: https://ppdb.sekolah.sch.id</p>
    <div class="mt-4 text-sm font-bold uppercase tracking-wide">
        LAPORAN REKAPITULASI PENDAFTARAN & HASIL SELEKSI SISWA BARU TAHUN AJARAN 2026/2027
    </div>
    <div class="text-xs text-gray-500 mt-1">Dicetak pada: {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y, HH:mm') }} WIB</div>
</div>

<!-- Section 1: Rekap per Jurusan -->
<div class="glass-card print:border-none print:shadow-none print:bg-transparent rounded-2xl overflow-hidden mb-6">
    <div class="px-6 py-4 border-b border-white/10 print:border-black/20 flex items-center justify-between">
        <h3 class="text-sm font-bold text-white print:text-black">1. Rekapitulasi Daya Tampung & Kelulusan per Jurusan</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left print:text-black print:border-collapse print:border print:border-black">
            <thead>
                <tr class="border-b border-white/10 print:border-black text-slate-400 print:text-black text-xs uppercase tracking-wider bg-white/[0.02] print:bg-gray-100">
                    <th class="px-5 py-3 print:border print:border-black">Kode</th>
                    <th class="px-5 py-3 print:border print:border-black">Nama Program Keahlian</th>
                    <th class="px-5 py-3 text-center print:border print:border-black">Kuota</th>
                    <th class="px-5 py-3 text-center print:border print:border-black">Total Pendaftar</th>
                    <th class="px-5 py-3 text-center print:border print:border-black">Lulus</th>
                    <th class="px-5 py-3 text-center print:border print:border-black">Tidak Lulus</th>
                </tr>
            </thead>
            <tbody>
                @foreach($jurusanRekap as $jr)
                <tr class="border-b border-white/5 print:border-black hover:bg-white/[0.03]">
                    <td class="px-5 py-2.5 font-bold text-indigo-400 print:text-black print:border print:border-black">{{ $jr->kode }}</td>
                    <td class="px-5 py-2.5 text-white print:text-black print:border print:border-black">{{ $jr->nama }}</td>
                    <td class="px-5 py-2.5 text-center text-slate-300 print:text-black print:border print:border-black">{{ $jr->kuota }}</td>
                    <td class="px-5 py-2.5 text-center font-semibold text-white print:text-black print:border print:border-black">{{ $jr->pendaftaran_count }}</td>
                    <td class="px-5 py-2.5 text-center font-bold text-emerald-400 print:text-black print:border print:border-black">{{ $jr->lulus_count }}</td>
                    <td class="px-5 py-2.5 text-center font-bold text-rose-400 print:text-black print:border print:border-black">{{ $jr->tidak_lulus_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Section 2: Detail Data Calon Siswa Terdaftar -->
<div class="glass-card print:border-none print:shadow-none print:bg-transparent rounded-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-white/10 print:border-black/20 flex items-center justify-between">
        <h3 class="text-sm font-bold text-white print:text-black">2. Rincian Calon Peserta Didik Baru</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left print:text-black print:border-collapse print:border print:border-black">
            <thead>
                <tr class="border-b border-white/10 print:border-black text-slate-400 print:text-black uppercase tracking-wider bg-white/[0.02] print:bg-gray-100">
                    <th class="px-4 py-3 print:border print:border-black">No</th>
                    <th class="px-4 py-3 print:border print:border-black">No. Pendaftaran</th>
                    <th class="px-4 py-3 print:border print:border-black">Nama Siswa</th>
                    <th class="px-4 py-3 print:border print:border-black">NISN</th>
                    <th class="px-4 py-3 print:border print:border-black">Asal Sekolah</th>
                    <th class="px-4 py-3 print:border print:border-black">Jurusan</th>
                    <th class="px-4 py-3 text-center print:border print:border-black">Status Berkas</th>
                    <th class="px-4 py-3 text-center print:border print:border-black">Status Bayar</th>
                    <th class="px-4 py-3 text-center print:border print:border-black">Hasil Seleksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftarList as $index => $p)
                <tr class="border-b border-white/5 print:border-black hover:bg-white/[0.03]">
                    <td class="px-4 py-2.5 text-slate-400 print:text-black print:border print:border-black">{{ $pendaftarList->firstItem() + $index }}</td>
                    <td class="px-4 py-2.5 font-mono text-indigo-300 print:text-black print:border print:border-black">{{ $p->no_pendaftaran }}</td>
                    <td class="px-4 py-2.5 font-semibold text-white print:text-black print:border print:border-black">{{ $p->user->name ?? '-' }}</td>
                    <td class="px-4 py-2.5 text-slate-300 print:text-black print:border print:border-black">{{ $p->nisn ?? '-' }}</td>
                    <td class="px-4 py-2.5 text-slate-300 print:text-black print:border print:border-black">{{ $p->asal_sekolah ?? '-' }}</td>
                    <td class="px-4 py-2.5 print:border print:border-black">
                        <span class="px-2 py-0.5 rounded bg-cyan-500/10 text-cyan-300 font-semibold print:bg-transparent print:text-black">
                            {{ $p->jurusan->kode ?? '-' }}
                        </span>
                    </td>
                    <td class="px-4 py-2.5 text-center capitalize print:border print:border-black">
                        <span class="text-[11px] font-medium {{ $p->status_pendaftaran == 'terverifikasi' ? 'text-emerald-400' : 'text-slate-400' }} print:text-black">
                            {{ $p->status_pendaftaran }}
                        </span>
                    </td>
                    <td class="px-4 py-2.5 text-center capitalize print:border print:border-black">
                        <span class="text-[11px] font-medium {{ ($p->pembayaran->status ?? '') == 'terverifikasi' ? 'text-emerald-400' : 'text-amber-400' }} print:text-black">
                            {{ $p->pembayaran->status ?? 'belum_bayar' }}
                        </span>
                    </td>
                    <td class="px-4 py-2.5 text-center capitalize font-bold print:border print:border-black">
                        @if(($p->seleksi->hasil ?? '') === 'lulus')
                            <span class="text-emerald-400 print:text-black">LULUS</span>
                        @elseif(($p->seleksi->hasil ?? '') === 'tidak_lulus')
                            <span class="text-rose-400 print:text-black">TIDAK LULUS</span>
                        @elseif(($p->seleksi->hasil ?? '') === 'cadangan')
                            <span class="text-amber-400 print:text-black">CADANGAN</span>
                        @else
                            <span class="text-slate-500 print:text-black">MENUNGGU</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="9" class="px-4 py-10 text-center text-slate-500 text-xs">Tidak ada data peserta untuk filter yang dipilih.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pendaftarList->hasPages())
    <div class="px-5 py-4 border-t border-white/10 print:hidden">
        {{ $pendaftarList->links() }}
    </div>
    @endif
</div>

<!-- PRINT FOOTER: Signatures (Only visible on print) -->
<div class="hidden print:block mt-12 text-black">
    <div class="flex justify-between items-start text-xs">
        <div class="text-center w-60">
            <p>Mengetahui,</p>
            <p class="font-bold">Kepala Sekolah</p>
            <div class="h-20"></div>
            <p class="font-bold underline">Dr. H. Ahmad Dahlan, M.Pd.</p>
            <p>NIP. 19750812 200003 1 002</p>
        </div>
        <div class="text-center w-60">
            <p>Jakarta, {{ \Carbon\Carbon::now()->isoFormat('D MMMM Y') }}</p>
            <p class="font-bold">Ketua Panitia PPDB</p>
            <div class="h-20"></div>
            <p class="font-bold underline">Drs. Bambang Sudarsono, S.T.</p>
            <p>NIP. 19820415 200604 1 011</p>
        </div>
    </div>
</div>
@endsection
