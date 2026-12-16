@extends('layouts.siswa')

@section('title', 'Tagihan & Pembayaran')
@section('header_title', 'Tagihan & Bukti Pembayaran')

@section('siswa_content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Header Banner -->
    <div class="glass-card bg-gradient-to-r from-indigo-50/90 via-white/80 to-purple-50/70 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-100/80 text-indigo-700 border border-indigo-200/80 mb-2 gap-1.5">
                <i data-lucide="receipt" class="w-3.5 h-3.5"></i>
                <span>TAGIHAN BIAYA PENDAFTARAN</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                Pembayaran Seleksi PPDB
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-lg leading-relaxed">
                Pembayaran biaya administrasi pendaftaran & tes seleksi untuk penerbitan Kartu Tanda Peserta Ujian.
            </p>
        </div>

        <div class="text-left sm:text-right bg-white/90 border border-indigo-100 rounded-2xl p-4 shrink-0 shadow-2xs">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Status Pembayaran</span>
            <span class="mt-1 block">
                <x-badge-status :status="$pembayaran?->status ?? 'belum_bayar'" />
            </span>
        </div>
    </div>

    @if(!$isBerkasVerified && $pembayaran?->status === 'belum_bayar')
        <!-- LOCKED STATE: Berkas Belum Diverifikasi -->
        <div class="glass-card bg-white/90 rounded-3xl p-8 sm:p-12 border border-amber-200/90 text-center space-y-5 shadow-sm">
            <div class="w-16 h-16 rounded-3xl bg-amber-100 text-amber-600 mx-auto flex items-center justify-center shadow-inner">
                <i data-lucide="lock" class="w-8 h-8"></i>
            </div>

            <div class="space-y-2">
                <h2 class="text-xl sm:text-2xl font-black text-slate-900">Pembayaran Belum Dibuka</h2>
                <p class="text-xs sm:text-sm text-slate-600 max-w-lg mx-auto leading-relaxed">
                    Sesuai alur pendaftaran, pembayaran biaya registrasi hanya dapat dilakukan setelah seluruh <strong>5 dokumen berkas persyaratan</strong> diverifikasi dan dinyatakan <span class="text-emerald-600 font-bold">VALID</span> oleh panitia.
                </p>
            </div>

            <div class="inline-flex items-center gap-3 bg-amber-50 border border-amber-200 text-amber-900 text-xs px-5 py-3 rounded-2xl font-semibold">
                <i data-lucide="clock" class="w-4 h-4 text-amber-600 shrink-0"></i>
                <span>Status Berkas Anda: <strong class="capitalize">{{ $pendaftaran->status_pendaftaran }}</strong> ({{ $berkasValidCount }}/5 berkas sah)</span>
            </div>

            <div class="pt-3">
                <a href="{{ route('siswa.berkas.index') }}" class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs shadow-md shadow-indigo-600/20 transition-all">
                    <i data-lucide="folder-check" class="w-4 h-4"></i>
                    <span>Cek Kelengkapan Berkas Saya</span>
                </a>
            </div>
        </div>
    @else
        <!-- UNLOCKED / ACTIVE PAYMENT INTERFACE -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">

            <!-- Left 7 cols: Invoice & Payment Methods (Transfer Bank vs QRIS) -->
            <div class="lg:col-span-7 space-y-6">
                <!-- Tagihan Card -->
                <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-7 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] space-y-4">
                    <div class="flex items-center justify-between pb-3 border-b border-indigo-50">
                        <h2 class="text-xs font-bold uppercase tracking-wider text-indigo-900">
                            Rincian Tagihan Pendaftaran
                        </h2>
                        <span class="text-[11px] font-mono font-bold text-indigo-600 bg-indigo-50 px-2.5 py-0.5 rounded-lg border border-indigo-100">
                            {{ $pembayaran->invoice_number }}
                        </span>
                    </div>

                    <div class="space-y-2.5 text-xs">
                        <div class="flex justify-between py-1.5 border-b border-indigo-50/70">
                            <span class="text-slate-500">Nama Calon Siswa</span>
                            <span class="font-bold text-slate-800">{{ auth()->user()->name }}</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-indigo-50/70">
                            <span class="text-slate-500">Program Keahlian</span>
                            <span class="font-bold text-slate-800">{{ $pembayaran->pendaftaran?->jurusan?->nama ?? 'Pilihan Jurusan' }}</span>
                        </div>
                        <div class="flex justify-between py-1.5 border-b border-indigo-50/70">
                            <span class="text-slate-500">Keterangan Biaya</span>
                            <span class="text-slate-700">Administrasi Registrasi & Tes Seleksi</span>
                        </div>
                        <div class="flex justify-between items-center py-2.5 bg-indigo-50/60 p-4 rounded-2xl border border-indigo-100/60 mt-2">
                            <span class="text-slate-800 font-bold">Total Pembayaran</span>
                            <span class="text-indigo-600 font-mono text-xl font-extrabold">Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Payment Channel Selector (Tabs) -->
                <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-7 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] space-y-5">
                    <div class="flex items-center justify-between">
                        <h3 class="text-xs font-bold uppercase tracking-wider text-indigo-900">
                            Pilih Metode Pembayaran
                        </h3>
                        <span class="text-[10px] text-slate-400 font-semibold">Resmi & Terverifikasi</span>
                    </div>

                    <!-- Channel Toggle Buttons -->
                    <div class="grid grid-cols-2 gap-3 p-1 rounded-2xl bg-slate-100/80 border border-slate-200/80">
                        <button type="button" id="tabQrisBtn" onclick="switchMethod('qris')" class="py-2.5 px-4 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 bg-white text-indigo-700 shadow-sm">
                            <i data-lucide="qr-code" class="w-4 h-4"></i>
                            <span>QRIS (Barcode)</span>
                        </button>
                        <button type="button" id="tabBankBtn" onclick="switchMethod('bank')" class="py-2.5 px-4 rounded-xl text-xs font-bold transition-all flex items-center justify-center gap-2 text-slate-600 hover:text-slate-900">
                            <i data-lucide="credit-card" class="w-4 h-4"></i>
                            <span>Transfer Bank (VA)</span>
                        </button>
                    </div>

                    <!-- VIEW 1: QRIS Barcode Box (Sesuai Permintaan User) -->
                    <div id="methodQrisBox" class="space-y-4">
                        <div class="p-6 rounded-3xl bg-gradient-to-b from-slate-900 via-slate-800 to-indigo-950 text-white text-center shadow-lg border border-slate-700 space-y-4">
                            <!-- QRIS Header -->
                            <div class="flex items-center justify-between border-b border-white/10 pb-3">
                                <div class="text-left">
                                    <span class="text-[10px] tracking-widest uppercase font-mono text-indigo-300 block">PEMBAYARAN DIGITAL RESMI</span>
                                    <span class="font-extrabold text-sm tracking-tight text-white">QRIS STANDAR NASIONAL</span>
                                </div>
                                <span class="px-2 py-0.5 rounded-md bg-emerald-500/20 text-emerald-300 border border-emerald-500/30 text-[10px] font-mono font-bold">
                                    NMID: ID1026023456789
                                </span>
                            </div>

                            <!-- QR Code Container -->
                            <div class="bg-white p-4 rounded-2xl inline-block shadow-xl border-4 border-indigo-500/30 mx-auto">
                                <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=00020101021126580016ID.CO.QRIS.WWW01189360091800000000000215PPDB-2026-UNGGULAN52045812530336054061500005802ID5912SMK-UNGGULAN6007BANDUNG6304ABCD" 
                                    alt="QRIS Barcode Pembayaran PPDB" 
                                    class="w-48 h-48 sm:w-52 sm:h-52 object-contain mx-auto rounded-lg">
                            </div>

                            <div class="space-y-1">
                                <p class="text-sm font-bold text-white tracking-wide">SMK UNGGULAN PPDB 2026</p>
                                <p class="text-xs text-indigo-200">Scan melalui BCA Mobile, Livin Mandiri, BRImo, GoPay, OVO, Dana, ShopeePay</p>
                                <div class="pt-1">
                                    <span class="text-xs font-mono font-bold bg-white/10 px-3 py-1 rounded-full text-indigo-300">
                                        Nominal Tepat: Rp {{ number_format($pembayaran->nominal, 0, ',', '.') }}
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="p-4 rounded-2xl bg-indigo-50/70 border border-indigo-100 text-xs text-slate-700 space-y-2">
                            <span class="font-bold text-indigo-950 flex items-center gap-1.5">
                                <i data-lucide="check-circle-2" class="w-4 h-4 text-indigo-600"></i>
                                <span>Langkah Pembayaran QRIS:</span>
                            </span>
                            <ol class="list-decimal list-inside space-y-1 text-slate-600 pl-1 leading-relaxed">
                                <li>Buka aplikasi Mobile Banking atau E-Wallet pilihan Anda.</li>
                                <li>Pilih menu <strong>Scan / Bayar QRIS</strong> lalu arahkan kamera ke barcode di atas.</li>
                                <li>Pastikan nama merchant adalah <strong>SMK UNGGULAN PPDB</strong> dan nominal sesuai tagihan.</li>
                                <li>Simpan bukti tangkapan layar (screenshot struk) untuk diunggah di formulir sebelah kanan.</li>
                            </ol>
                        </div>
                    </div>

                    <!-- VIEW 2: Transfer Bank Rekening -->
                    <div id="methodBankBox" class="hidden space-y-3">
                        <div class="p-4 rounded-2xl bg-slate-50 border border-indigo-100 flex items-center justify-between">
                            <div>
                                <span class="font-bold text-slate-900 block text-sm">Bank BNI (Virtual Account)</span>
                                <span class="font-mono text-indigo-600 font-extrabold text-base tracking-wide" id="vaBni">988 1234 5678 9012</span>
                                <span class="text-[11px] text-slate-500 block">Atas Nama: PPDB SMK Unggulan</span>
                            </div>
                            <button type="button" onclick="copyText('988123456789012')" class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-indigo-700 text-xs font-bold transition-all shadow-2xs">
                                Salin
                            </button>
                        </div>

                        <div class="p-4 rounded-2xl bg-slate-50 border border-indigo-100 flex items-center justify-between">
                            <div>
                                <span class="font-bold text-slate-900 block text-sm">Bank Mandiri</span>
                                <span class="font-mono text-indigo-600 font-extrabold text-base tracking-wide" id="vaMandiri">130 00 1234567 8</span>
                                <span class="text-[11px] text-slate-500 block">Atas Nama: PPDB SMK Unggulan</span>
                            </div>
                            <button type="button" onclick="copyText('1300012345678')" class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-indigo-700 text-xs font-bold transition-all shadow-2xs">
                                Salin
                            </button>
                        </div>

                        <div class="text-[11px] text-slate-500 bg-amber-50/80 border border-amber-200/80 p-3 rounded-xl flex items-start gap-2">
                            <i data-lucide="info" class="w-4 h-4 text-amber-600 shrink-0 mt-0.5"></i>
                            <span>Mohon cantumkan No. Pendaftaran (<strong class="font-mono">{{ $pembayaran->pendaftaran?->no_pendaftaran }}</strong>) pada berita transfer bank.</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right 5 cols: Form Upload Bukti Transfer -->
            <div class="lg:col-span-5 space-y-6">
                <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-7 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] space-y-5 flex flex-col justify-between">
                    <div>
                        <div class="flex items-center justify-between pb-3 border-b border-indigo-50">
                            <h2 class="text-xs font-bold uppercase tracking-wider text-indigo-900">
                                Konfirmasi & Unggah Bukti
                            </h2>
                            <x-badge-status :status="$pembayaran->status" />
                        </div>

                        @if($pembayaran->bukti_transfer_path)
                            <div class="mt-4 p-4 rounded-2xl bg-slate-50 border border-indigo-100 space-y-3">
                                <div>
                                    <span class="text-xs font-bold text-slate-700 block mb-1.5">Foto Struk Pembayaran Terunggah:</span>
                                    <a href="{{ asset('storage/' . $pembayaran->bukti_transfer_path) }}" target="_blank" class="block rounded-xl overflow-hidden border border-indigo-200/80 hover:opacity-90 transition-opacity shadow-xs">
                                        <img src="{{ asset('storage/' . $pembayaran->bukti_transfer_path) }}" alt="Bukti Transfer" class="w-full h-44 object-cover">
                                    </a>
                                </div>

                                @if($pembayaran->catatan_admin)
                                    <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                                        <strong>Catatan Bagian Keuangan:</strong> {{ $pembayaran->catatan_admin }}
                                    </div>
                                @endif
                            </div>
                        @endif

                        @if($pembayaran->status !== 'terverifikasi')
                            <form action="{{ route('siswa.pembayaran.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-4 mt-4">
                                @csrf

                                <div>
                                    <label for="metode_pembayaran" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                        Metode Yang Digunakan <span class="text-rose-500">*</span>
                                    </label>
                                    <select id="metode_pembayaran" name="metode_pembayaran" required class="glass-input w-full px-4 py-2.5 rounded-xl text-sm font-medium">
                                        <option value="qris_manual" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) === 'qris_manual' ? 'selected' : '' }}>QRIS / E-Wallet (Scan Barcode)</option>
                                        <option value="transfer_bank" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) === 'transfer_bank' ? 'selected' : '' }}>Transfer Bank (Virtual Account / Rekening)</option>
                                        <option value="tunai" {{ old('metode_pembayaran', $pembayaran->metode_pembayaran) === 'tunai' ? 'selected' : '' }}>Tunai Langsung di Loket Sekolah</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="tanggal_bayar" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                        Tanggal Transaksi <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="date" id="tanggal_bayar" name="tanggal_bayar" 
                                        value="{{ old('tanggal_bayar', $pembayaran->tanggal_bayar ? (is_string($pembayaran->tanggal_bayar) ? $pembayaran->tanggal_bayar : $pembayaran->tanggal_bayar->format('Y-m-d')) : date('Y-m-d')) }}" required
                                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm">
                                </div>

                                <div>
                                    <label for="bukti_transfer" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                                        Unggah Foto / Screenshot Bukti Struk <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="file" id="bukti_transfer" name="bukti_transfer" required accept=".jpg,.jpeg,.png"
                                        class="block w-full text-xs text-slate-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer border border-slate-200 rounded-xl bg-slate-50 p-1">
                                    <p class="text-[11px] text-slate-400 mt-1">Format: JPG, JPEG, PNG (Maksimal 2MB)</p>
                                </div>

                                <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white font-extrabold text-xs shadow-lg shadow-indigo-600/25 hover:shadow-indigo-600/35 transition-all flex items-center justify-center space-x-2 cursor-pointer mt-4">
                                    <i data-lucide="upload-cloud" class="w-4 h-4"></i>
                                    <span>{{ $pembayaran->bukti_transfer_path ? 'Unggah Ulang Bukti Pembayaran' : 'Kirim Bukti Pembayaran' }}</span>
                                </button>
                            </form>
                        @else
                            <div class="mt-4 p-5 rounded-2xl bg-emerald-50 border border-emerald-200 text-center space-y-3">
                                <div class="w-12 h-12 rounded-2xl bg-emerald-500 text-white flex items-center justify-center mx-auto shadow-sm">
                                    <i data-lucide="shield-check" class="w-6 h-6"></i>
                                </div>
                                <h4 class="font-extrabold text-emerald-900 text-base">Pembayaran Lunas & Sah</h4>
                                <p class="text-xs text-emerald-700 leading-relaxed">
                                    Terima kasih! Verifikasi keuangan telah selesai. Silakan lanjutkan untuk melihat jadwal ujian dan mencetak Kartu Peserta Ujian Seleksi Anda.
                                </p>
                                <div class="pt-2">
                                    <a href="{{ route('siswa.seleksi.kartu') }}" class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md transition-all">
                                        <i data-lucide="printer" class="w-4 h-4"></i>
                                        <span>Lihat & Cetak Kartu Ujian</span>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>

                    <div class="pt-4 border-t border-indigo-50 flex items-center justify-between text-xs">
                        <a href="{{ route('siswa.dashboard') }}" class="font-bold text-slate-500 hover:text-indigo-600 inline-flex items-center gap-1">
                            <i data-lucide="arrow-left" class="w-3.5 h-3.5"></i>
                            <span>Kembali ke Dashboard</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
    function switchMethod(method) {
        const qrisBox = document.getElementById('methodQrisBox');
        const bankBox = document.getElementById('methodBankBox');
        const qrisBtn = document.getElementById('tabQrisBtn');
        const bankBtn = document.getElementById('tabBankBtn');
        const selectMetode = document.getElementById('metode_pembayaran');

        if (method === 'qris') {
            qrisBox.classList.remove('hidden');
            bankBox.classList.add('hidden');
            qrisBtn.classList.add('bg-white', 'text-indigo-700', 'shadow-sm');
            qrisBtn.classList.remove('text-slate-600');
            bankBtn.classList.remove('bg-white', 'text-indigo-700', 'shadow-sm');
            bankBtn.classList.add('text-slate-600');
            if (selectMetode) selectMetode.value = 'qris_manual';
        } else {
            bankBox.classList.remove('hidden');
            qrisBox.classList.add('hidden');
            bankBtn.classList.add('bg-white', 'text-indigo-700', 'shadow-sm');
            bankBtn.classList.remove('text-slate-600');
            qrisBtn.classList.remove('bg-white', 'text-indigo-700', 'shadow-sm');
            qrisBtn.classList.add('text-slate-600');
            if (selectMetode) selectMetode.value = 'transfer_bank';
        }
    }

    function copyText(val) {
        navigator.clipboard.writeText(val).then(() => {
            alert('Nomor rekening berhasil disalin: ' + val);
        });
    }
</script>
@endsection
