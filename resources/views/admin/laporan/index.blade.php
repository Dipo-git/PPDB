@extends('layouts.admin')

@section('title', 'Laporan Rekapitulasi PPDB')
@section('header_title', 'Laporan & Rekapitulasi Data PPDB')

@section('admin_content')
<!-- Action Bar: Filters & Print Button (Hidden on Print) (Sesuai Frame Figma Laporan Portal Admin 104:893) -->
<div class="print:hidden space-y-6 mb-6">
    <div class="glass-card bg-white/85 rounded-3xl p-5 sm:p-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col md:flex-row items-center justify-between gap-4">
        <form method="GET" action="{{ route('admin.laporan.index') }}" class="flex flex-wrap items-center gap-3 w-full md:w-auto">
            <select name="jurusan_id" class="glass-input px-3.5 py-2.5 rounded-xl text-xs sm:text-sm min-w-[160px] font-medium">
                <option value="">Semua Program Keahlian</option>
                @foreach($jurusan as $j)
                    <option value="{{ $j->id }}" {{ ($jurusanId ?? '') == $j->id ? 'selected' : '' }}>{{ $j->kode }} - {{ $j->nama }}</option>
                @endforeach
            </select>
            <input type="date" name="start_date" value="{{ $startDate ?? '' }}" class="glass-input px-3.5 py-2.5 rounded-xl text-xs sm:text-sm">
            <span class="text-xs font-bold text-slate-400">s/d</span>
            <input type="date" name="end_date" value="{{ $endDate ?? '' }}" class="glass-input px-3.5 py-2.5 rounded-xl text-xs sm:text-sm">
            
            <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-all shadow-md shadow-indigo-600/20 flex items-center gap-1.5 cursor-pointer">
                <i data-lucide="filter" class="w-4 h-4"></i>
                <span>Saring Laporan</span>
            </button>
            @if($jurusanId || $startDate || $endDate)
                <a href="{{ route('admin.laporan.index') }}" class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50 hover:bg-slate-100 text-slate-600 text-xs font-bold transition-all">
                    Reset
                </a>
            @endif
        </form>

        <button onclick="window.print()" class="w-full md:w-auto px-6 py-2.5 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-extrabold shadow-md shadow-emerald-600/25 transition-all flex items-center justify-center gap-2 cursor-pointer shrink-0">
            <i data-lucide="printer" class="w-4 h-4"></i>
            <span>Cetak Rekapitulasi (PDF)</span>
        </button>
    </div>

    <!-- Quick Stats Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
        <div class="glass-card bg-white/85 rounded-3xl p-6 border-l-4 border-l-indigo-600 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Total Pendaftar Terdata</span>
            <div class="text-2xl font-black text-slate-900 font-mono">{{ $pendaftarList->total() }} <span class="text-xs font-semibold text-slate-500">Calon Siswa</span></div>
        </div>
        <div class="glass-card bg-white/85 rounded-3xl p-6 border-l-4 border-l-emerald-600 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Penerimaan Biaya Terverifikasi (Lunas)</span>
            <div class="text-2xl font-black text-emerald-700 font-mono">Rp {{ number_format($totalTerverifikasi, 0, ',', '.') }}</div>
        </div>
        <div class="glass-card bg-white/85 rounded-3xl p-6 border-l-4 border-l-amber-500 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Estimasi Tagihan Menunggu Konfirmasi</span>
            <div class="text-2xl font-black text-amber-700 font-mono">Rp {{ number_format($totalMenunggu, 0, ',', '.') }}</div>
        </div>
    </div>
</div>

<!-- PRINT HEADER (Hanya Muncul saat Dicetak) -->
<div class="hidden print:block mb-8 text-slate-900 border-b-2 border-slate-900 pb-4 text-center">
    <h1 class="text-xl font-black uppercase tracking-wider">PANITIA PENERIMAAN PESERTA DIDIK BARU (PPDB)</h1>
    <h2 class="text-base font-bold">SMK PUSAT KEUNGGULAN</h2>
    <p class="text-xs text-slate-600">Jl. Terusan Pendidikan No. 45, Bandung &bull; Telp. (022) 7654321</p>
    <div class="mt-3 text-xs font-extrabold uppercase tracking-wide">
        LAPORAN REKAPITULASI PENDAFTARAN & HASIL SELEKSI SISWA BARU TAHUN AJARAN 2026/2027
    </div>
    <div class="text-[10px] text-slate-500 mt-0.5">Waktu Cetak: {{ \Carbon\Carbon::now()->translatedFormat('d F Y, H:i') }} WIB</div>
</div>

