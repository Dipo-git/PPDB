@extends('layouts.siswa')

@section('title', 'Unggah Berkas Persyaratan')
@section('header_title', 'Unggah Berkas Persyaratan PPDB')

@section('siswa_content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Header Banner -->
    <div class="glass-card rounded-2xl p-6 border border-white/10 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h1 class="text-xl font-bold text-white flex items-center gap-2">
                <i data-lucide="folder-check" class="w-5 h-5 text-cyan-400"></i>
                <span>Kelola Dokumen Persyaratan Pendaftaran</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">
                Unggah dokumen dalam format <strong class="text-slate-200">PDF, JPG, JPEG, atau PNG</strong> (Ukuran maksimal 2MB per file).
            </p>
        </div>
        <div class="text-xs px-3.5 py-1.5 rounded-full glass-card border border-cyan-500/30 text-cyan-300 font-semibold shrink-0 self-start sm:self-auto">
            {{ $berkas->count() }} dari 5 Dokumen Terunggah
        </div>
    </div>

    <!-- Grid Document Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach($jenisBerkas as $key => $info)
            @php
                $item = $berkas->get($key);
            @endphp
            <div class="glass-card rounded-2xl p-6 border border-white/10 flex flex-col justify-between space-y-5">
                <div>
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center space-x-2.5">
                            <div class="w-9 h-9 rounded-xl bg-indigo-500/20 text-indigo-400 flex items-center justify-center">
                                <i data-lucide="{{ in_array($key, ['pas_foto']) ? 'image' : 'file-text' }}" class="w-4 h-4"></i>
                            </div>
                            <div>
                                <h3 class="font-bold text-white text-sm">{{ $info['title'] }}</h3>
                                <p class="text-[11px] text-slate-400">{{ $info['desc'] }}</p>
                            </div>
                        </div>

                        @if($item)
                            <x-badge-status :status="$item->status_verifikasi" />
                        @else
                            <span class="inline-flex items-center px-2 py-0.5 rounded-full text-[11px] font-medium bg-slate-800 text-slate-400 border border-white/10">
                                Belum Diunggah
                            </span>
                        @endif
                    </div>

                    <!-- Uploaded Info Preview if exists -->
                    @if($item)
                        <div class="p-3 rounded-xl bg-white/5 border border-white/10 text-xs space-y-1">
                            <div class="flex items-center justify-between text-slate-300">
                                <span class="truncate max-w-[200px] font-medium" title="{{ $item->original_name }}">
                                    📎 {{ $item->original_name }}
                                </span>
                                <span class="text-slate-500 font-mono text-[10px]">
                                    {{ round($item->file_size / 1024, 1) }} KB
                                </span>
                            </div>

                            @if($item->catatan)
                                <div class="mt-2 p-2 rounded-lg bg-rose-500/10 border border-rose-500/30 text-rose-300 text-[11px]">
                                    <strong>Catatan Admin:</strong> {{ $item->catatan }}
                                </div>
                            @endif

                            <div class="pt-2 flex items-center gap-2">
                                <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" class="px-3 py-1.5 rounded-lg bg-white/10 hover:bg-white/20 text-slate-200 text-[11px] font-semibold transition-all flex items-center gap-1.5">
                                    <i data-lucide="eye" class="w-3 h-3 text-cyan-400"></i>
                                    <span>Lihat File</span>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Form Upload / Re-upload -->
                <form action="{{ route('siswa.berkas.upload') }}" method="POST" enctype="multipart/form-data" class="pt-3 border-t border-white/10">
                    @csrf
                    <input type="hidden" name="jenis_berkas" value="{{ $key }}">

                    <div class="flex items-center gap-2">
                        <input type="file" name="file_dokumen" required accept=".pdf,.jpg,.jpeg,.png"
                            class="block w-full text-xs text-slate-400 file:mr-2 file:py-1.5 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-indigo-600/30 file:text-indigo-300 hover:file:bg-indigo-600/50 cursor-pointer">

                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-cyan-600 hover:bg-cyan-500 text-white font-semibold text-xs shrink-0 flex items-center gap-1">
                            <i data-lucide="upload" class="w-3.5 h-3.5"></i>
                            <span>{{ $item ? 'Ganti' : 'Unggah' }}</span>
                        </button>
                    </div>
                </form>
            </div>
        @endforeach
    </div>
</div>
@endsection
