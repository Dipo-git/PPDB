@extends('layouts.siswa')

@section('title', 'Unggah Berkas Persyaratan')
@section('header_title', 'Unggah Dokumen Berkas')

@section('siswa_content')
<div class="max-w-5xl mx-auto space-y-6">

    <!-- Top Header Banner -->
    <div class="glass-card bg-gradient-to-r from-indigo-50/90 via-white/80 to-purple-50/70 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-100/80 text-indigo-700 border border-indigo-200/80 mb-2 gap-1.5">
                <i data-lucide="folder-check" class="w-3.5 h-3.5"></i>
                <span>PERSYARATAN BERKAS FISIK</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                Dokumen Persyaratan Calon Siswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-xl leading-relaxed">
                Pilih seluruh file berkas asli (<strong class="text-slate-800">PDF, JPG, JPEG, atau PNG</strong>, maks. 2MB per file) lalu simpan sekaligus dengan <strong>1 tombol submit</strong> di bagian bawah.
            </p>
        </div>

        <div class="bg-white/90 border border-indigo-100 rounded-2xl p-4 shrink-0 shadow-2xs text-left sm:text-right">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">Kelengkapan Berkas</span>
            <span class="text-base font-extrabold text-indigo-600 block mt-0.5 font-mono">
                {{ $berkas->count() }} / 5 Dokumen Terunggah
            </span>
            <span class="text-[11px] text-emerald-600 font-bold block mt-0.5">
                {{ $berkas->where('status_verifikasi', 'valid')->count() }} Dokumen Terverifikasi Sah
            </span>
        </div>
    </div>

    <!-- Alert / Petunjuk Tunggal -->
    <div class="p-4 rounded-2xl bg-amber-50/80 border border-amber-200/80 flex items-start gap-3">
        <i data-lucide="info" class="w-5 h-5 text-amber-600 shrink-0 mt-0.5"></i>
        <div class="text-xs text-amber-900 leading-relaxed">
            <strong>Petunjuk Pengunggahan:</strong> Anda dapat memilih dokumen satu per satu atau sekaligus. Jika ada dokumen yang telah diunggah sebelumnya, Anda tidak wajib memilih ulang kecuali ingin memperbarui/mengganti filenya.
        </div>
    </div>

    <!-- Single Unified Form for all 5 files -->
    <form id="berkasForm" action="{{ route('siswa.berkas.upload') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            @foreach($jenisBerkas as $key => $info)
                @php
                    $item = $berkas->get($key);
                @endphp
                <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-7 border {{ $item ? 'border-emerald-200/80 bg-white/95' : 'border-indigo-100/90' }} shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col justify-between space-y-4 relative overflow-hidden" data-doc-key="{{ $key }}" data-has-file="{{ $item ? '1' : '0' }}">
                    
                    @if($item)
                        <div class="absolute top-0 right-0 w-16 h-16 pointer-events-none overflow-hidden">
                            <div class="bg-emerald-500 text-white text-[9px] font-extrabold uppercase py-0.5 w-24 text-center rotate-45 translate-x-6 translate-y-3 shadow-xs">
                                ADA
                            </div>
                        </div>
                    @endif

                    <div>
                        <!-- Card Top Header -->
                        <div class="flex items-start justify-between gap-3 mb-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-2xl {{ $item ? 'bg-emerald-50 text-emerald-600' : 'bg-indigo-50 text-indigo-600' }} flex items-center justify-center shrink-0">
                                    <i data-lucide="{{ in_array($key, ['pas_foto']) ? 'image' : 'file-text' }}" class="w-5 h-5"></i>
                                </div>
                                <div>
                                    <h3 class="font-extrabold text-slate-900 text-sm sm:text-base leading-snug">
                                        {{ $info['title'] }} <span class="text-rose-500">*</span>
                                    </h3>
                                    <p class="text-xs text-slate-500 mt-0.5">{{ $info['desc'] }}</p>
                                </div>
                            </div>

                            <div class="shrink-0">
                                @if($item)
                                    <x-badge-status :status="$item->status_verifikasi" />
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-rose-50 text-rose-600 border border-rose-200">
                                        Belum Ada
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Uploaded File Info Preview if exists -->
                        @if($item)
                            <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-200/80 text-xs space-y-2 mb-3">
                                <div class="flex items-center justify-between text-slate-700">
                                    <span class="truncate max-w-[200px] font-bold flex items-center gap-1.5" title="{{ $item->original_name }}">
                                        <i data-lucide="paperclip" class="w-3.5 h-3.5 text-indigo-500 shrink-0"></i>
                                        <span>{{ $item->original_name }}</span>
                                    </span>
                                    <span class="text-slate-400 font-mono text-[10px]">
                                        {{ round($item->file_size / 1024, 1) }} KB
                                    </span>
                                </div>

                                @if($item->catatan)
                                    <div class="p-2.5 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                                        <strong>Catatan Verifikator:</strong> {{ $item->catatan }}
                                    </div>
                                @endif

                                <div class="pt-1 flex items-center gap-2">
                                    <a href="{{ asset('storage/' . $item->file_path) }}" target="_blank" class="px-3 py-1.5 rounded-xl bg-white hover:bg-slate-100 border border-slate-200 text-indigo-700 text-xs font-bold transition-all flex items-center gap-1.5 shadow-2xs">
                                        <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                        <span>Lihat Dokumen Tersimpan</span>
                                    </a>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- File Input Field -->
                    <div class="pt-3 border-t border-indigo-50">
                        <label class="block text-[11px] font-bold text-slate-700 uppercase tracking-wider mb-1.5 flex items-center justify-between">
                            <span>{{ $item ? 'Ganti File (Opsional):' : 'Pilih File Dokumen:' }}</span>
                            <span class="text-slate-400 font-normal lowercase">PDF, JPG, PNG (Maks 2MB)</span>
                        </label>
                        <input type="file" name="berkas[{{ $key }}]" accept=".pdf,.jpg,.jpeg,.png" data-doc-title="{{ $info['title'] }}"
                            class="doc-file-input block w-full text-xs text-slate-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100 cursor-pointer border border-slate-200 rounded-xl bg-slate-50/50 p-1">
                    </div>
                </div>
            @endforeach
        </div>

        <!-- Sticky Unified Bottom Submit Card -->
        <div class="glass-card bg-white/95 rounded-3xl p-5 sm:p-6 border border-indigo-200 shadow-xl flex flex-col sm:flex-row sm:items-center justify-between gap-4 sticky bottom-4 z-20">
            <div class="flex items-center space-x-3">
                <div class="w-12 h-12 rounded-2xl bg-indigo-600 text-white flex items-center justify-center shrink-0 shadow-md shadow-indigo-600/20">
                    <i data-lucide="upload-cloud" class="w-6 h-6"></i>
                </div>
                <div>
                    <h4 class="font-extrabold text-slate-900 text-sm sm:text-base">Simpan Seluruh Dokumen Sekaligus</h4>
                    <p class="text-xs text-slate-500">Pastikan seluruh 5 berkas persyaratan telah terisi sebelum submit.</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <a href="{{ route('siswa.dashboard') }}" class="px-5 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs flex items-center gap-2 transition-all">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Kembali</span>
                </a>

                <button type="submit" id="btnSubmitAll" class="px-7 py-3 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white font-extrabold text-xs shadow-lg shadow-indigo-600/25 transition-all flex items-center gap-2 cursor-pointer">
                    <i data-lucide="check-circle" class="w-4 h-4"></i>
                    <span>Simpan & Unggah Seluruh Berkas</span>
                </button>
            </div>
        </div>
    </form>