<!-- Section 1: Rekap per Jurusan -->
<div class="glass-card bg-white/85 rounded-3xl border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] overflow-hidden mb-6 print:border-none print:shadow-none print:bg-transparent">
    <div class="px-6 py-4.5 border-b border-indigo-50 bg-indigo-50/20 print:border-b-2 print:border-slate-900">
        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">1. Rekapitulasi Daya Tampung & Kelulusan per Jurusan</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left print:border print:border-slate-300">
            <thead>
                <tr class="border-b border-indigo-50 text-slate-400 font-bold uppercase tracking-wider bg-indigo-50/30 print:bg-slate-100 print:text-slate-800">
                    <th class="px-6 py-3.5">Kode</th>
                    <th class="px-6 py-3.5">Nama Program Keahlian</th>
                    <th class="px-6 py-3.5 text-center">Daya Tampung</th>
                    <th class="px-6 py-3.5 text-center">Pendaftar Masuk</th>
                    <th class="px-6 py-3.5 text-center">Diterima (Lulus)</th>
                    <th class="px-6 py-3.5 text-center">Tidak Lulus</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50/60 print:divide-slate-200">
                @foreach($jurusanRekap as $jr)
                <tr class="hover:bg-indigo-50/30">
                    <td class="px-6 py-3 font-bold text-indigo-700 font-mono">{{ $jr->kode }}</td>
                    <td class="px-6 py-3 font-bold text-slate-900">{{ $jr->nama }}</td>
                    <td class="px-6 py-3 text-center font-mono font-bold text-slate-700">{{ $jr->kuota }}</td>
                    <td class="px-6 py-3 text-center font-mono font-bold text-indigo-600">{{ $jr->pendaftaran_count }}</td>
                    <td class="px-6 py-3 text-center font-mono font-bold text-emerald-700">{{ $jr->lulus_count }}</td>
                    <td class="px-6 py-3 text-center font-mono font-bold text-rose-700">{{ $jr->tidak_lulus_count }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Section 2: Detail Data Calon Siswa Terdaftar -->
<div class="glass-card bg-white/85 rounded-3xl border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] overflow-hidden print:border-none print:shadow-none print:bg-transparent">
    <div class="px-6 py-4.5 border-b border-indigo-50 bg-indigo-50/20 print:border-b-2 print:border-slate-900">
        <h3 class="text-xs font-extrabold uppercase tracking-wider text-slate-900">2. Rincian Calon Peserta Didik Baru Terdaftar</h3>
    </div>
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left print:border print:border-slate-300">
            <thead>
                <tr class="border-b border-indigo-50 text-slate-400 font-bold uppercase tracking-wider bg-indigo-50/30 print:bg-slate-100 print:text-slate-800">
                    <th class="px-6 py-3.5">No. Pendaftaran</th>
                    <th class="px-6 py-3.5">Nama Siswa</th>
                    <th class="px-6 py-3.5">Program Keahlian</th>
                    <th class="px-6 py-3.5">Jalur</th>
                    <th class="px-6 py-3.5 text-center">Nilai Rapor</th>
                    <th class="px-6 py-3.5 text-center">Status Berkas</th>
                    <th class="px-6 py-3.5 text-center">Pembayaran</th>
                    <th class="px-6 py-3.5 text-center">Hasil Seleksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50/60 print:divide-slate-200">
                @forelse($pendaftarList as $p)
                <tr class="hover:bg-indigo-50/30">
                    <td class="px-6 py-3 font-mono font-bold text-indigo-600">{{ $p->no_pendaftaran }}</td>
                    <td class="px-6 py-3 font-bold text-slate-900">{{ $p->user?->name ?? '-' }}</td>
                    <td class="px-6 py-3 font-semibold text-slate-700">{{ $p->jurusan?->kode ?? '-' }}</td>
                    <td class="px-6 py-3 capitalize text-slate-600">{{ $p->jalur }}</td>
                    <td class="px-6 py-3 text-center font-mono font-bold">{{ $p->nilai_rata_rapor ?? '-' }}</td>
                    <td class="px-6 py-3 text-center">
                        <x-badge-status :status="$p->status_pendaftaran" />
                    </td>
                    <td class="px-6 py-3 text-center">
                        <x-badge-status :status="$p->pembayaran?->status ?? 'belum_bayar'" />
                    </td>
                    <td class="px-6 py-3 text-center">
                        <x-badge-status :status="$p->seleksi?->hasil ?? 'menunggu'" />
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                        Tidak ada catatan pendaftaran yang sesuai kriteria filter.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pendaftarList->hasPages())
    <div class="px-6 py-4 border-t border-indigo-50 print:hidden">
        {{ $pendaftarList->links() }}
    </div>
    @endif
</div>
@endsection
