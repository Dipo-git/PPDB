@extends('layouts.siswa')

@section('title', 'Kartu Tanda Peserta Ujian')
@section('header_title', 'Kartu Peserta Ujian Seleksi')

@push('styles')
<style>
@media print {
    body { background: white !important; color: black !important; }
    aside, header, #sidebar-backdrop, .no-print { display: none !important; }
    main { padding: 0 !important; margin: 0 !important; }
    .print-card {
        background: white !important;
        border: 2px solid #0F172A !important;
        color: #0F172A !important;
        box-shadow: none !important;
        backdrop-filter: none !important;
    }
}
</style>
@endpush

@section('siswa_content')
<div class="max-w-3xl mx-auto space-y-6">

    @if(!$canPrintCard)
        <!-- LOCKED STATE: Syarat Belum Terpenuhi -->
        <div class="glass-card bg-white/90 rounded-3xl p-8 sm:p-12 border border-amber-200/90 text-center space-y-5 shadow-sm">
            <div class="w-16 h-16 rounded-3xl bg-amber-100 text-amber-600 mx-auto flex items-center justify-center shadow-inner">
                <i data-lucide="lock" class="w-8 h-8"></i>
            </div>

            @if(!$isPaymentVerified)
                <div class="space-y-2">
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900">Kartu Ujian Belum Dapat Dicetak</h2>
                    <p class="text-xs sm:text-sm text-slate-600 max-w-lg mx-auto leading-relaxed">
                        Sesuai prosedur seleksi, Kartu Tanda Peserta Ujian baru akan diterbitkan setelah <strong>pembayaran biaya seleksi diverifikasi lunas</strong> oleh panitia keuangan.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 bg-amber-50 border border-amber-200 text-amber-900 text-xs px-4 py-2.5 rounded-2xl font-semibold">
                    <i data-lucide="receipt" class="w-4 h-4 text-amber-600"></i>
                    <span>Status Pembayaran Anda: <strong class="capitalize">{{ str_replace('_', ' ', $pembayaran?->status ?? 'belum bayar') }}</strong></span>
                </div>

                <div class="pt-3">
                    <a href="{{ route('siswa.pembayaran.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-md shadow-indigo-600/20 transition-all">
                        <i data-lucide="credit-card" class="w-4 h-4"></i>
                        <span>Ke Menu Pembayaran Seleksi</span>
                    </a>
                </div>
            @else
                <div class="space-y-2">
                    <h2 class="text-xl sm:text-2xl font-black text-slate-900">Menunggu Penetapan Jadwal Ujian</h2>
                    <p class="text-xs sm:text-sm text-slate-600 max-w-lg mx-auto leading-relaxed">
                        Pembayaran administrasi Anda <strong class="text-emerald-600">TELAH LUNAS</strong>. Saat ini panitia seleksi sedang menyusun pembagian sesi, waktu, dan ruangan tes potensi akademik.
                    </p>
                </div>

                <div class="inline-flex items-center gap-2 bg-indigo-50 border border-indigo-200 text-indigo-900 text-xs px-4 py-2.5 rounded-2xl font-semibold">
                    <i data-lucide="clock" class="w-4 h-4 text-indigo-600"></i>
                    <span>Status: Menunggu Panitia Menginput Tanggal & Ruangan Tes</span>
                </div>

                <div class="pt-3">
                    <a href="{{ route('siswa.dashboard') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs transition-all">
                        <i data-lucide="arrow-left" class="w-4 h-4"></i>
                        <span>Kembali ke Dashboard Siswa</span>
                    </a>
                </div>
            @endif
        </div>
    @else
        <!-- UNLOCKED STATE: Siap Cetak Kartu Ujian Resmi -->
        <!-- Top Action Bar (No-Print) -->
        <div class="glass-card bg-white/85 rounded-3xl p-5 sm:p-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col sm:flex-row sm:items-center justify-between gap-4 no-print">
            <div>
                <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-100/80 text-emerald-700 border border-emerald-200 mb-1 gap-1.5">
                    <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
                    <span>JADWAL RESMI TELAH DITETAPKAN</span>
                </div>
                <h1 class="text-lg sm:text-xl font-extrabold text-slate-900 tracking-tight">
                    Kartu Tanda Peserta Ujian Seleksi
                </h1>
                <p class="text-xs text-slate-500 mt-0.5">
                    Wajib dicetak dan dibawa saat menghadiri sesi tes potensi akademik & wawancara di sekolah.
                </p>
            </div>

            <button onclick="window.print()" class="px-6 py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white font-extrabold text-xs shadow-md shadow-indigo-600/25 flex items-center justify-center gap-2 transition-all cursor-pointer">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak Kartu Ujian (PDF)</span>
            </button>
        </div>

        <!-- Official Printable Card (Sesuai Frame Figma Detail Seleksi 104:6367) -->
        <div class="glass-card print-card bg-white rounded-3xl p-6 sm:p-8 border-2 border-slate-900 shadow-xl relative overflow-hidden">
            
            <!-- Header Kartu -->
            <div class="border-b-2 border-slate-900 pb-5 mb-6 flex items-center justify-between">
                <div class="flex items-center space-x-4">
                    <div class="w-14 h-14 rounded-2xl bg-indigo-600 text-white font-extrabold text-2xl flex items-center justify-center shadow-md">
                        SMK
                    </div>
                    <div>
                        <h2 class="text-lg font-black tracking-wide text-slate-900 uppercase">SMK PUSAT KEUNGGULAN</h2>
                        <h3 class="text-xs font-extrabold text-indigo-600 uppercase tracking-widest">PENERIMAAN PESERTA DIDIK BARU 2026/2027</h3>
                        <p class="text-[11px] text-slate-500 mt-0.5">Jl. Terusan Pendidikan No. 45, Bandung &bull; Telp: (022) 7654321</p>
                    </div>
                </div>
                <div class="text-right">
                    <div class="text-[10px] uppercase font-bold text-slate-400">KARTU PESERTA</div>
                    <div class="font-mono font-extrabold text-lg text-indigo-600">{{ $pendaftaran?->no_pendaftaran ?? 'PPDB-2026-0000' }}</div>
                    <span class="inline-block mt-0.5 px-2 py-0.5 rounded text-[10px] font-bold bg-emerald-100 text-emerald-800">
                        STATUS: LUNAS & TERJADWAL
                    </span>
                </div>
            </div>

            <!-- Body Kartu -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 items-start">
                
                <!-- Pas Foto Box -->
                <div class="sm:col-span-1 flex flex-col items-center text-center">
                    @php
                        $foto = $pendaftaran?->berkas()?->where('jenis_berkas', 'pas_foto')->first();
                    @endphp
                    <div class="w-32 h-44 rounded-xl border-2 border-slate-200 bg-slate-50 overflow-hidden flex items-center justify-center mb-2 shadow-inner">
                        @if($foto)
                            <img src="{{ asset('storage/' . $foto->file_path) }}" alt="Pas Foto" class="w-full h-full object-cover">
                        @else
                            <div class="text-center p-3 text-slate-400">
                                <i data-lucide="user" class="w-10 h-10 mx-auto text-slate-300 mb-1"></i>
                                <span class="text-[10px] font-bold block">Pas Foto 3x4</span>
                            </div>
                        @endif
                    </div>
                    <span class="text-[10px] font-bold text-slate-400">Foto Resmi Calon Siswa</span>
                </div>

                <!-- Detail Peserta Grid -->
                <div class="sm:col-span-2 space-y-2 text-xs">
                    <div class="grid grid-cols-3 py-1.5 border-b border-slate-100">
                        <span class="text-slate-500 font-semibold">Nama Lengkap</span>
                        <span class="col-span-2 font-extrabold text-slate-900 uppercase">{{ auth()->user()->name }}</span>
                    </div>
                    <div class="grid grid-cols-3 py-1.5 border-b border-slate-100">
                        <span class="text-slate-500 font-semibold">NISN / NIK</span>
                        <span class="col-span-2 font-mono font-bold text-slate-800">{{ $pendaftaran->nisn ?? '-' }} / {{ $pendaftaran->nik ?? '(Belum Ada NIK)' }}</span>
                    </div>
                    <div class="grid grid-cols-3 py-1.5 border-b border-slate-100">
                        <span class="text-slate-500 font-semibold">Asal Sekolah</span>
                        <span class="col-span-2 font-bold text-slate-800">{{ $pendaftaran->asal_sekolah ?? '-' }}</span>
                    </div>
                    <div class="grid grid-cols-3 py-1.5 border-b border-slate-100">
                        <span class="text-slate-500 font-semibold">Pilihan Jurusan</span>
                        <span class="col-span-2 font-extrabold text-indigo-600">{{ $pendaftaran->jurusan?->kode }} — {{ $pendaftaran->jurusan?->nama }}</span>
                    </div>

                    <!-- Highlighted Jadwal Waktu Ujian Lengkap (Sesuai Permintaan User) -->
                    <div class="bg-indigo-50/70 p-3.5 rounded-2xl border border-indigo-100 space-y-1.5 mt-2">
                        <div class="grid grid-cols-3">
                            <span class="text-slate-600 font-bold">Hari & Tanggal</span>
                            <span class="col-span-2 font-extrabold text-indigo-900">
                                {{ \Carbon\Carbon::parse($seleksi->jadwal_ujian)->translatedFormat('l, d F Y') }}
                            </span>
                        </div>
                        <div class="grid grid-cols-3">
                            <span class="text-slate-600 font-bold">Waktu Ujian</span>
                            <span class="col-span-2 font-extrabold text-indigo-900">
                                {{ \Carbon\Carbon::parse($seleksi->jadwal_ujian)->format('H:i') }} WIB s/d Selesai
                            </span>
                        </div>
                        <div class="grid grid-cols-3">
                            <span class="text-slate-600 font-bold">Sesi & Ruangan</span>
                            <span class="col-span-2 font-extrabold text-indigo-900">
                                {{ $seleksi->sesi ?? 'Sesi 1' }} &bull; {{ $seleksi->ruangan ?? 'Ruang Lab Komputer' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tata Tertib & Tanda Tangan -->
            <div class="mt-6 pt-5 border-t border-slate-200 grid grid-cols-1 sm:grid-cols-2 gap-6 text-[11px]">
                <div class="space-y-1 text-slate-600">
                    <span class="font-bold text-slate-800 block uppercase">Tata Tertib Peserta:</span>
                    <p>1. Hadir paling lambat 30 menit sebelum jadwal ujian dimulai dengan seragam sekolah asal.</p>
                    <p>2. Membawa Kartu Tanda Peserta ini dan alat tulis pribadi.</p>
                    <p>3. Dilarang membawa handphone/alat komunikasi ke dalam ruang tes.</p>
                </div>

                <div class="flex justify-between sm:justify-end gap-10 text-center pt-2">
                    <div>
                        <span class="text-slate-500 block mb-12">Tanda Tangan Peserta,</span>
                        <span class="font-bold text-slate-900 block border-t border-slate-400 pt-1">({{ auth()->user()->name }})</span>
                    </div>
                    <div>
                        <span class="text-slate-500 block mb-12">Cap & Panitia PPDB,</span>
                        <span class="font-bold text-slate-900 block border-t border-slate-400 pt-1">Panitia Seleksi</span>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
