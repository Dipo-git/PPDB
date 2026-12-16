@extends('layouts.siswa')

@section('title', 'Dashboard Calon Siswa')
@section('header_title', 'Dashboard Calon Siswa')

@section('siswa_content')
<!-- Header Banner (Sesuai Frame Figma Dashboard Calon Siswa 104:9729) -->
<div class="glass-card bg-gradient-to-r from-indigo-50/90 via-white/80 to-purple-50/70 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 relative overflow-hidden shadow-[0_10px_30px_-5px_rgba(79,70,229,0.06)]">
    <div class="absolute -right-16 -top-16 w-64 h-64 bg-indigo-500/10 rounded-full blur-3xl pointer-events-none"></div>

    <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 relative z-10">
        <div>
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-100/80 text-indigo-700 border border-indigo-200/80 mb-3 gap-1.5 shadow-2xs">
                <i data-lucide="sparkles" class="w-3.5 h-3.5 text-indigo-600"></i>
                <span>PORTAL PENERIMAAN SISWA BARU</span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                Selamat datang, {{ $user->name }} 👋
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-xl leading-relaxed">
                Pantau perkembangan dan tahapan seleksi penerimaan Anda di sini secara berkala.
            </p>
        </div>

        <!-- Quick Badges & Registration No -->
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-3">
            <div class="bg-white/90 border border-indigo-100 rounded-2xl px-4 py-2.5 shadow-2xs text-left">
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">No. Registrasi</div>
                <div class="text-xs font-mono font-extrabold text-indigo-600">
                    {{ $pendaftaran?->no_pendaftaran ?? 'PPDB-2026-0000' }}
                </div>
            </div>

            <div class="bg-white/90 border border-indigo-100 rounded-2xl px-4 py-2.5 shadow-2xs text-left">
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jalur Penerimaan</div>
                <div class="text-xs font-extrabold text-slate-800 capitalize">
                    {{ $pendaftaran?->jalur ? $pendaftaran->jalur . ' Akademik' : 'Reguler' }}
                </div>
            </div>

            <div class="bg-white/90 border border-indigo-100 rounded-2xl px-4 py-2.5 shadow-2xs text-left">
                <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Status</div>
                <x-badge-status :status="$pendaftaran?->status_pendaftaran ?? 'draft'" />
            </div>
        </div>
    </div>
</div>

