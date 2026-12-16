@extends('layouts.admin')

@section('title', 'Verifikasi Berkas')
@section('header_title', 'Verifikasi Berkas Persyaratan')

@section('admin_content')
<!-- Filter Tabs (Sesuai Frame Figma Berkas Portal Admin 104:3828) -->
<div class="flex items-center gap-2 mb-6 overflow-x-auto pb-1">
    @foreach(['menunggu' => 'Menunggu Verifikasi', 'valid' => 'Berkas Sah / Valid', 'perbaikan' => 'Perlu Revisi', 'semua' => 'Seluruh Berkas'] as $key => $label)
    <a href="{{ route('admin.verifikasi.index', ['status' => $key]) }}"
       class="px-4 py-2.5 rounded-2xl text-xs font-bold transition-all whitespace-nowrap {{ $status === $key ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'bg-white/80 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 border border-indigo-100/80' }}">
        {{ $label }}
    </a>
    @endforeach
</div>

<!-- Documents List -->
<div class="space-y-4">
    @forelse($berkasList as $berkas)
    <div class="glass-card bg-white/85 rounded-3xl p-5 sm:p-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] hover:shadow-md transition-all">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div class="flex items-center gap-4 flex-1 min-w-0">
                <div class="w-12 h-12 rounded-2xl {{ $berkas->status_verifikasi === 'valid' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : ($berkas->status_verifikasi === 'perbaikan' ? 'bg-rose-50 text-rose-600 border border-rose-100' : 'bg-amber-50 text-amber-600 border border-amber-100') }} flex items-center justify-center shrink-0">
                    <i data-lucide="{{ $berkas->mime_type && str_contains($berkas->mime_type, 'pdf') ? 'file-text' : 'image' }}" class="w-6 h-6"></i>
                </div>
                <div class="min-w-0">
                    <div class="flex items-center gap-2 flex-wrap mb-1">
                        <span class="text-sm font-extrabold text-slate-900 uppercase tracking-tight">{{ $berkas->jenis_berkas }}</span>
                        <x-badge-status :status="$berkas->status_verifikasi" />
                    </div>
                    <div class="text-xs text-slate-500 flex items-center gap-2 flex-wrap">
                        <span class="font-bold text-slate-800">{{ $berkas->pendaftaran->user->name ?? '-' }}</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="font-mono text-indigo-600 font-bold">{{ $berkas->pendaftaran->no_pendaftaran ?? '-' }}</span>
                        <span class="text-slate-300">&bull;</span>
                        <span class="truncate max-w-[200px]">{{ $berkas->original_name }}</span>
                    </div>
                    @if($berkas->catatan)
                    <div class="text-xs text-rose-700 bg-rose-50 border border-rose-200 px-3 py-1.5 rounded-xl mt-2 inline-block">
                        <strong>Catatan Panitia:</strong> {{ $berkas->catatan }}
                    </div>
                    @endif
                </div>
            </div>

            <div class="flex items-center gap-2 shrink-0 pt-2 md:pt-0">
                <a href="{{ asset('storage/' . $berkas->file_path) }}" target="_blank" class="px-3.5 py-2 rounded-xl text-xs font-bold text-indigo-700 bg-white hover:bg-slate-50 border border-indigo-100 shadow-2xs transition-all inline-flex items-center gap-1.5">
                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                    <span>Pratinjau</span>
                </a>

                @if($berkas->status_verifikasi !== 'valid')
                <form action="{{ route('admin.verifikasi.verify', $berkas->id) }}" method="POST" class="inline">
                    @csrf @method('PUT')
                    <input type="hidden" name="status_verifikasi" value="valid">
                    <button type="submit" class="px-3.5 py-2 rounded-xl text-xs font-bold bg-emerald-600 hover:bg-emerald-700 text-white transition-all inline-flex items-center gap-1.5 shadow-sm cursor-pointer">
                        <i data-lucide="check" class="w-3.5 h-3.5"></i>
                        <span>Sahkan Berkas</span>
                    </button>
                </form>
                @endif

                @if($berkas->status_verifikasi !== 'perbaikan')
                <button onclick="openRevisiModal({{ $berkas->id }})" class="px-3.5 py-2 rounded-xl text-xs font-bold text-rose-700 bg-rose-50 hover:bg-rose-100 border border-rose-200 transition-all inline-flex items-center gap-1.5 cursor-pointer">
                    <i data-lucide="x" class="w-3.5 h-3.5"></i>
                    <span>Minta Revisi</span>
                </button>
                @endif
            </div>
        </div>
    </div>
    @empty
    <div class="glass-card bg-white/85 rounded-3xl p-12 text-center border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
        <i data-lucide="file-check-2" class="w-12 h-12 text-slate-300 mx-auto mb-3"></i>
        <p class="text-sm font-semibold text-slate-500">Tidak ada berkas dengan status <strong class="text-slate-800">{{ $status }}</strong>.</p>
    </div>
    @endforelse
</div>

@if($berkasList->hasPages())
<div class="mt-6">{{ $berkasList->links() }}</div>
@endif

<!-- Modal Revisi -->
<div id="modalRevisi" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div class="glass-card bg-white rounded-3xl p-6 sm:p-7 w-full max-w-md border border-indigo-100 shadow-2xl">
        <h3 class="text-base font-extrabold text-slate-900 mb-2">Tandai Berkas Perlu Perbaikan</h3>
        <p class="text-xs text-slate-500 mb-4">Tuliskan alasan mengapa dokumen berkas ini tidak sah atau perlu diupload ulang.</p>
        
        <form id="formRevisi" method="POST">
            @csrf @method('PUT')
            <input type="hidden" name="status_verifikasi" value="perbaikan">
            <div class="mb-4">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Catatan Koreksi Panitia <span class="text-rose-500">*</span></label>
                <textarea name="catatan" rows="3" required placeholder="Contoh: Hasil scan buram, mohon upload ulang kartu keluarga asli..." class="glass-input w-full px-4 py-3 rounded-xl text-xs sm:text-sm resize-none"></textarea>
            </div>
            <div class="flex gap-3">
                <button type="button" onclick="document.getElementById('modalRevisi').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all cursor-pointer">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold bg-rose-600 hover:bg-rose-700 text-white shadow-md shadow-rose-600/25 transition-all cursor-pointer">Kirim Revisi</button>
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
