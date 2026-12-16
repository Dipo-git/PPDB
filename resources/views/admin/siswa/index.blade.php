@extends('layouts.admin')

@section('title', 'Data Calon Peserta')
@section('header_title', 'Master Data Calon Peserta Didik')

@section('admin_content')
<!-- Filter Bar (Sesuai Frame Figma Calon Peserta 104:5196) -->
<div class="glass-card bg-white/85 rounded-3xl p-5 sm:p-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] mb-6">
    <form method="GET" action="{{ route('admin.siswa.index') }}" class="flex flex-col md:flex-row gap-3">
        <div class="flex-1">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama siswa, email, NISN, atau No. Pendaftaran..." class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-xs sm:text-sm">
            </div>
        </div>
        <select name="jurusan_id" class="glass-input px-3.5 py-2.5 rounded-xl text-xs sm:text-sm min-w-[160px]">
            <option value="">Semua Jurusan</option>
            @foreach($jurusan as $j)
                <option value="{{ $j->id }}" {{ ($jurusanId ?? '') == $j->id ? 'selected' : '' }}>{{ $j->kode }} - {{ $j->nama }}</option>
            @endforeach
        </select>
        <select name="status" class="glass-input px-3.5 py-2.5 rounded-xl text-xs sm:text-sm min-w-[160px]">
            <option value="">Semua Status</option>
            <option value="draft" {{ ($status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="diajukan" {{ ($status ?? '') == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
            <option value="terverifikasi" {{ ($status ?? '') == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
            <option value="ditolak" {{ ($status ?? '') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            <option value="selesai" {{ ($status ?? '') == 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-all shadow-md shadow-indigo-600/20 flex items-center justify-center gap-1.5 cursor-pointer">
            <i data-lucide="filter" class="w-4 h-4"></i>
            <span>Saring Data</span>
        </button>
    </form>
</div>

<!-- Data Table Card -->
<div class="glass-card bg-white/85 rounded-3xl border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-indigo-50 text-slate-400 font-bold uppercase tracking-wider bg-indigo-50/30">
                    <th class="px-6 py-4">No. Pendaftaran</th>
                    <th class="px-6 py-4">Nama Lengkap</th>
                    <th class="px-6 py-4">Program Keahlian</th>
                    <th class="px-6 py-4">Jalur</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4">Tanggal Daftar</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50/60">
                @forelse($pendaftar as $p)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-6 py-4">
                        <span class="font-mono font-bold text-indigo-600">{{ $p->no_pendaftaran }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center font-bold text-xs shrink-0 border border-indigo-100">
                                {{ substr($p->user->name ?? '?', 0, 1) }}
                            </div>
                            <div>
                                <div class="text-slate-900 font-bold text-xs">{{ $p->user->name ?? '-' }}</div>
                                <div class="text-slate-400 text-[11px] font-mono">{{ $p->user->email ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-100/60">{{ $p->jurusan->kode ?? '-' }}</span>
                        <span class="text-[11px] text-slate-500 block mt-1">{{ $p->jurusan->nama ?? 'Belum Dipilih' }}</span>
                    </td>
                    <td class="px-6 py-4 text-slate-600 capitalize font-medium">{{ $p->jalur }}</td>
                    <td class="px-6 py-4"><x-badge-status :status="$p->status_pendaftaran" /></td>
                    <td class="px-6 py-4 text-slate-500 font-mono">{{ $p->tanggal_daftar ? (is_string($p->tanggal_daftar) ? \Carbon\Carbon::parse($p->tanggal_daftar)->format('d M Y') : $p->tanggal_daftar->format('d M Y')) : '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-1.5">
                            <a href="{{ route('admin.siswa.show', $p->id) }}" class="p-2 rounded-xl bg-slate-50 hover:bg-indigo-50 text-slate-600 hover:text-indigo-600 border border-slate-200/80 transition-all" title="Detail Siswa">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.siswa.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data calon peserta ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 rounded-xl bg-slate-50 hover:bg-rose-50 text-slate-400 hover:text-rose-600 border border-slate-200/80 transition-all cursor-pointer" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                        <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2 text-slate-300"></i>
                        Tidak ada data calon peserta didik yang cocok.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pendaftar->hasPages())
    <div class="p-5 border-t border-indigo-50">
        {{ $pendaftar->links() }}
    </div>
    @endif
</div>
@endsection