<!-- Grid: Tindakan Penting & Jadwal Seleksi Terdekat -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <!-- Card Tindakan Penting (2 Kolom di Desktop - Sesuai Frame Figma) -->
    <div class="lg:col-span-2 glass-card bg-white/85 rounded-3xl p-6 sm:p-7 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col justify-between relative overflow-hidden">
        <div class="absolute -right-8 -bottom-8 w-40 h-40 bg-purple-500/5 rounded-full blur-2xl pointer-events-none"></div>

        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="flex items-center space-x-2">
                    <span class="w-2.5 h-2.5 rounded-full bg-amber-500 animate-ping"></span>
                    <h2 class="text-xs font-bold text-indigo-900 uppercase tracking-wider">Tindakan Penting</h2>
                </div>
                
                @php
                    // Hitung tahapan 6 langkah berurutan
                    $uploadedCount = $pendaftaran?->berkas()->count() ?? 0;
                    $berkasValidCount = $pendaftaran?->berkas()->where('status_verifikasi', 'valid')->count() ?? 0;
                    $isFormDone = (bool)($pendaftaran?->jurusan_id);
                    $isBerkasDone = $uploadedCount >= 5;
                    $isBerkasVerified = ($pendaftaran?->status_pendaftaran === 'terverifikasi') || ($berkasValidCount >= 5);
                    $isPaymentDone = $pendaftaran?->pembayaran?->status === 'terverifikasi';
                    $isExamScheduled = (bool)($pendaftaran?->seleksi?->jadwal_ujian);
                    $isExamDone = $pendaftaran?->seleksi?->status_kehadiran === 'hadir';
                    $isHasilAnnounced = in_array($pendaftaran?->seleksi?->hasil, ['lulus', 'tidak_lulus', 'cadangan']);
                    $isLulus = $pendaftaran?->seleksi?->hasil === 'lulus';
                    $isDaftarUlangDone = $pendaftaran?->status_pendaftaran === 'selesai' || $pendaftaran?->daftarUlang?->status === 'selesai';

                    if (!$isFormDone) {
                        $stepNum = 1;
                        $stepTitle = 'Lengkapi Formulir Pendaftaran';
                        $stepDesc = 'Pilih program keahlian kejuruan dan isi data identitas calon peserta didik.';
                        $stepBtn = 'Isi Formulir Sekarang';
                        $stepRoute = route('siswa.pendaftaran.form');
                    } elseif (!$isBerkasDone) {
                        $stepNum = 2;
                        $stepTitle = 'Unggah 5 Berkas Persyaratan';
                        $stepDesc = 'Pilih dan simpan seluruh 5 berkas fisik (KK, Akta, Ijazah, Rapor, Pas Foto) dalam satu formulir pengajuan.';
                        $stepBtn = 'Unggah Berkas Sekarang';
                        $stepRoute = route('siswa.berkas.index');
                    } elseif (!$isBerkasVerified) {
                        $stepNum = 2;
                        $stepTitle = 'Menunggu Verifikasi Berkas';
                        $stepDesc = 'Seluruh berkas Anda telah diajukan ke panitia verifikator. Pembayaran akan dibuka setelah dokumen diverifikasi sah.';
                        $stepBtn = 'Cek Status Berkas';
                        $stepRoute = route('siswa.berkas.index');
                    } elseif (!$isPaymentDone) {
                        $stepNum = 3;
                        $stepTitle = 'Selesaikan Pembayaran Seleksi';
                        $stepDesc = 'Berkas Anda telah lolos verifikasi! Lakukan pembayaran biaya seleksi melalui QRIS Barcode atau Transfer Bank.';
                        $stepBtn = 'Bayar Sekarang';
                        $stepRoute = route('siswa.pembayaran.index');
                    } elseif (!$isExamScheduled) {
                        $stepNum = 4;
                        $stepTitle = 'Menunggu Jadwal & Ruangan Ujian';
                        $stepDesc = 'Pembayaran terverifikasi lunas. Panitia sedang menyusun pembagian ruang dan waktu sesi tes potensi akademik.';
                        $stepBtn = 'Lihat Kartu Ujian';
                        $stepRoute = route('siswa.seleksi.kartu');
                    } elseif (!$isHasilAnnounced) {
                        $stepNum = 4;
                        $stepTitle = 'Cetak Kartu Ujian & Ikuti Tes';
                        $stepDesc = 'Jadwal tes telah diterbitkan! Cetak Kartu Tanda Peserta Ujian dan hadir sesuai sesi dan ruangan yang ditentukan.';
                        $stepBtn = 'Cetak Kartu Ujian';
                        $stepRoute = route('siswa.seleksi.kartu');
                    } elseif ($isLulus && !$isDaftarUlangDone) {
                        $stepNum = 6;
                        $stepTitle = 'Konfirmasi Registrasi Daftar Ulang';
                        $stepDesc = 'Selamat, Anda dinyatakan LULUS seleksi PPDB! Selesaikan konfirmasi daftar ulang untuk mengunci kursi jurusan Anda.';
                        $stepBtn = 'Konfirmasi Daftar Ulang';
                        $stepRoute = route('siswa.daftar-ulang.index');
                    } else {
                        $stepNum = 6;
                        $stepTitle = 'Pendaftaran PPDB Tuntas';
                        $stepDesc = 'Seluruh rangkaian proses penerimaan peserta didik baru telah diselesaikan dengan baik.';
                        $stepBtn = 'Lihat Status Akhir';
                        $stepRoute = route('siswa.hasil.index');
                    }
                @endphp

                <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                    Langkah {{ $stepNum }}/6
                </span>
            </div>

            <h3 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">
                {{ $stepTitle }}
            </h3>
            <p class="text-xs sm:text-sm text-slate-600 mt-2 leading-relaxed">
                {{ $stepDesc }}
            </p>
        </div>

        <div class="mt-6 pt-5 border-t border-indigo-50 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div class="flex items-center space-x-2 text-xs font-medium text-slate-500">
                <i data-lucide="clock" class="w-4 h-4 text-slate-400"></i>
                <span>Batas Pelaksanaan: <strong class="text-slate-700">Tahun Ajaran 2026/2027</strong></span>
            </div>

            <a href="{{ $stepRoute }}" class="inline-flex items-center justify-center px-5 py-2.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white text-xs font-bold shadow-md shadow-indigo-600/20 hover:shadow-indigo-600/30 transition-all gap-2">
                <span>{{ $stepBtn }}</span>
                <i data-lucide="arrow-right" class="w-4 h-4"></i>
            </a>
        </div>
    </div>

    <!-- Card Jadwal Seleksi Terdekat (Sesuai Frame Figma) -->
    <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-7 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-xs font-bold text-indigo-900 uppercase tracking-wider">Jadwal Seleksi Terdekat</h2>
                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200/80">
                    Wajib Hadir
                </span>
            </div>

            @php
                $jadwal = $pendaftaran?->seleksi?->jadwal_ujian ? \Carbon\Carbon::parse($pendaftaran->seleksi->jadwal_ujian) : \Carbon\Carbon::now()->addDays(7);
            @endphp

            <div class="flex items-start space-x-4 my-3">
                <!-- Date Pill Widget -->
                <div class="w-16 h-18 rounded-2xl bg-gradient-to-b from-indigo-600 to-violet-700 text-white flex flex-col items-center justify-center shrink-0 shadow-md shadow-indigo-500/25">
                    <span class="text-[10px] font-bold uppercase tracking-wider opacity-90">{{ $jadwal->translatedFormat('M') }}</span>
                    <span class="text-2xl font-extrabold leading-none my-0.5">{{ $jadwal->format('d') }}</span>
                    <span class="text-[9px] font-medium opacity-80">{{ $jadwal->format('Y') }}</span>
                </div>

                <div>
                    <h4 class="text-sm font-bold text-slate-900 leading-snug">
                        Tes Seleksi Akademik & Wawancara
                    </h4>
                    <p class="text-xs text-slate-500 mt-1 flex items-center gap-1.5">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5 text-indigo-500 shrink-0"></i>
                        <span>{{ $pendaftaran?->seleksi?->ruangan ?? 'Lab Komputer 1 & Ruang Wawancara' }}</span>
                    </p>
                    <p class="text-xs text-slate-500 mt-0.5 flex items-center gap-1.5">
                        <i data-lucide="clock" class="w-3.5 h-3.5 text-indigo-500 shrink-0"></i>
                        <span>{{ $pendaftaran?->seleksi?->sesi ?? 'Sesi 1 (08.00 - 11.30 WIB)' }}</span>
                    </p>
                </div>
            </div>
        </div>

        <div class="mt-4 pt-4 border-t border-indigo-50">
            <a href="{{ route('siswa.seleksi.kartu') }}" class="w-full py-2.5 px-3 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition-all flex items-center justify-center gap-1.5">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Cetak Kartu Tanda Peserta</span>
            </a>
        </div>
    </div>
