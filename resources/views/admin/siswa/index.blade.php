@extends('layouts.admin')

@section('title', 'Data Calon Siswa')
@section('header_title', 'Data Calon Peserta Didik')

@section('admin_content')
<!-- Filter Bar -->
<div class="glass-card rounded-2xl p-5 mb-6">
    <form method="GET" action="{{ route('admin.siswa.index') }}" class="flex flex-col md:flex-row gap-3">
        <div class="flex-1">
            <div class="relative">
                <i data-lucide="search" class="absolute left-3.5 top-1/2 -translate-y-1/2 w-4 h-4 text-slate-400"></i>
                <input type="text" name="search" value="{{ $search ?? '' }}" placeholder="Cari nama, email, NISN, atau No. Pendaftaran..." class="glass-input w-full pl-10 pr-4 py-2.5 rounded-xl text-sm">
            </div>
        </div>
        <select name="jurusan_id" class="glass-input px-3.5 py-2.5 rounded-xl text-sm min-w-[160px]">
            <option value="">Semua Jurusan</option>
            @foreach($jurusan as $j)
                <option value="{{ $j->id }}" {{ ($jurusanId ?? '') == $j->id ? 'selected' : '' }}>{{ $j->kode }} - {{ $j->nama }}</option>
            @endforeach
        </select>
        <select name="status" class="glass-input px-3.5 py-2.5 rounded-xl text-sm min-w-[160px]">
            <option value="">Semua Status</option>
            <option value="draft" {{ ($status ?? '') == 'draft' ? 'selected' : '' }}>Draft</option>
            <option value="diajukan" {{ ($status ?? '') == 'diajukan' ? 'selected' : '' }}>Diajukan</option>
            <option value="terverifikasi" {{ ($status ?? '') == 'terverifikasi' ? 'selected' : '' }}>Terverifikasi</option>
            <option value="ditolak" {{ ($status ?? '') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            <option value="selesai" {{ ($status ?? '') == 'selesai' ? 'selected' : '' }}>Selesai</option>
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition-all shadow-lg shadow-indigo-500/25">
            <i data-lucide="filter" class="w-4 h-4 inline mr-1"></i>Filter
        </button>
    </form>
</div>

<!-- Data Table -->
<div class="glass-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-white/10 text-slate-400 text-xs uppercase tracking-wider bg-white/[0.02]">
                    <th class="px-5 py-3.5">No. Pendaftaran</th>
                    <th class="px-5 py-3.5">Nama Lengkap</th>
                    <th class="px-5 py-3.5">Jurusan</th>
                    <th class="px-5 py-3.5">Jalur</th>
                    <th class="px-5 py-3.5">Status</th>
                    <th class="px-5 py-3.5">Tanggal Daftar</th>
                    <th class="px-5 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pendaftar as $p)
                <tr class="border-b border-white/5 hover:bg-white/[0.03] transition-colors">
                    <td class="px-5 py-3.5">
                        <span class="font-mono text-xs text-indigo-300">{{ $p->no_pendaftaran }}</span>
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="flex items-center gap-3">
                            <div class="w-8 h-8 rounded-full bg-gradient-to-tr from-indigo-500 to-purple-600 flex items-center justify-center text-white text-xs font-bold shrink-0">
                                {{ substr($p->user->name ?? '?', 0, 1) }}
                            </div>
                            <div>
                                <div class="text-white font-medium">{{ $p->user->name ?? '-' }}</div>
                                <div class="text-slate-500 text-xs">{{ $p->user->email ?? '-' }}</div>
                            </div>
                        </div>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="text-xs px-2 py-1 rounded-md bg-cyan-500/10 text-cyan-300 font-medium">{{ $p->jurusan->kode ?? '-' }}</span>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-300 capitalize">{{ $p->jalur }}</td>
                    <td class="px-5 py-3.5"><x-badge-status :status="$p->status_pendaftaran" /></td>
                    <td class="px-5 py-3.5 text-xs text-slate-400">{{ $p->tanggal_daftar?->format('d M Y') ?? '-' }}</td>
                    <td class="px-5 py-3.5 text-center">
                        <div class="flex items-center justify-center gap-1">
                            <a href="{{ route('admin.siswa.show', $p->id) }}" class="p-2 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-500/20 transition-all" title="Detail">
                                <i data-lucide="eye" class="w-4 h-4"></i>
                            </a>
                            <form action="{{ route('admin.siswa.destroy', $p->id) }}" method="POST" onsubmit="return confirm('Yakin hapus data ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="p-2 rounded-lg text-rose-400 hover:text-white hover:bg-rose-500/20 transition-all" title="Hapus">
                                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-slate-500 text-sm">
                        <i data-lucide="inbox" class="w-10 h-10 mx-auto mb-2 text-slate-600"></i>
                        Tidak ada data calon siswa yang ditemukan.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($pendaftar->hasPages())
    <div class="px-5 py-4 border-t border-white/10">
        {{ $pendaftar->links() }}
    </div>
    @endif
</div>
@endsection