</div>

<!-- Modal / Dialog Validasi Client-side -->
<div id="missingDocsModal" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-xs hidden flex items-center justify-center p-4">
    <div class="glass-card bg-white rounded-3xl max-w-md w-full p-6 sm:p-8 border border-rose-200 shadow-2xl space-y-5 animate-scale-up">
        <div class="flex items-center space-x-3 text-rose-600">
            <div class="w-12 h-12 rounded-2xl bg-rose-100 flex items-center justify-center shrink-0">
                <i data-lucide="alert-triangle" class="w-6 h-6"></i>
            </div>
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Berkas Belum Lengkap!</h3>
                <p class="text-xs text-slate-500">Ada berkas persyaratan yang belum dipilih</p>
            </div>
        </div>

        <div class="p-4 rounded-2xl bg-rose-50 border border-rose-100 text-xs text-rose-900 space-y-2">
            <p class="font-bold">Berikut berkas yang wajib dilengkapi:</p>
            <ul id="missingList" class="list-disc list-inside space-y-1 font-semibold"></ul>
        </div>

        <p class="text-xs text-slate-500 leading-relaxed">
            Harap pilih file untuk berkas yang ditandai di atas sebelum mengirim dokumen ke panitia.
        </p>

        <button type="button" onclick="closeModal()" class="w-full py-3 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs transition-all cursor-pointer">
            Saya Mengerti, Saya Akan Lengkapi
        </button>
    </div>
</div>

<script>
    function closeModal() {
        document.getElementById('missingDocsModal').classList.add('hidden');
    }

    document.getElementById('berkasForm').addEventListener('submit', function(e) {
        const cards = document.querySelectorAll('[data-doc-key]');
        const missing = [];

        cards.forEach(card => {
            const hasFile = card.getAttribute('data-has-file') === '1';
            const input = card.querySelector('.doc-file-input');
            const hasSelectedNewFile = input && input.files && input.files.length > 0;
            const docTitle = input ? input.getAttribute('data-doc-title') : 'Dokumen';

            if (!hasFile && !hasSelectedNewFile) {
                missing.push(docTitle);
                card.classList.add('ring-2', 'ring-rose-400');
            } else {
                card.classList.remove('ring-2', 'ring-rose-400');
            }
        });

        if (missing.length > 0) {
            e.preventDefault();
            const listEl = document.getElementById('missingList');
            listEl.innerHTML = '';
            missing.forEach(item => {
                const li = document.createElement('li');
                li.textContent = item;
                listEl.appendChild(li);
            });
            document.getElementById('missingDocsModal').classList.remove('hidden');
            if (window.lucide) {
                window.lucide.createIcons();
            }
        }
    });
</script>
@endsection