</div>

<!-- Card Stepper Tahapan Pendaftaran (Sesuai Frame Figma 104:9729) -->
<div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between pb-6 border-b border-indigo-50 gap-4">
        <div>
            <div class="text-[10px] font-bold uppercase tracking-wider text-indigo-600 mb-1">Tahapan Pendaftaran</div>
            <h2 class="text-lg font-extrabold text-slate-900">Alur Seleksi Masuk Calon Siswa</h2>
        </div>
        <div class="flex items-center space-x-3">
            <span class="text-xs font-semibold text-slate-500">Progres Keseluruhan:</span>
            <span class="text-sm font-extrabold text-indigo-600 font-mono bg-indigo-50 px-3 py-1 rounded-full border border-indigo-200/60">
                {{ min(100, $progress) }}% Diselesaikan
            </span>
        </div>
    </div>

    <!-- Stepper 6 Steps Grid -->
    <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-6 gap-3 sm:gap-4 mt-6">
        
        <!-- Step 1: Formulir Pendaftaran -->
        <div class="p-4 rounded-2xl border transition-all {{ $isFormDone ? 'bg-emerald-50/60 border-emerald-200 text-emerald-900' : 'bg-indigo-50/40 border-indigo-100 text-slate-700' }}">
            <div class="flex items-center justify-between mb-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold {{ $isFormDone ? 'bg-emerald-600 text-white' : 'bg-indigo-600 text-white' }}">
                    {!! $isFormDone ? '<i data-lucide="check" class="w-3.5 h-3.5"></i>' : '1' !!}
                </span>
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $isFormDone ? 'text-emerald-700' : 'text-indigo-600' }}">
                    {{ $isFormDone ? 'Selesai' : 'Sedang Proses' }}
                </span>
            </div>
            <div class="font-bold text-xs text-slate-900">Formulir</div>
            <div class="text-[10px] text-slate-500 mt-0.5">Jurusan & Biodata</div>
        </div>

        <!-- Step 2: Berkas Persyaratan -->
        <div class="p-4 rounded-2xl border transition-all {{ $isBerkasDone ? 'bg-emerald-50/60 border-emerald-200 text-emerald-900' : ($isFormDone ? 'bg-indigo-50/40 border-indigo-100 text-slate-700' : 'bg-slate-50 border-slate-200 text-slate-400') }}">
            <div class="flex items-center justify-between mb-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold {{ $isBerkasDone ? 'bg-emerald-600 text-white' : ($isFormDone ? 'bg-indigo-600 text-white' : 'bg-slate-300 text-slate-600') }}">
                    {!! $isBerkasDone ? '<i data-lucide="check" class="w-3.5 h-3.5"></i>' : '2' !!}
                </span>
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $isBerkasDone ? 'text-emerald-700' : ($isFormDone ? 'text-indigo-600' : 'text-slate-400') }}">
                    {{ $isBerkasDone ? ($isBerkasVerified ? 'Valid' : 'Diajukan') : ($isFormDone ? 'Sedang Proses' : 'Menunggu') }}
                </span>
            </div>
            <div class="font-bold text-xs text-slate-900">Upload Berkas</div>
            <div class="text-[10px] text-slate-500 mt-0.5">{{ $uploadedCount }}/5 Dokumen Fisik</div>
        </div>

        <!-- Step 3: Pembayaran -->
        <div class="p-4 rounded-2xl border transition-all {{ $isPaymentDone ? 'bg-emerald-50/60 border-emerald-200 text-emerald-900' : ($isBerkasVerified ? 'bg-indigo-50/40 border-indigo-100 text-slate-700' : 'bg-slate-50 border-slate-200 text-slate-400') }}">
            <div class="flex items-center justify-between mb-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold {{ $isPaymentDone ? 'bg-emerald-600 text-white' : ($isBerkasVerified ? 'bg-indigo-600 text-white' : 'bg-slate-300 text-slate-600') }}">
                    {!! $isPaymentDone ? '<i data-lucide="check" class="w-3.5 h-3.5"></i>' : '3' !!}
                </span>
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $isPaymentDone ? 'text-emerald-700' : ($isBerkasVerified ? 'text-indigo-600' : 'text-slate-400') }}">
                    {{ $isPaymentDone ? 'Lunas' : ($isBerkasVerified ? 'Bayar' : 'Terkunci') }}
                </span>
            </div>
            <div class="font-bold text-xs text-slate-900">Pembayaran</div>
            <div class="text-[10px] text-slate-500 mt-0.5">QRIS / Bank VA</div>
        </div>

        <!-- Step 4: Ujian Seleksi -->
        <div class="p-4 rounded-2xl border transition-all {{ $isExamDone ? 'bg-emerald-50/60 border-emerald-200 text-emerald-900' : ($isPaymentDone ? 'bg-indigo-50/40 border-indigo-100 text-slate-700' : 'bg-slate-50 border-slate-200 text-slate-400') }}">
            <div class="flex items-center justify-between mb-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold {{ $isExamDone ? 'bg-emerald-600 text-white' : ($isPaymentDone ? 'bg-indigo-600 text-white' : 'bg-slate-300 text-slate-600') }}">
                    {!! $isExamDone ? '<i data-lucide="check" class="w-3.5 h-3.5"></i>' : '4' !!}
                </span>
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $isExamDone ? 'text-emerald-700' : ($isPaymentDone ? 'text-indigo-600' : 'text-slate-400') }}">
                    {{ $isExamDone ? 'Selesai' : ($isExamScheduled ? 'Terjadwal' : 'Menunggu') }}
                </span>
            </div>
            <div class="font-bold text-xs text-slate-900">Ujian & Tes</div>
            <div class="text-[10px] text-slate-500 mt-0.5">Kartu & Potensi</div>
        </div>

        <!-- Step 5: Pengumuman Kelulusan -->
        <div class="p-4 rounded-2xl border transition-all {{ $isHasilAnnounced ? 'bg-emerald-50/60 border-emerald-200 text-emerald-900' : 'bg-slate-50 border-slate-200 text-slate-400' }}">
            <div class="flex items-center justify-between mb-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold {{ $isHasilAnnounced ? 'bg-emerald-600 text-white' : 'bg-slate-300 text-slate-600' }}">
                    {!! $isHasilAnnounced ? '<i data-lucide="check" class="w-3.5 h-3.5"></i>' : '5' !!}
                </span>
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $isHasilAnnounced ? 'text-emerald-700' : 'text-slate-400' }}">
                    {{ $isHasilAnnounced ? 'Diumumkan' : 'Menunggu' }}
                </span>
            </div>
            <div class="font-bold text-xs text-slate-900">Hasil Seleksi</div>
            <div class="text-[10px] text-slate-500 mt-0.5">{{ $isHasilAnnounced ? ucfirst($pendaftaran?->seleksi?->hasil) : 'Pengumuman Resmi' }}</div>
        </div>

        <!-- Step 6: Daftar Ulang -->
        <div class="p-4 rounded-2xl border transition-all {{ $isDaftarUlangDone ? 'bg-emerald-50/60 border-emerald-200 text-emerald-900' : ($isLulus ? 'bg-indigo-50/40 border-indigo-100 text-slate-700' : 'bg-slate-50 border-slate-200 text-slate-400') }}">
            <div class="flex items-center justify-between mb-2">
                <span class="w-6 h-6 rounded-full flex items-center justify-center text-xs font-bold {{ $isDaftarUlangDone ? 'bg-emerald-600 text-white' : ($isLulus ? 'bg-indigo-600 text-white' : 'bg-slate-300 text-slate-600') }}">
                    {!! $isDaftarUlangDone ? '<i data-lucide="check" class="w-3.5 h-3.5"></i>' : '6' !!}
                </span>
                <span class="text-[10px] font-bold uppercase tracking-wider {{ $isDaftarUlangDone ? 'text-emerald-700' : ($isLulus ? 'text-indigo-600' : 'text-slate-400') }}">
                    {{ $isDaftarUlangDone ? 'Terdaftar' : ($isLulus ? 'Wajib' : 'Tertutup') }}
                </span>
            </div>
            <div class="font-bold text-xs text-slate-900">Daftar Ulang</div>
            <div class="text-[10px] text-slate-500 mt-0.5">{{ $isDaftarUlangDone ? 'Siswa Resmi' : 'Registrasi Ulang' }}</div>
        </div>
    </div>
