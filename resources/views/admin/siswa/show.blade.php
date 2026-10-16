@extends('layouts.admin')

@section('title', 'Detail Siswa')
@section('header_title', 'Detail Profil Calon Siswa')

@section('admin_content')
<div class="mb-5">
    <a href="{{ route('admin.siswa.index') }}" class="inline-flex items-center gap-2 text-sm text-slate-400 hover:text-white transition-colors">
        <i data-lucide="arrow-left" class="w-4 h-4"></i> Kembali ke Daftar Siswa
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <!-- Left Column: Profile Card -->
    <div class="lg:col-span-1 space-y-5">
        <div class="glass-card rounded-2xl p-6 text-center">
            <div class="w-20 h-20 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center text-white text-3xl font-bold mx-auto mb-4 shadow-xl shadow-indigo-500/25">
                {{ substr($pendaftaran->user->name ?? '?', 0, 1) }}
            </div>
            <h2 class="text-lg font-bold text-white">{{ $pendaftaran->user->name ?? '-' }}</h2>
            <p class="text-xs text-slate-400 mt-1">{{ $pendaftaran->user->email ?? '-' }}</p>
            <div class="mt-3">
                <span class="font-mono text-xs text-indigo-300 bg-indigo-500/10 px-3 py-1.5 rounded-lg">{{ $pendaftaran->no_pendaftaran }}</span>
            </div>
            <div class="mt-4">
                <x-badge-status :status="$pendaftaran->status_pendaftaran" />
            </div>
        </div>

        <!-- Quick Info -->
        <div class="glass-card rounded-2xl p-5 space-y-3">
            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">Informasi Cepat</h3>
            <div class="flex items-center gap-3 text-sm">
                <i data-lucide="phone" class="w-4 h-4 text-slate-500"></i>
                <span class="text-slate-300">{{ $pendaftaran->user->phone ?? '-' }}</span>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <i data-lucide="layers" class="w-4 h-4 text-slate-500"></i>
                <span class="text-cyan-300 font-medium">{{ $pendaftaran->jurusan->nama ?? 'Belum dipilih' }}</span>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <i data-lucide="map-pin" class="w-4 h-4 text-slate-500"></i>
                <span class="text-slate-300 capitalize">Jalur {{ $pendaftaran->jalur }}</span>
            </div>
            <div class="flex items-center gap-3 text-sm">
                <i data-lucide="calendar" class="w-4 h-4 text-slate-500"></i>
                <span class="text-slate-300">{{ $pendaftaran->tanggal_daftar?->format('d F Y') ?? '-' }}</span>
            </div>
        </div>
    </div>

    <!-- Right Column: Details -->
    <div class="lg:col-span-2 space-y-5">
        <!-- Biodata -->
        <div class="glass-card rounded-2xl p-6">
            <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                <i data-lucide="user" class="w-4 h-4 text-indigo-400"></i> Data Pribadi
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                <div><span class="text-slate-500 block text-xs mb-0.5">NIK</span><span class="text-white font-mono">{{ $pendaftaran->nik ?? '-' }}</span></div>
                <div><span class="text-slate-500 block text-xs mb-0.5">NISN</span><span class="text-white font-mono">{{ $pendaftaran->nisn ?? '-' }}</span></div>
                <div><span class="text-slate-500 block text-xs mb-0.5">Tempat, Tanggal Lahir</span><span class="text-white">{{ $pendaftaran->tempat_lahir ?? '-' }}, {{ $pendaftaran->tanggal_lahir?->format('d F Y') ?? '-' }}</span></div>
                <div><span class="text-slate-500 block text-xs mb-0.5">Jenis Kelamin</span><span class="text-white">{{ $pendaftaran->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}</span></div>
                <div><span class="text-slate-500 block text-xs mb-0.5">Asal Sekolah</span><span class="text-white">{{ $pendaftaran->asal_sekolah ?? '-' }}</span></div>
                <div><span class="text-slate-500 block text-xs mb-0.5">Nilai Rata-rata Rapor</span><span class="text-white font-semibold">{{ $pendaftaran->nilai_rata_rapor ?? '-' }}</span></div>
                <div class="sm:col-span-2"><span class="text-slate-500 block text-xs mb-0.5">Alamat</span><span class="text-white">{{ $pendaftaran->alamat ?? '-' }}</span></div>
                <div><span class="text-slate-500 block text-xs mb-0.5">Nama Wali</span><span class="text-white">{{ $pendaftaran->nama_wali ?? '-' }}</span></div>
                <div><span class="text-slate-500 block text-xs mb-0.5">No. Kontak Wali</span><span class="text-white">{{ $pendaftaran->no_wali ?? '-' }}</span></div>
            </div>
        </div>

        <!-- Berkas -->
        <div class="glass-card rounded-2xl p-6">
            <h3 class="text-sm font-bold text-white mb-4 flex items-center gap-2">
                <i data-lucide="folder" class="w-4 h-4 text-cyan-400"></i> Dokumen Berkas
            </h3>
            @if($pendaftaran->berkas->count() > 0)
            <div class="space-y-2.5">
                @foreach($pendaftaran->berkas as $b)
                <div class="flex items-center justify-between p-3 rounded-xl bg-white/[0.03] border border-white/5">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-lg {{ $b->status_verifikasi === 'valid' ? 'bg-emerald-500/15' : ($b->status_verifikasi === 'perbaikan' ? 'bg-rose-500/15' : 'bg-amber-500/15') }} flex items-center justify-center">
                            <i data-lucide="{{ $b->status_verifikasi === 'valid' ? 'check' : ($b->status_verifikasi === 'perbaikan' ? 'x' : 'clock') }}" class="w-4 h-4 {{ $b->status_verifikasi === 'valid' ? 'text-emerald-400' : ($b->status_verifikasi === 'perbaikan' ? 'text-rose-400' : 'text-amber-400') }}"></i>
                        </div>
                        <div>
                            <div class="text-sm text-white font-medium uppercase">{{ $b->jenis_berkas }}</div>
                            <div class="text-xs text-slate-500">{{ $b->original_name }} • {{ number_format($b->file_size / 1024, 1) }} KB</div>
                        </div>
                    </div>
                    <a href="{{ asset('storage/' . $b->file_path) }}" target="_blank" class="text-xs text-indigo-400 hover:text-indigo-300 font-medium">Lihat</a>
                </div>
                @endforeach
            </div>
            @else
            <p class="text-sm text-slate-500">Belum ada berkas yang diunggah.</p>
            @endif
        </div>

        <!-- Pembayaran & Seleksi -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="glass-card rounded-2xl p-5">
                <h3 class="text-xs font-bold text-white mb-3 flex items-center gap-2">
                    <i data-lucide="credit-card" class="w-3.5 h-3.5 text-cyan-400"></i> Pembayaran
                </h3>
                @if($pendaftaran->pembayaran)
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Invoice</span><span class="text-white font-mono text-xs">{{ $pendaftaran->pembayaran->invoice_number }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Nominal</span><span class="text-white font-semibold">Rp {{ number_format($pendaftaran->pembayaran->nominal, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Status</span><x-badge-status :status="$pendaftaran->pembayaran->status" /></div>
                </div>
                @else
                <p class="text-sm text-slate-500">Belum ada data pembayaran.</p>
                @endif
            </div>
            <div class="glass-card rounded-2xl p-5">
                <h3 class="text-xs font-bold text-white mb-3 flex items-center gap-2">
                    <i data-lucide="award" class="w-3.5 h-3.5 text-emerald-400"></i> Seleksi
                </h3>
                @if($pendaftaran->seleksi)
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span class="text-slate-500">Kehadiran</span><span class="text-white capitalize">{{ str_replace('_', ' ', $pendaftaran->seleksi->status_kehadiran) }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Nilai Akhir</span><span class="text-white font-bold">{{ $pendaftaran->seleksi->nilai_akhir ?? '-' }}</span></div>
                    <div class="flex justify-between"><span class="text-slate-500">Hasil</span><x-badge-status :status="$pendaftaran->seleksi->hasil" /></div>
                </div>
                @else
                <p class="text-sm text-slate-500">Belum ada data seleksi.</p>
                @endif
            </div>
        </div>

        @if($pendaftaran->catatan_admin)
        <div class="glass-card rounded-2xl p-5 border-l-4 border-amber-500/60">
            <h3 class="text-xs font-bold text-amber-300 mb-2 flex items-center gap-2">
                <i data-lucide="message-square" class="w-3.5 h-3.5"></i> Catatan Admin
            </h3>
            <p class="text-sm text-slate-300">{{ $pendaftaran->catatan_admin }}</p>
        </div>
        @endif
    </div>
</div>
@endsection
