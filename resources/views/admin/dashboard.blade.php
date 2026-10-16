@extends('layouts.admin')

@section('title', 'Dashboard Admin')
@section('header_title', 'Dashboard Statistik PPDB')

@section('admin_content')
<!-- Stats Cards Row -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
    <!-- Total Pendaftar -->
    <div class="glass-card glass-card-hover rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-indigo-600/20 flex items-center justify-center">
                <i data-lucide="users" class="w-5 h-5 text-indigo-400"></i>
            </div>
            <span class="text-xs font-medium text-indigo-400 bg-indigo-500/10 px-2.5 py-1 rounded-full">Total</span>
        </div>
        <div class="text-2xl font-bold text-white">{{ $totalPendaftar }}</div>
        <div class="text-xs text-slate-400 mt-1">Pendaftar Terdaftar</div>
    </div>

    <!-- Menunggu Verifikasi -->
    <div class="glass-card glass-card-hover rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-amber-600/20 flex items-center justify-center">
                <i data-lucide="clock" class="w-5 h-5 text-amber-400"></i>
            </div>
            <span class="text-xs font-medium text-amber-400 bg-amber-500/10 px-2.5 py-1 rounded-full">Pending</span>
        </div>
        <div class="text-2xl font-bold text-white">{{ $menungguVerifikasi }}</div>
        <div class="text-xs text-slate-400 mt-1">Menunggu Verifikasi</div>
    </div>

    <!-- Pembayaran Menunggu -->
    <div class="glass-card glass-card-hover rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-cyan-600/20 flex items-center justify-center">
                <i data-lucide="credit-card" class="w-5 h-5 text-cyan-400"></i>
            </div>
            <span class="text-xs font-medium text-cyan-400 bg-cyan-500/10 px-2.5 py-1 rounded-full">Bayar</span>
        </div>
        <div class="text-2xl font-bold text-white">{{ $pembayaranMenunggu }}</div>
        <div class="text-xs text-slate-400 mt-1">Pembayaran Menunggu</div>
    </div>

    <!-- Total Lulus -->
    <div class="glass-card glass-card-hover rounded-2xl p-5">
        <div class="flex items-center justify-between mb-3">
            <div class="w-11 h-11 rounded-xl bg-emerald-600/20 flex items-center justify-center">
                <i data-lucide="award" class="w-5 h-5 text-emerald-400"></i>
            </div>
            <span class="text-xs font-medium text-emerald-400 bg-emerald-500/10 px-2.5 py-1 rounded-full">Lulus</span>
        </div>
        <div class="text-2xl font-bold text-white">{{ $totalLulus }}</div>
        <div class="text-xs text-slate-400 mt-1">Peserta Diterima</div>
    </div>
</div>

<!-- Charts Row -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mt-6">
    <!-- Bar Chart: Pendaftar per Jurusan -->
    <div class="glass-card rounded-2xl p-6">
        <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
            <i data-lucide="bar-chart-3" class="w-4 h-4 text-indigo-400"></i>
            Pendaftar per Jurusan
        </h3>
        <div class="relative h-64">
            <canvas id="chartJurusan"></canvas>
        </div>
    </div>

    <!-- Doughnut Chart: Jalur Pendaftaran -->
    <div class="glass-card rounded-2xl p-6">
        <h3 class="text-sm font-semibold text-white mb-4 flex items-center gap-2">
            <i data-lucide="pie-chart" class="w-4 h-4 text-cyan-400"></i>
            Distribusi Jalur Masuk
        </h3>
        <div class="relative h-64 flex items-center justify-center">
            <canvas id="chartJalur"></canvas>
        </div>
    </div>
</div>

