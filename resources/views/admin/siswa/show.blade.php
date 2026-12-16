@extends('layouts.admin')

@section('title', 'Detail Calon Peserta')
@section('header_title', 'Detail Profil Calon Peserta')

@section('admin_content')
<div class="mb-5">
    <a href="{{ route('admin.siswa.index') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-indigo-600 transition-colors">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Daftar Calon Peserta</span>
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Profile Card -->
    <div class="lg:col-span-1 space-y-6">
        <div class="glass-card bg-white/85 rounded-3xl p-6 text-center border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
            <div class="w-20 h-20 rounded-3xl bg-gradient-to-tr from-indigo-600 to-violet-600 flex items-center justify-center text-white text-3xl font-extrabold mx-auto mb-4 shadow-lg shadow-indigo-600/20">
                {{ substr($pendaftaran->user->name ?? '?', 0, 1) }}
            </div>
            <h2 class="text-base font-extrabold text-slate-900">{{ $pendaftaran->user->name ?? '-' }}</h2>
            <p class="text-xs text-slate-500 mt-0.5">{{ $pendaftaran->user->email ?? '-' }}</p>
            <div class="mt-3">
                <span class="font-mono text-xs font-extrabold text-indigo-700 bg-indigo-50 border border-indigo-100 px-3 py-1 rounded-xl">
                    {{ $pendaftaran->no_pendaftaran }}
                </span>
            </div>
            <div class="mt-4">
                <x-badge-status :status="$pendaftaran->status_pendaftaran" />
            </div>
        </div>

        <!-- Quick Info Card -->
        <div class="glass-card bg-white/85 rounded-3xl p-6 space-y-3.5 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-2">Informasi Kontak & Pendaftaran</h3>
            
            <div class="flex items-center gap-3 text-xs">
                <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                    <i data-lucide="phone" class="w-4 h-4"></i>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px]">No. WhatsApp</span>
                    <span class="text-slate-800 font-bold font-mono">{{ $pendaftaran->user->phone ?? '-' }}</span>
                </div>
            </div>

            <div class="flex items-center gap-3 text-xs">
                <div class="w-8 h-8 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                    <i data-lucide="layers" class="w-4 h-4"></i>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px]">Pilihan Jurusan</span>
                    <span class="text-indigo-600 font-bold">{{ $pendaftaran->jurusan->nama ?? 'Belum dipilih' }}</span>
                </div>
            </div>

            <div class="flex items-center gap-3 text-xs">
                <div class="w-8 h-8 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center shrink-0">
                    <i data-lucide="compass" class="w-4 h-4"></i>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px]">Jalur Seleksi</span>
                    <span class="text-slate-800 font-bold capitalize">{{ $pendaftaran->jalur }}</span>
                </div>
            </div>

            <div class="flex items-center gap-3 text-xs">
                <div class="w-8 h-8 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center shrink-0">
                    <i data-lucide="calendar" class="w-4 h-4"></i>
                </div>
                <div>
                    <span class="text-slate-400 block text-[10px]">Waktu Submit Formulir</span>
                    <span class="text-slate-800 font-bold">{{ $pendaftaran->tanggal_daftar ? (is_string($pendaftaran->tanggal_daftar) ? \Carbon\Carbon::parse($pendaftaran->tanggal_daftar)->translatedFormat('d F Y') : $pendaftaran->tanggal_daftar->translatedFormat('d F Y')) : '-' }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column: Details -->
    <div class="lg:col-span-2 space-y-6">
        
        <!-- Biodata Siswa -->
        <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-7 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-4 pb-3 border-b border-indigo-50 flex items-center gap-2">
                <i data-lucide="user" class="w-4 h-4 text-indigo-600"></i>
                <span>Biodata Identitas Pribadi Calon Siswa</span>
            </h3>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">NIK</span>
                    <span class="text-slate-900 font-bold font-mono text-sm">{{ $pendaftaran->nik ?? '-' }}</span>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">NISN</span>
                    <span class="text-slate-900 font-bold font-mono text-sm">{{ $pendaftaran->nisn ?? '-' }}</span>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">Tempat, Tanggal Lahir</span>
                    <span class="text-slate-900 font-bold">{{ $pendaftaran->tempat_lahir ?? '-' }}, {{ $pendaftaran->tanggal_lahir ? (is_string($pendaftaran->tanggal_lahir) ? \Carbon\Carbon::parse($pendaftaran->tanggal_lahir)->translatedFormat('d F Y') : $pendaftaran->tanggal_lahir->translatedFormat('d F Y')) : '-' }}</span>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">Jenis Kelamin</span>
                    <span class="text-slate-900 font-bold">{{ $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">Asal Sekolah</span>
                    <span class="text-slate-900 font-bold">{{ $pendaftaran->asal_sekolah ?? '-' }}</span>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">Nilai Rata-rata Rapor (1-5)</span>
                    <span class="text-indigo-600 font-extrabold font-mono text-sm">{{ $pendaftaran->nilai_rata_rapor ?? '-' }}</span>
                </div>
                <div class="sm:col-span-2 p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">Alamat Lengkap</span>
                    <span class="text-slate-800 font-medium leading-relaxed">{{ $pendaftaran->alamat ?? '-' }}</span>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">Nama Lengkap Wali</span>
                    <span class="text-slate-900 font-bold">{{ $pendaftaran->nama_wali ?? '-' }}</span>
                </div>
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-100">
                    <span class="text-slate-400 block text-[10px] font-bold uppercase">Kontak Telepon Wali</span>
                    <span class="text-slate-900 font-bold font-mono">{{ $pendaftaran->no_wali ?? '-' }}</span>
                </div>
            </div>
        </div>

        <!-- Berkas Dokumen -->
        <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-7 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
            <h3 class="text-xs font-bold uppercase tracking-wider text-slate-900 mb-4 pb-3 border-b border-indigo-50 flex items-center justify-between">
                <span class="flex items-center gap-2">
                    <i data-lucide="folder-check" class="w-4 h-4 text-purple-600"></i>
                    <span>Dokumen Berkas Persyaratan Terunggah</span>
                </span>
                <a href="{{ route('admin.verifikasi.index') }}" class="text-xs font-bold text-indigo-600 hover:text-indigo-700">Meja Verifikasi &rarr;</a>
            </h3>

            @if($pendaftaran->berkas->count() > 0)
            <div class="space-y-2.5">
                @foreach($pendaftaran->berkas as $b)
                <div class="flex items-center justify-between p-3.5 rounded-2xl bg-indigo-50/40 border border-indigo-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-xl {{ $b->status_verifikasi === 'valid' ? 'bg-emerald-100 text-emerald-700' : ($b->status_verifikasi === 'perbaikan' ? 'bg-rose-100 text-rose-700' : 'bg-amber-100 text-amber-700') }} flex items-center justify-center shrink-0">
                            <i data-lucide="{{ $b->status_verifikasi === 'valid' ? 'check' : ($b->status_verifikasi === 'perbaikan' ? 'alert-triangle' : 'clock') }}" class="w-4 h-4"></i>
                        </div>
                        <div>
                            <div class="text-xs text-slate-900 font-bold uppercase">{{ $b->jenis_berkas }}</div>
                            <div class="text-[11px] text-slate-400">{{ $b->original_name }} &bull; {{ number_format($b->file_size / 1024, 1) }} KB</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-2">
                        <x-badge-status :status="$b->status_verifikasi" />
                        <a href="{{ asset('storage/' . $b->file_path) }}" target="_blank" class="px-3 py-1 rounded-xl bg-white hover:bg-slate-50 border border-indigo-100 text-indigo-700 text-xs font-bold transition-all shadow-2xs">
                            Lihat File
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-xs text-slate-400 py-3 text-center">Belum ada dokumen yang diunggah peserta.</p>
            @endif
        </div>

        <!-- Pembayaran & Seleksi Quick Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <!-- Pembayaran -->
            <div class="glass-card bg-white/85 rounded-3xl p-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Pembayaran</h4>
                    <x-badge-status :status="$pendaftaran->pembayaran?->status ?? 'belum_bayar'" />
                </div>
                <div class="text-xl font-black font-mono text-indigo-600">
                    Rp {{ number_format($pendaftaran->pembayaran?->nominal ?? 150000, 0, ',', '.') }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1">Invoice: {{ $pendaftaran->pembayaran?->invoice_number ?? '-' }}</div>
            </div>

            <!-- Seleksi Nilai -->
            <div class="glass-card bg-white/85 rounded-3xl p-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
                <div class="flex items-center justify-between mb-3">
                    <h4 class="text-xs font-bold uppercase tracking-wider text-slate-900">Hasil Seleksi</h4>
                    <x-badge-status :status="$pendaftaran->seleksi?->hasil ?? 'menunggu'" />
                </div>
                <div class="text-xl font-black font-mono text-emerald-600">
                    Skor: {{ $pendaftaran->seleksi?->nilai_akhir ?? '0.00' }}
                </div>
                <div class="text-[11px] text-slate-500 mt-1">Ruang: {{ $pendaftaran->seleksi?->ruangan ?? 'Belum ditentukan' }}</div>
            </div>
        </div>
    </div>
</div>
@endsection
