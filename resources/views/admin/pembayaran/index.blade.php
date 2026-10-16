@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')
@section('header_title', 'Verifikasi Pembayaran')

@section('admin_content')
<!-- Filter Tabs -->
<div class="flex items-center gap-2 mb-6 overflow-x-auto pb-1">
    @foreach(['menunggu_verifikasi' => 'Menunggu', 'terverifikasi' => 'Lunas', 'ditolak' => 'Ditolak', 'belum_bayar' => 'Belum Bayar', 'semua' => 'Semua'] as $key => $label)
    <a href="{{ route('admin.pembayaran.index', ['status' => $key]) }}"
       class="px-4 py-2 rounded-xl text-sm font-medium transition-all whitespace-nowrap {{ $status === $key ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<!-- Payments List -->
<div class="glass-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-white/10 text-slate-400 text-xs uppercase tracking-wider bg-white/[0.02]">
                    <th class="px-5 py-3.5">Invoice</th>
                    <th class="px-5 py-3.5">Siswa</th>
                    <th class="px-5 py-3.5">Nominal</th>
                    <th class="px-5 py-3.5">Metode</th>
                    <th class="px-5 py-3.5">Tgl Bayar</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pembayaranList as $p)
                <tr class="border-b border-white/5 hover:bg-white/[0.03] transition-colors">
                    <td class="px-5 py-3.5 font-mono text-xs text-indigo-300">{{ $p->invoice_number }}</td>
                    <td class="px-5 py-3.5">
                        <div class="text-white text-sm font-medium">{{ $p->pendaftaran->user->name ?? '-' }}</div>
                        <div class="text-xs text-slate-500">{{ $p->pendaftaran->no_pendaftaran ?? '-' }}</div>
                    </td>
                    <td class="px-5 py-3.5 text-white font-semibold">Rp {{ number_format($p->nominal, 0, ',', '.') }}</td>
                    <td class="px-5 py-3.5 text-xs text-slate-300 capitalize">{{ str_replace('_', ' ', $p->metode_pembayaran ?? '-') }}</td>
                    <td class="px-5 py-3.5 text-xs text-slate-400">{{ $p->tanggal_bayar ?? '-' }}</td>
                    <td class="px-5 py-3.5"><x-badge-status :status="$p->status" /></td>
                    <td class="px-5 py-3.5 text-center">
                        <div class="flex items-center justify-center gap-1">
                            @if($p->bukti_transfer_path)
                            <a href="{{ asset('storage/' . $p->bukti_transfer_path) }}" target="_blank" class="p-2 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-500/20" title="Lihat Bukti">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            @endif

                            @if($p->status === 'menunggu_verifikasi')
                            <form action="{{ route('admin.pembayaran.verify', $p->id) }}" method="POST" class="inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="terverifikasi">
                                <button type="submit" class="p-2 rounded-lg text-emerald-400 hover:text-white hover:bg-emerald-500/20" title="Verifikasi Lunas">
                                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.pembayaran.verify', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Tolak pembayaran ini?')">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="ditolak">
                                <input type="hidden" name="catatan_admin" value="Bukti pembayaran tidak valid atau tidak sesuai.">
                                <button type="submit" class="p-2 rounded-lg text-rose-400 hover:text-white hover:bg-rose-500/20" title="Tolak">
                                    <i data-lucide="x-circle" class="w-4 h-4"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-slate-500 text-sm">
                        <i data-lucide="credit-card" class="w-10 h-10 mx-auto mb-2 text-slate-600"></i>
                        Tidak ada data pembayaran untuk status ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pembayaranList->hasPages())
    <div class="px-5 py-4 border-t border-white/10">{{ $pembayaranList->links() }}</div>
    @endif
</div>
@endsection