<!-- Recent Applicants Table -->
<div class="glass-card rounded-2xl p-6 mt-6">
    <div class="flex items-center justify-between mb-5">
        <h3 class="text-sm font-semibold text-white flex items-center gap-2">
            <i data-lucide="list" class="w-4 h-4 text-indigo-400"></i>
            5 Pendaftar Terbaru
        </h3>
        <a href="{{ route('admin.siswa.index') }}" class="text-xs text-indigo-400 hover:text-indigo-300 font-medium">Lihat Semua →</a>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-white/10 text-slate-400 text-xs uppercase tracking-wider">
                    <th class="pb-3 pr-4">No. Pendaftaran</th>
                    <th class="pb-3 pr-4">Nama</th>
                    <th class="pb-3 pr-4">Jurusan</th>
                    <th class="pb-3 pr-4">Status</th>
                    <th class="pb-3 pr-4">Tanggal</th>
                    <th class="pb-3">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($recentApplicants as $p)
                <tr class="border-b border-white/5 hover:bg-white/[0.03] transition-colors">
                    <td class="py-3 pr-4">
                        <span class="font-mono text-xs text-indigo-300">{{ $p->no_pendaftaran }}</span>
                    </td>
                    <td class="py-3 pr-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold shrink-0">
                                {{ substr($p->user->name ?? '?', 0, 1) }}
                            </div>
                            <div>
                                <div class="text-white font-medium text-sm">{{ $p->user->name ?? '-' }}</div>
                                <div class="text-slate-500 text-xs">{{ $p->user->email ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="py-3 pr-4">
                        <span class="text-xs px-2 py-1 rounded-md bg-cyan-500/10 text-cyan-300 font-medium">{{ $p->jurusan->kode ?? '-' }}</span>
                    </td>
                    <td class="py-3 pr-4">
                        <x-badge-status :status="$p->status_pendaftaran" />
                    </td>
                    <td class="py-3 pr-4 text-xs text-slate-400">{{ $p->tanggal_daftar?->format('d M Y') ?? '-' }}</td>
                    <td class="py-3">
                        <a href="{{ route('admin.siswa.show', $p->id) }}" class="text-xs text-indigo-400 hover:text-indigo-300 font-medium">Detail</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="py-8 text-center text-slate-500 text-sm">Belum ada data pendaftar.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Bar Chart - Pendaftar per Jurusan
    const ctxBar = document.getElementById('chartJurusan');
    if (ctxBar) {
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: @json($chartJurusanLabels),
                datasets: [{
                    label: 'Jumlah Pendaftar',
                    data: @json($chartJurusanData),
                    backgroundColor: ['rgba(99,102,241,0.6)', 'rgba(6,182,212,0.6)', 'rgba(168,85,247,0.6)', 'rgba(236,72,153,0.6)'],
                    borderColor: ['rgba(99,102,241,1)', 'rgba(6,182,212,1)', 'rgba(168,85,247,1)', 'rgba(236,72,153,1)'],
                    borderWidth: 1,
                    borderRadius: 8,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8', font: { size: 11 } } },
                    y: { beginAtZero: true, grid: { color: 'rgba(255,255,255,0.05)' }, ticks: { color: '#94a3b8', font: { size: 11 }, stepSize: 1 } }
                }
            }
        });
    }

    // Doughnut Chart - Jalur Masuk
    const ctxDoughnut = document.getElementById('chartJalur');
    const jalurRaw = @json($jalurData);
    if (ctxDoughnut && Object.keys(jalurRaw).length > 0) {
        new Chart(ctxDoughnut, {
            type: 'doughnut',
            data: {
                labels: Object.keys(jalurRaw).map(k => k.charAt(0).toUpperCase() + k.slice(1)),
                datasets: [{
                    data: Object.values(jalurRaw),
                    backgroundColor: ['rgba(99,102,241,0.7)', 'rgba(6,182,212,0.7)', 'rgba(245,158,11,0.7)', 'rgba(16,185,129,0.7)'],
                    borderColor: 'rgba(11,15,25,1)',
                    borderWidth: 3,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '65%',
                plugins: {
                    legend: { position: 'bottom', labels: { color: '#94a3b8', font: { size: 11 }, padding: 16, usePointStyle: true, pointStyleWidth: 10 } }
                }
            }
        });
    } else if (ctxDoughnut) {
        ctxDoughnut.parentElement.innerHTML = '<div class="flex items-center justify-center h-full text-slate-500 text-sm">Belum ada data jalur pendaftaran.</div>';
    }
});
</script>
@endpush
@endsection
