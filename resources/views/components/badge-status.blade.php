@props(['status', 'type' => 'pendaftaran'])

@php
    $statusMap = [
        // Pendaftaran
        'draft' => ['label' => 'Draft', 'bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'icon' => 'file-edit'],
        'diajukan' => ['label' => 'Sedang Diverifikasi', 'bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200', 'icon' => 'clock'],
        'terverifikasi' => ['label' => 'Terverifikasi', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'icon' => 'check-circle-2'],
        'ditolak' => ['label' => 'Ditolak', 'bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'icon' => 'x-circle'],
        'selesai' => ['label' => 'Selesai', 'bg' => 'bg-indigo-50', 'text' => 'text-indigo-700', 'border' => 'border-indigo-200', 'icon' => 'award'],

        // Berkas
        'menunggu' => ['label' => 'Sedang Proses', 'bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200', 'icon' => 'clock-3'],
        'valid' => ['label' => 'Sah / Diterima', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'icon' => 'check'],
        'perbaikan' => ['label' => 'Perlu Perbaikan', 'bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'icon' => 'alert-triangle'],

        // Pembayaran
        'belum_bayar' => ['label' => 'Belum Bayar', 'bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'icon' => 'wallet'],
        'menunggu_verifikasi' => ['label' => 'Menunggu Verifikasi', 'bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200', 'icon' => 'clock-3'],

        // Seleksi
        'terjadwal' => ['label' => 'Terjadwal', 'bg' => 'bg-sky-50', 'text' => 'text-sky-700', 'border' => 'border-sky-200', 'icon' => 'calendar'],
        'hadir' => ['label' => 'Hadir Ujian', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'icon' => 'user-check'],
        'tidak_hadir' => ['label' => 'Tidak Hadir', 'bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'icon' => 'user-x'],
        'lulus' => ['label' => 'Lulus Seleksi', 'bg' => 'bg-emerald-50', 'text' => 'text-emerald-700', 'border' => 'border-emerald-200', 'icon' => 'sparkles'],
        'tidak_lulus' => ['label' => 'Tidak Lulus', 'bg' => 'bg-rose-50', 'text' => 'text-rose-700', 'border' => 'border-rose-200', 'icon' => 'x-circle'],
        'cadangan' => ['label' => 'Cadangan', 'bg' => 'bg-amber-50', 'text' => 'text-amber-700', 'border' => 'border-amber-200', 'icon' => 'help-circle'],

        // Daftar Ulang
        'belum' => ['label' => 'Belum Konfirmasi', 'bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'icon' => 'clock'],
        'diproses' => ['label' => 'Sedang Diproses', 'bg' => 'bg-sky-50', 'text' => 'text-sky-700', 'border' => 'border-sky-200', 'icon' => 'refresh-cw'],
    ];

    $cfg = $statusMap[$status] ?? ['label' => ucfirst($status), 'bg' => 'bg-slate-100', 'text' => 'text-slate-700', 'border' => 'border-slate-200', 'icon' => 'info'];
@endphp

<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold border {{ $cfg['bg'] }} {{ $cfg['text'] }} {{ $cfg['border'] }} shadow-xs gap-1.5">
    <i data-lucide="{{ $cfg['icon'] }}" class="w-3.5 h-3.5"></i>
    <span>{{ $cfg['label'] }}</span>
</span>
