@props(['status', 'type' => 'pendaftaran'])

@php
    $statusMap = [
        // Pendaftaran
        'draft' => ['label' => 'Draft', 'bg' => 'bg-slate-500/20', 'text' => 'text-slate-300', 'border' => 'border-slate-500/30', 'icon' => 'file-edit'],
        'diajukan' => ['label' => 'Diajukan / Menunggu', 'bg' => 'bg-amber-500/20', 'text' => 'text-amber-300', 'border' => 'border-amber-500/30', 'icon' => 'clock'],
        'terverifikasi' => ['label' => 'Terverifikasi', 'bg' => 'bg-emerald-500/20', 'text' => 'text-emerald-300', 'border' => 'border-emerald-500/30', 'icon' => 'check-circle'],
        'ditolak' => ['label' => 'Ditolak', 'bg' => 'bg-rose-500/20', 'text' => 'text-rose-300', 'border' => 'border-rose-500/30', 'icon' => 'x-circle'],
        'selesai' => ['label' => 'Selesai', 'bg' => 'bg-indigo-500/20', 'text' => 'text-indigo-300', 'border' => 'border-indigo-500/30', 'icon' => 'award'],

        // Berkas
        'menunggu' => ['label' => 'Menunggu Verifikasi', 'bg' => 'bg-amber-500/20', 'text' => 'text-amber-300', 'border' => 'border-amber-500/30', 'icon' => 'clock'],
        'valid' => ['label' => 'Valid / Diterima', 'bg' => 'bg-emerald-500/20', 'text' => 'text-emerald-300', 'border' => 'border-emerald-500/30', 'icon' => 'check'],
        'perbaikan' => ['label' => 'Perlu Perbaikan', 'bg' => 'bg-rose-500/20', 'text' => 'text-rose-300', 'border' => 'border-rose-500/30', 'icon' => 'alert-triangle'],

        // Pembayaran
        'belum_bayar' => ['label' => 'Belum Bayar', 'bg' => 'bg-slate-500/20', 'text' => 'text-slate-300', 'border' => 'border-slate-500/30', 'icon' => 'wallet'],
        'menunggu_verifikasi' => ['label' => 'Menunggu Konfirmasi', 'bg' => 'bg-amber-500/20', 'text' => 'text-amber-300', 'border' => 'border-amber-500/30', 'icon' => 'clock-3'],

        // Seleksi
        'terjadwal' => ['label' => 'Terjadwal', 'bg' => 'bg-sky-500/20', 'text' => 'text-sky-300', 'border' => 'border-sky-500/30', 'icon' => 'calendar'],
        'hadir' => ['label' => 'Hadir Ujian', 'bg' => 'bg-emerald-500/20', 'text' => 'text-emerald-300', 'border' => 'border-emerald-500/30', 'icon' => 'user-check'],
        'tidak_hadir' => ['label' => 'Tidak Hadir', 'bg' => 'bg-rose-500/20', 'text' => 'text-rose-300', 'border' => 'border-rose-500/30', 'icon' => 'user-x'],
        'lulus' => ['label' => 'Lulus / Diterima', 'bg' => 'bg-emerald-500/20', 'text' => 'text-emerald-300', 'border' => 'border-emerald-500/30', 'icon' => 'sparkles'],
        'tidak_lulus' => ['label' => 'Tidak Lulus', 'bg' => 'bg-rose-500/20', 'text' => 'text-rose-300', 'border' => 'border-rose-500/30', 'icon' => 'x-circle'],
        'cadangan' => ['label' => 'Cadangan', 'bg' => 'bg-amber-500/20', 'text' => 'text-amber-300', 'border' => 'border-amber-500/30', 'icon' => 'help-circle'],

        // Daftar Ulang
        'belum' => ['label' => 'Belum Daftar Ulang', 'bg' => 'bg-slate-500/20', 'text' => 'text-slate-300', 'border' => 'border-slate-500/30', 'icon' => 'clock'],
        'diproses' => ['label' => 'Sedang Diproses', 'bg' => 'bg-sky-500/20', 'text' => 'text-sky-300', 'border' => 'border-sky-500/30', 'icon' => 'refresh-cw'],
    ];

    $cfg = $statusMap[$status] ?? ['label' => ucfirst($status), 'bg' => 'bg-slate-500/20', 'text' => 'text-slate-300', 'border' => 'border-slate-500/30', 'icon' => 'info'];
@endphp

<span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium border {{ $cfg['bg'] }} {{ $cfg['text'] }} {{ $cfg['border'] }} backdrop-blur-sm gap-1.5">
    <i data-lucide="{{ $cfg['icon'] }}" class="w-3.5 h-3.5"></i>
    <span>{{ $cfg['label'] }}</span>
</span>
