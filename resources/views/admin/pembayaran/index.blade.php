@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')
@section('header_title', 'Verifikasi Transaksi Pembayaran')

@section('admin_content')
<!-- Filter Tabs (Sesuai Frame Figma Pembayaran Portal Admin 104:2833) -->
<div class="flex items-center gap-2 mb-6 overflow-x-auto pb-1">
    @foreach(['menunggu_verifikasi' => 'Menunggu Verifikasi', 'terverifikasi' => 'Lunas', 'ditolak' => 'Ditolak', 'belum_bayar' => 'Belum Bayar', 'semua' => 'Seluruh Tagihan'] as $key => $label)
    <a href="{{ route('admin.pembayaran.index', ['status' => $key]) }}"
       class="px-4 py-2.5 rounded-2xl text-xs font-bold transition-all whitespace-nowrap {{ $status === $key ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'bg-white/80 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 border border-indigo-100/80' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<!-- Payments List Table Card -->
<div class="glass-card bg-white/85 rounded-3xl border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-indigo-50 text-slate-400 font-bold uppercase tracking-wider bg-indigo-50/30">
                    <th class="px-6 py-4">No. Invoice</th>
                    <th class="px-6 py-4">Nama Calon Siswa</th>
                    <th class="px-6 py-4">Nominal</th>
                    <th class="px-6 py-4">Metode Bayar</th>
                    <th class="px-6 py-4">Tanggal Transfer</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50/60">
                @forelse($pembayaranList as $p)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-6 py-4 font-mono font-bold text-indigo-600">{{ $p->invoice_number }}</td>
                    <td class="px-6 py-4">
                        <div class="text-slate-900 font-bold text-xs">{{ $p->pendaftaran->user->name ?? '-' }}</div>
                        <div class="text-[11px] text-slate-400 font-mono">{{ $p->pendaftaran->no_pendaftaran ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4 font-extrabold text-slate-900 font-mono">
                        Rp {{ number_format($p->nominal, 0, ',', '.') }}
                    </td>
                    <td class="px-6 py-4 text-slate-600 capitalize font-medium">
                        {{ str_replace('_', ' ', $p->metode_pembayaran ?? '-') }}
                    </td>
                    <td class="px-6 py-4 text-slate-500 font-mono">
                        {{ $p->tanggal_bayar ? (is_string($p->tanggal_bayar) ? \Carbon\Carbon::parse($p->tanggal_bayar)->format('d M Y') : $p->tanggal_bayar->format('d M Y')) : '-' }}
                    </td>
                    <td class="px-6 py-4">
                        <x-badge-status :status="$p->status" />
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            @if($p->bukti_transfer_path)
                            <a href="{{ asset('storage/' . $p->bukti_transfer_path) }}" target="_blank" class="p-2 rounded-xl bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 border border-slate-200/80 transition-all shadow-2xs" title="Lihat Struk Transfer">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            @endif

                            @if($p->status === 'menunggu_verifikasi')
                            <form action="{{ route('admin.pembayaran.verify', $p->id) }}" method="POST" class="inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="terverifikasi">
                                <button type="submit" class="p-2 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 transition-all cursor-pointer" title="Sahkan Lunas">
                                    <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                            <form action="{{ route('admin.pembayaran.verify', $p->id) }}" method="POST" class="inline" onsubmit="return confirm('Tolak konfirmasi pembayaran ini?')">
                                @csrf @method('PUT')
                                <input type="hidden" name="status" value="ditolak">
                                <input type="hidden" name="catatan_admin" value="Struk bukti transfer tidak valid atau dana belum masuk mutasi rekening.">
                                <button type="submit" class="p-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 transition-all cursor-pointer" title="Tolak">
                                    <i data-lucide="x-circle" class="w-4 h-4"></i>
                                </button>
                            </form>
                            @endif
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                        <i data-lucide="credit-card" class="w-10 h-10 mx-auto mb-2 text-slate-300"></i>
                        Tidak ada transaksi pembayaran dengan status ini.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pembayaranList->hasPages())
    <div class="px-6 py-4 border-t border-indigo-50">
        {{ $pembayaranList->links() }}
    </div>
    @endif
</div>
@endsection
