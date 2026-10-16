@extends('layouts.siswa')

@section('title', 'Daftar Ulang Siswa')
@section('header_title', 'Konfirmasi Daftar Ulang Peserta Didik Baru')

@section('siswa_content')
<div class="max-w-3xl mx-auto space-y-6">

    <div class="glass-card rounded-2xl p-6 border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white flex items-center gap-2">
                <i data-lucide="check-check" class="w-5 h-5 text-emerald-400"></i>
                <span>Registrasi & Daftar Ulang Siswa</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Konfirmasi kesanggupan menjadi peserta didik baru di SMK Unggulan.</p>
        </div>
        <div>
            <x-badge-status :status="$daftarUlang?->status ?? 'belum'" />
        </div>
    </div>

    @if($pendaftaran?->seleksi?->hasil === 'lulus')
        @if($daftarUlang?->status === 'selesai')
            <div class="glass-card rounded-3xl p-8 border border-emerald-500/30 bg-emerald-950/20 text-center space-y-3">
                <div class="w-14 h-14 rounded-2xl bg-emerald-500/20 text-emerald-400 mx-auto flex items-center justify-center">
                    <i data-lucide="shield-check" class="w-8 h-8"></i>
                </div>
                <h2 class="text-xl font-bold text-white">Daftar Ulang Selesai Dikonfirmasi!</h2>
                <p class="text-xs text-slate-300 max-w-md mx-auto">
                    Data Anda telah tercatat resmi di buku induk sekolah. Silakan menunggu informasi Masa Pengenalan Lingkungan Sekolah (MPLS) yang akan disampaikan melalui WhatsApp.
                </p>
                <div class="pt-2 text-xs text-slate-400 font-mono">
                    Tanggal Konfirmasi: {{ $daftarUlang->tanggal_daftar_ulang?->format('d F Y') }}
                </div>
            </div>
        @else
            <div class="glass-card rounded-2xl p-6 sm:p-8 border border-white/10 space-y-6">
                <div class="p-4 rounded-xl bg-white/5 border border-white/10 text-xs text-slate-300 space-y-2">
                    <div class="font-bold text-white text-sm">Ketentuan Daftar Ulang:</div>
                    <ul class="list-disc list-inside space-y-1 text-slate-400">
                        <li>Calon siswa bersedia mematuhi seluruh tata tertib dan peraturan sekolah.</li>
                        <li>Menyerahkan berkas fisik asli pada saat pertemuan tatap muka pertama MPLS.</li>
                        <li>Data yang telah dikonfirmasi tidak dapat dibatalkan atau dialihkan.</li>
                    </ul>
                </div>

                <form action="{{ route('siswa.daftar-ulang.konfirmasi') }}" method="POST" class="space-y-4">
                    @csrf

                    <div>
                        <label for="catatan" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                            Catatan / Pesan Tambahan (Opsional)
                        </label>
                        <textarea id="catatan" name="catatan" rows="3"
                            placeholder="Contoh: Ukuran seragam sekolah M, nomor kontak darurat..."
                            class="glass-input w-full px-4 py-2.5 rounded-xl text-sm focus:border-cyan-500">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="p-4 rounded-xl bg-white/5 border border-white/10">
                        <label class="flex items-start cursor-pointer space-x-3">
                            <input type="checkbox" name="kesanggupan" required class="w-4 h-4 mt-0.5 rounded bg-slate-900 border-white/20 text-cyan-600 focus:ring-cyan-500">
                            <span class="text-xs text-slate-300">
                                Saya dan Orang Tua/Wali menyatakan bersedia mendaftar ulang dan sanggup mematuhi tata tertib SMK Unggulan Tahun Ajaran 2026/2027.
                            </span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-emerald-600 to-cyan-600 hover:from-emerald-500 hover:to-cyan-500 text-white font-bold text-sm shadow-xl shadow-emerald-600/30 flex items-center justify-center gap-2 transition-all">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Konfirmasi & Selesaikan Daftar Ulang</span>
                    </button>
                </form>
            </div>
        @endif
    @else
        <div class="glass-card rounded-2xl p-8 border border-white/10 text-center space-y-3">
            <i data-lucide="lock" class="w-12 h-12 text-slate-500 mx-auto"></i>
            <h2 class="text-lg font-bold text-white">Menu Belum Dibuka</h2>
            <p class="text-xs text-slate-400 max-w-md mx-auto">
                Tahap daftar ulang hanya dapat diakses setelah pengumuman hasil seleksi diterbitkan dan siswa dinyatakan LULUS.
            </p>
        </div>
    @endif
</div>
@endsection
