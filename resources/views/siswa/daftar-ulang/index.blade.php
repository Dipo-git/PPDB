@extends('layouts.siswa')

@section('title', 'Daftar Ulang Siswa')
@section('header_title', 'Konfirmasi Daftar Ulang Siswa Baru')

@section('siswa_content')
<div class="max-w-3xl mx-auto space-y-6">

    <!-- Top Banner (Sesuai Frame Figma Daftar Ulang Calon Siswa 104:5849) -->
    <div class="glass-card bg-gradient-to-r from-indigo-50/90 via-white/80 to-purple-50/70 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-100/80 text-indigo-700 border border-indigo-200/80 mb-2 gap-1.5">
                <i data-lucide="check-check" class="w-3.5 h-3.5"></i>
                <span>TAHAP AKHIR PPDB</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                Registrasi & Daftar Ulang
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-lg leading-relaxed">
                Konfirmasi kesediaan Anda untuk terdaftar resmi di buku induk siswa SMK Unggulan tahun ajaran 2026/2027.
            </p>
        </div>

        <div class="text-left sm:text-right bg-white/90 border border-indigo-100 rounded-2xl p-4 shrink-0 shadow-2xs">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Status Registrasi</span>
            <span class="mt-1 block">
                <x-badge-status :status="$daftarUlang?->status ?? 'belum'" />
            </span>
        </div>
    </div>

    @if($pendaftaran?->seleksi?->hasil === 'lulus')
        @if($daftarUlang?->status === 'selesai')
            <!-- Selesai State Card -->
            <div class="glass-card bg-white/90 rounded-3xl p-8 sm:p-10 border border-emerald-200 text-center space-y-4 shadow-sm">
                <div class="w-16 h-16 rounded-3xl bg-emerald-500 text-white mx-auto flex items-center justify-center shadow-md shadow-emerald-500/25">
                    <i data-lucide="shield-check" class="w-8 h-8"></i>
                </div>
                <h2 class="text-2xl font-black text-slate-900">Daftar Ulang Selesai Dikonfirmasi!</h2>
                <p class="text-xs sm:text-sm text-slate-600 max-w-md mx-auto leading-relaxed">
                    Selamat, data Anda telah tercatat resmi di sistem Dapodik sekolah. Silakan menunggu jadwal pembagian gugus Masa Pengenalan Lingkungan Sekolah (MPLS) melalui grup WhatsApp resmi.
                </p>
                <div class="pt-2 text-xs font-mono font-bold text-slate-500 bg-slate-50 py-2 px-4 rounded-xl border border-slate-200 inline-block">
                    Tanggal Konfirmasi: {{ $daftarUlang->tanggal_daftar_ulang ? \Carbon\Carbon::parse($daftarUlang->tanggal_daftar_ulang)->translatedFormat('d F Y') : date('d F Y') }}
                </div>
            </div>
        @else
            <!-- Form Konfirmasi Daftar Ulang -->
            <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] space-y-6">
                <div class="p-4 rounded-2xl bg-indigo-50/60 border border-indigo-100 text-xs text-slate-700 space-y-2">
                    <div class="font-bold text-indigo-950 text-sm">Ketentuan & Syarat Daftar Ulang:</div>
                    <ul class="list-disc list-inside space-y-1 text-slate-600 leading-relaxed">
                        <li>Calon siswa bersedia mematuhi seluruh tata tertib dan peraturan akademik sekolah.</li>
                        <li>Menyerahkan fotokopi berkas fisik asli yang telah dilegalisir saat pra-MPLS.</li>
                        <li>Keputusan daftar ulang bersifat final dan mengikat alokasi kursi jurusan.</li>
                    </ul>
                </div>

                <form action="{{ route('siswa.daftar-ulang.konfirmasi') }}" method="POST" class="space-y-5">
                    @csrf

                    <div>
                        <label for="catatan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                            Pesan Tambahan / Ukuran Seragam (Opsional)
                        </label>
                        <textarea id="catatan" name="catatan" rows="3"
                            placeholder="Contoh: Estimasi ukuran seragam L, nomor kontak darurat wali kedua..."
                            class="glass-input w-full px-4 py-3 rounded-xl text-sm">{{ old('catatan') }}</textarea>
                    </div>

                    <div class="p-4 rounded-2xl bg-slate-50 border border-slate-200">
                        <label class="flex items-start cursor-pointer space-x-3">
                            <input type="checkbox" name="kesanggupan" required class="w-4 h-4 mt-0.5 rounded border-slate-300 text-indigo-600 focus:ring-indigo-500">
                            <span class="text-xs text-slate-700 font-medium leading-relaxed">
                                Saya dan Orang Tua/Wali secara sadar menyatakan bersedia mendaftar ulang dan sanggup mematuhi tata tertib SMK Unggulan Tahun Ajaran 2026/2027.
                            </span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-extrabold text-sm shadow-lg shadow-emerald-600/25 transition-all flex items-center justify-center gap-2 cursor-pointer">
                        <i data-lucide="check" class="w-4 h-4"></i>
                        <span>Konfirmasi & Selesaikan Daftar Ulang Saya</span>
                    </button>
                </form>
            </div>
        @endif
    @else
        <!-- Locked State -->
        <div class="glass-card bg-white/85 rounded-3xl p-8 sm:p-10 border border-indigo-100/90 text-center space-y-3 shadow-sm">
            <div class="w-14 h-14 rounded-2xl bg-slate-100 text-slate-400 mx-auto flex items-center justify-center">
                <i data-lucide="lock" class="w-7 h-7"></i>
            </div>
            <h2 class="text-lg font-bold text-slate-900">Tahap Belum Dapat Diakses</h2>
            <p class="text-xs text-slate-500 max-w-md mx-auto leading-relaxed">
                Tahap konfirmasi daftar ulang hanya dapat diakses setelah pengumuman hasil seleksi resmi diterbitkan dan status Anda dinyatakan LULUS.
            </p>
        </div>
    @endif
</div>
@endsection
