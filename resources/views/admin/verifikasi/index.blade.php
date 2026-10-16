@extends('layouts.admin')

@section('title', 'Verifikasi Berkas')
@section('header_title', 'Verifikasi Dokumen Berkas')

@section('admin_content')
<!-- Filter Tabs -->
<div class="flex items-center gap-2 mb-6 overflow-x-auto pb-1">
    @foreach(['menunggu' => 'Menunggu', 'valid' => 'Valid', 'perbaikan' => 'Perbaikan', 'semua' => 'Semua'] as $key => $label)
    <a href="{{ route('admin.verifikasi.index', ['status' => $key]) }}"
       class="px-4 py-2 rounded-xl text-sm font-medium transition-all whitespace-nowrap {{ $status === $key ? 'bg-indigo-600/30 text-white border border-indigo-500/40 shadow-lg shadow-indigo-500/20' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-transparent' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<!-- Documents List -->
<div class="space-y-4">
    @forelse($berkasList as $berkas)
    <div class="glass-card rounded-2xl p-5">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4 flex-1 min-w-0">
                <div class="w-12 h-12 rounded-xl {{ $berkas->status_verifikasi === 'valid' ? 'bg-emerald-500/15' : ($berkas->status_verifikasi === 'perbaikan' ? 'bg-rose-500/15' : 'bg-amber-500/15') }} flex items-center justify-center shrink-0">
                    <i data-lucide="{{ $berkas->mime_type && str_contains($berkas->mime_type, 'pdf') ? 'file-text' : 'image' }}" class="w-5 h-5 {{ $berkas->status_verifikasi === 'valid' ? 'text-emerald-400' : ($berkas->status_verifikasi === 'perbaikan' ? 'text-rose-400' : 'text-amber-400') }}"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap">
                        <span class="text-sm font-semibold text-white uppercase">{{ $berkas->jenis_berkas }}</span>
                        <x-badge-status :status="$berkas->status_verifikasi" />
                    </div>
                    <div class="text-xs text-slate-400 mt-0.5">
                        {{ $berkas->pendaftaran->user->name ?? '-' }} • {{ $berkas->pendaftaran->no_pendaftaran ?? '-' }} • {{ $berkas->original_name }}
                    </div>
                    @if($berkas->catatan)
                    <div class="text-xs text-amber-300/80 mt-1 italic">Catatan: {{ $berkas->catatan }}</div>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <a href="{{ asset('storage/' . $berkas->file_path) }}" target="_blank" class="px-3 py-2 rounded-xl text-xs font-medium text-indigo-300 border border-indigo-500/30 hover:bg-indigo-500/10 transition-all inline-flex items-center gap-1.5">
                    <i data-lucide="eye" class="w-3.5 h-3.5"></i> Preview
                </a>

                @if($berkas->status_verifikasi !== 'valid')
                <form action="{{ route('admin.verifikasi.verify', $berkas->id) }}" method="POST" class="inline">
                    @csrf @method('PUT')
                    <input type="hidden" name="status_verifikasi" value="valid">
                    <button type="submit" class="px-3 py-2 rounded-xl text-xs font-semibold bg-emerald-600 hover:bg-emerald-500 text-white transition-all inline-flex items-center gap-1.5 shadow-lg shadow-emerald-500/20">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i> Valid
                    </button>
                </form>
                @endif

                @if($berkas->status_verifikasi !== 'perbaikan')
                <button onclick="openRevisiModal({{ $berkas->id }})" class="px-3 py-2 rounded-xl text-xs font-medium text-rose-300 border border-rose-500/30 hover:bg-rose-500/10 transition-all inline-flex items-center gap-1.5">
                    <i data-lucide="x" class="w-3.5 h-3.5"></i> Revisi
                </button>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="glass-card rounded-2xl p-12 text-center">
        <i data-lucide="file-check-2" class="w-12 h-12 text-slate-600 mx-auto mb-3"></i>
        <p class="text-sm text-slate-400">Tidak ada berkas dengan status <strong class="text-white">{{ $status }}</strong>.</p>
    </div>
    @endforelse
</div>

@if($berkasList->hasPages())
<div class="mt-6">{{ $berkasList->links() }}</div>
@endif

<!-- Modal Revisi -->
<div id="modalRevisi" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
    <div class="glass-card rounded-2xl p-6 w-full max-w-md border border-white/15 shadow-2xl">
        <h3 class="text-base font-bold text-white mb-4">Tandai Perlu Perbaikan</h3>
        <form id="formRevisi" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="status_verifikasi" value="perbaikan">
            <div class="mb-4">
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Catatan Perbaikan</label>
                <textarea name="catatan" rows="3" required placeholder="Jelaskan apa yang perlu diperbaiki..." class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm resize-none"></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('modalRevisi').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-300 border border-white/10 hover:bg-white/5">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold bg-rose-600 hover:bg-rose-500 text-white shadow-lg shadow-rose-500/25">Tandai Revisi</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openRevisiModal(id) {
    document.getElementById('formRevisi').action = '/admin/verifikasi/' + id;
    document.getElementById('modalRevisi').classList.remove('hidden');
}
</script>
@endpush
@endsection
