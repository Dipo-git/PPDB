@extends('layouts.siswa')

@section('title', 'Tagihan & Pembayaran')
@section('header_title', 'Tagihan & Bukti Pembayaran')

@section('siswa_content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Banner -->
    <div class="glass-card rounded-2xl p-6 border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white flex items-center gap-2">
                <i data-lucide="receipt" class="w-5 h-5 text-cyan-400"></i>
                <span>Invoice Biaya Ujian & Seleksi PPDB</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Selesaikan pembayaran untuk memperoleh jadwal resmi tes seleksi dan cetak kartu ujian.</p>
        </div>
        <div>
            <x-badge-status :status="$pembayaran->status" />
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

        <!-- Left: Rincian Invoice & Metode Transfer -->
        <div class="glass-card rounded-2xl p-6 border border-white/10 space-y-5">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300 border-b border-white/10 pb-3">
                Rincian Tagihan Pendaftaran
            </h2>

            <div class="space-y-3 text-xs">
                <div class="flex justify-between py-1 border-b border-white/5">
                    <span class="text-slate-400">No. Invoice</span>
                    <span class="font-mono font-bold text-slate-200">{{ $pembayaran->invoice_number }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-white/5">
                    <span class="text-slate-400">Nama Pendaftar</span>
                    <span class="font-medium text-slate-200">{{ auth()->user()->name }}</span>
                </div>
                <div class="flex justify-between py-1 border-b border-white/5">
                    <span class="text-slate-400">Deskripsi</span>
                    <span class="text-slate-300">Biaya Administrasi & Ujian Seleksi</span>
                </div>
                <div class="flex justify-between py-2 text-sm font-bold">
                    <span class="text-white">Total Tagihan</span>
                    <span class="text-cyan-400 font-mono text-base">Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</span>
                </div>
            </div>

            <!-- Rekening Tujuan -->
            <div class="pt-4 border-t border-white/10">
                <h3 class="text-xs font-semibold text-slate-300 uppercase tracking-wider mb-3">Tujuan Transfer Bank:</h3>

                <div class="space-y-2 text-xs">
                    <div class="p-3 rounded-xl bg-white/5 border border-white/10 flex items-center justify-between">
                        <div>
                            <span class="font-bold text-white block">Bank BNI (Virtual Account)</span>
                            <span class="font-mono text-cyan-400 font-semibold text-sm">988 1234 5678 9012</span>
                        </div>
                        <span class="text-[10px] text-slate-400">a.n PPDB SMK</span>
                    </div>

                    <div class="p-3 rounded-xl bg-white/5 border border-white/10 flex items-center justify-between">
                        <div>
                            <span class="font-bold text-white block">Bank Mandiri</span>
                            <span class="font-mono text-cyan-400 font-semibold text-sm">130 00 1234567 8</span>
                        </div>
                        <span class="text-[10px] text-slate-400">a.n PPDB SMK</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Right: Upload Bukti Transfer -->
        <div class="glass-card rounded-2xl p-6 border border-white/10 space-y-5">
            <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300 border-b border-white/10 pb-3">
                Konfirmasi Pembayaran
            </h2>

            @if($pembayaran->bukti_transfer_path)
                <div class="p-4 rounded-xl bg-white/5 border border-white/10 space-y-3">
                    <div class="text-xs text-slate-400">
                        Status saat ini: <x-badge-status :status="$pembayaran->status" />
                    </div>
                    <div>
                        <span class="text-xs text-slate-400 block mb-1">Bukti Transfer yang Diunggah:</span>
                        <a href="{{ asset('storage/' . $pembayaran->bukti_transfer_path) }}" target="_blank" class="block rounded-lg overflow-hidden border border-white/20 hover:opacity-90 transition-opacity">
                            <img src="{{ asset('storage/' . $pembayaran->bukti_transfer_path) }}" alt="Bukti Transfer" class="w-full h-40 object-cover">
                        </a>
                    </div>
                    @if($pembayaran->catatan_admin)
                        <div class="p-2.5 rounded-lg bg-rose-500/10 border border-rose-500/30 text-rose-300 text-xs">
                            <strong>Catatan Panitia:</strong> {{ $pembayaran->catatan_admin }}
                        </div>
                    @endif
                </div>
            @endif

            @if($pembayaran->status !== 'terverifikasi')
                <form action="{{ route('siswa.pembayaran.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label for="metode_pembayaran" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                            Metode yang Digunakan <span class="text-rose-400">*</span>
                        </label>
                        <select id="metode_pembayaran" name="metode_pembayaran" required class="glass-input w-full px-4 py-2.5 rounded-xl text-sm focus:border-cyan-500">
                            <option value="transfer_bank" {{ $pembayaran->metode_pembayaran === 'transfer_bank' ? 'selected' : '' }} class="bg-slate-900 text-white">Transfer Bank (BNI / Mandiri)</option>
                            <option value="qris_manual" {{ $pembayaran->metode_pembayaran === 'qris_manual' ? 'selected' : '' }} class="bg-slate-900 text-white">QRIS Standar</option>
                        </select>
                    </div>

                    <div>
                        <label for="bukti_transfer" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                            Unggah Foto / Screenshot Bukti Struk <span class="text-rose-400">*</span>
                        </label>
                        <input type="file" id="bukti_transfer" name="bukti_transfer" required accept=".jpg,.jpeg,.png"
                            class="block w-full text-xs text-slate-400 file:mr-3 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-semibold file:bg-cyan-600/30 file:text-cyan-300 hover:file:bg-cyan-600/50 cursor-pointer">
                        <span class="text-[11px] text-slate-500 block mt-1">Format: JPG/PNG, ukuran maks. 2MB.</span>
                    </div>

                    <div class="pt-2">
                        <button type="submit" class="w-full py-3 px-4 rounded-xl bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-500 hover:to-indigo-500 text-white font-semibold text-sm shadow-xl shadow-cyan-600/30 flex items-center justify-center gap-2">
                            <i data-lucide="upload" class="w-4 h-4"></i>
                            <span>{{ $pembayaran->bukti_transfer_path ? 'Unggah Ulang Bukti Transfer' : 'Kirim Bukti Pembayaran' }}</span>
                        </button>
                    </div>
                </form>
            @else
                <div class="p-4 rounded-xl bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 text-xs text-center space-y-1">
                    <i data-lucide="check-circle" class="w-8 h-8 mx-auto text-emerald-400 mb-1"></i>
                    <div class="font-bold text-sm">Pembayaran Telah Diverifikasi Lunas</div>
                    <p class="text-emerald-200/80">Silakan lanjutkan untuk mencetak kartu ujian dan mengecek jadwal tes.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