</div>

<!-- Grid Ringkasan Detail Pilihan Jurusan & Berkas -->
<div class="grid grid-cols-1 md:grid-cols-2 gap-6">

    <!-- Card Info Jurusan Pilihan -->
    <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-7 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                    <i data-lucide="compass" class="w-5 h-5"></i>
                </div>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-200/60">
                    Pilihan Keahlian
                </span>
            </div>
            <h3 class="font-extrabold text-slate-900 text-base">Program Keahlian Terdaftar</h3>
            <div class="mt-3 p-4 rounded-2xl bg-indigo-50/50 border border-indigo-100/60">
                <div class="text-xs font-bold text-indigo-900">
                    {{ $pendaftaran?->jurusan?->nama ?? 'Belum Memilih Jurusan' }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1 leading-relaxed">
                    {{ $pendaftaran?->jurusan?->deskripsi ?? 'Silakan lengkapi formulir pendaftaran untuk memilih jurusan yang diminati.' }}
                </div>
            </div>
        </div>

        <div class="mt-6 pt-4 border-t border-indigo-50 flex items-center justify-between">
            <span class="text-xs text-slate-500">Kuota Tersedia: <strong class="text-slate-700">{{ $pendaftaran?->jurusan?->kuota ?? 0 }} Siswa</strong></span>
            <a href="{{ route('siswa.pendaftaran.form') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                <span>{{ $pendaftaran?->jurusan_id ? 'Ubah Pilihan' : 'Pilih Sekarang' }}</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>

    <!-- Card Status Berkas Dokumen -->
    <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-7 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col justify-between">
        <div>
            <div class="flex items-center justify-between mb-4">
                <div class="w-10 h-10 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                    <i data-lucide="folder-archive" class="w-5 h-5"></i>
                </div>
                <span class="text-xs font-bold text-purple-700 bg-purple-50 px-3 py-1 rounded-full border border-purple-200/60 font-mono">
                    {{ $pendaftaran?->berkas()->count() ?? 0 }} / 5 Terunggah
                </span>
            </div>
            <h3 class="font-extrabold text-slate-900 text-base">Kelengkapan Dokumen Fisik</h3>
            <p class="text-xs text-slate-500 mt-1">
                Persyaratan wajib mencakup Kartu Keluarga, Akta Kelahiran, Ijazah/SKL, Rapor Semester 1-5, dan Pas Foto Berwarna.
            </p>
        </div>

        <div class="mt-6 pt-4 border-t border-indigo-50 flex items-center justify-between">
            <span class="text-xs text-slate-500">Status Validasi: <strong class="text-emerald-600">{{ $pendaftaran?->berkas()->where('status_verifikasi', 'valid')->count() ?? 0 }} Sah</strong></span>
            <a href="{{ route('siswa.berkas.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700 flex items-center gap-1">
                <span>Kelola Berkas Unggahan</span>
                <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
            </a>
        </div>
    </div>
</div>
@endsection
