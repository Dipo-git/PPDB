@extends('layouts.admin')

@section('title', 'Dashboard Administrator')
@section('header_title', 'Ringkasan Portal PPDB')

@section('admin_content')
<!-- Metric Cards Row (Sesuai Frame Figma Dashboard Admin 104:1481) -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 sm:gap-6">
    <!-- Card 1: Total Pendaftar -->
    <div class="glass-card bg-white/85 rounded-3xl p-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] hover:shadow-md transition-all">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shadow-2xs">
                <i data-lucide="users" class="w-6 h-6"></i>
            </div>
            <span class="text-xs font-bold text-indigo-700 bg-indigo-50 px-3 py-1 rounded-full border border-indigo-200/80">
                Total
            </span>
        </div>
        <div class="text-3xl font-black text-slate-900 font-mono">{{ $totalPendaftar }}</div>
        <div class="text-xs font-semibold text-slate-500 mt-1">Calon Siswa Terdaftar</div>
    </div>

    <!-- Card 2: Menunggu Verifikasi Berkas -->
    <div class="glass-card bg-white/85 rounded-3xl p-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] hover:shadow-md transition-all">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center shadow-2xs">
                <i data-lucide="file-clock" class="w-6 h-6"></i>
            </div>
            <span class="text-xs font-bold text-amber-700 bg-amber-50 px-3 py-1 rounded-full border border-amber-200">
                Berkas
            </span>
        </div>
        <div class="text-3xl font-black text-slate-900 font-mono">{{ $menungguVerifikasi }}</div>
        <div class="text-xs font-semibold text-slate-500 mt-1">Perlu Cek Dokumen</div>
    </div>

    <!-- Card 3: Menunggu Verifikasi Pembayaran -->
    <div class="glass-card bg-white/85 rounded-3xl p-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] hover:shadow-md transition-all">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center shadow-2xs">
                <i data-lucide="credit-card" class="w-6 h-6"></i>
            </div>
            <span class="text-xs font-bold text-purple-700 bg-purple-50 px-3 py-1 rounded-full border border-purple-200">
                Keuangan
            </span>
        </div>
        <div class="text-3xl font-black text-slate-900 font-mono">{{ $pembayaranMenunggu }}</div>
        <div class="text-xs font-semibold text-slate-500 mt-1">Transfer Menunggu Verifikasi</div>
    </div>

    <!-- Card 4: Total Peserta Diterima -->
    <div class="glass-card bg-white/85 rounded-3xl p-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] hover:shadow-md transition-all">
        <div class="flex items-center justify-between mb-4">
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center shadow-2xs">
                <i data-lucide="award" class="w-6 h-6"></i>
            </div>
            <span class="text-xs font-bold text-emerald-700 bg-emerald-50 px-3 py-1 rounded-full border border-emerald-200">
                Lulus
            </span>
        </div>
        <div class="text-3xl font-black text-slate-900 font-mono">{{ $totalLulus }}</div>
        <div class="text-xs font-semibold text-slate-500 mt-1">Siswa Dinyatakan Diterima</div>
    </div>
</div>

<!-- Recent Applicants Table -->
<div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] mt-6">
    <div class="flex items-center justify-between pb-5 border-b border-indigo-50 mb-5">
        <div>
            <h3 class="text-base font-extrabold text-slate-900 flex items-center gap-2">
                <i data-lucide="list-ordered" class="w-5 h-5 text-indigo-600"></i>
                <span>5 Pendaftar Terbaru Masuk</span>
            </h3>
            <p class="text-xs text-slate-500 mt-0.5">Pantau data peserta yang baru menyelesaikan pengisian formulir pendaftaran.</p>
        </div>
        <a href="{{ route('admin.siswa.index') }}" class="px-4 py-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 text-xs font-bold transition-all flex items-center gap-1">
            <span>Buka Seluruh Peserta</span>
            <i data-lucide="arrow-right" class="w-3.5 h-3.5"></i>
        </a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-indigo-50 text-slate-400 font-bold uppercase tracking-wider">
                    <th class="pb-3 pr-4">No. Registrasi</th>
                    <th class="pb-3 pr-4">Nama Lengkap</th>
                    <th class="pb-3 pr-4">Program Keahlian</th>
                    <th class="pb-3 pr-4">Status Pendaftaran</th>
                    <th class="pb-3 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50/60">
                @forelse($recentPendaftar as $p)
                    <tr class="hover:bg-indigo-50/30 transition-colors">
                        <td class="py-3.5 pr-4 font-mono font-bold text-indigo-600">{{ $p->no_pendaftaran }}</td>
                        <td class="py-3.5 pr-4">
                            <div class="font-bold text-slate-900 text-xs">{{ $p->user?->name }}</div>
                            <div class="text-[10px] text-slate-400 font-mono">{{ $p->nisn ? 'NISN: ' . $p->nisn : $p->user?->email }}</div>
                        </td>
                        <td class="py-3.5 pr-4">
                            <span class="font-bold text-slate-700">{{ $p->jurusan?->kode ?? '-' }}</span>
                            <span class="text-[11px] text-slate-400 block">{{ $p->jurusan?->nama }}</span>
                        </td>
                        <td class="py-3.5 pr-4">
                            <x-badge-status :status="$p->status_pendaftaran" />
                        </td>
                        <td class="py-3.5 text-right">
                            <a href="{{ route('admin.siswa.show', $p->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 rounded-xl bg-slate-100 hover:bg-indigo-50 hover:text-indigo-600 text-slate-700 font-bold text-xs transition-all">
                                <span>Detail</span>
                                <i data-lucide="chevron-right" class="w-3.5 h-3.5"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-slate-400">
                            Belum ada calon peserta didik yang mendaftar.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
