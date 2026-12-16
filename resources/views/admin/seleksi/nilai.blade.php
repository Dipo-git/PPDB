@extends('layouts.admin')

@section('title', 'Input Nilai Ujian')
@section('header_title', 'Penilaian & Scoring Ujian Seleksi')

@section('admin_content')
<!-- Filter by Jurusan (Sesuai Frame Figma Input Nilai Portal Admin 104:2371) -->
<div class="glass-card bg-white/85 rounded-3xl p-5 sm:p-6 mb-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
    <form method="GET" action="{{ route('admin.seleksi.nilai') }}" class="flex flex-col sm:flex-row gap-3">
        <select name="jurusan_id" class="glass-input px-4 py-2.5 rounded-xl text-xs sm:text-sm flex-1 font-medium">
            <option value="">Semua Program Keahlian</option>
            @foreach($jurusan as $j)
                <option value="{{ $j->id }}" {{ ($jurusanId ?? '') == $j->id ? 'selected' : '' }}>{{ $j->kode }} - {{ $j->nama }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-all shadow-md shadow-indigo-600/20 flex items-center justify-center gap-1.5 cursor-pointer">
            <i data-lucide="filter" class="w-4 h-4"></i>
            <span>Filter Jurusan</span>
        </button>
    </form>
</div>

<div class="glass-card bg-white/85 rounded-3xl border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-indigo-50 text-slate-400 font-bold uppercase tracking-wider bg-indigo-50/30">
                    <th class="px-6 py-4">No. Pendaftaran</th>
                    <th class="px-6 py-4">Nama Lengkap</th>
                    <th class="px-6 py-4">Jurusan</th>
                    <th class="px-6 py-4 text-center">Akademik (60%)</th>
                    <th class="px-6 py-4 text-center">Wawancara (40%)</th>
                    <th class="px-6 py-4 text-center">Skor Akhir</th>
                    <th class="px-6 py-4 text-center">Aksi Input</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50/60">
                @forelse($seleksiList as $s)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-6 py-4 font-mono font-bold text-indigo-600">{{ $s->pendaftaran->no_pendaftaran ?? '-' }}</td>
                    <td class="px-6 py-4 font-bold text-slate-900">{{ $s->pendaftaran->user->name ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-100/60">{{ $s->pendaftaran->jurusan->kode ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4 text-center font-mono font-bold text-slate-800">{{ $s->nilai_akademik ?? '-' }}</td>
                    <td class="px-6 py-4 text-center font-mono font-bold text-slate-800">{{ $s->nilai_wawancara ?? '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <span class="font-mono font-extrabold text-sm {{ $s->nilai_akhir >= 70 ? 'text-emerald-600' : ($s->nilai_akhir > 0 ? 'text-amber-600' : 'text-slate-400') }}">
                            {{ $s->nilai_akhir > 0 ? number_format($s->nilai_akhir, 2) : '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="openNilaiModal({{ $s->id }}, {{ $s->nilai_akademik ?? 0 }}, {{ $s->nilai_wawancara ?? 0 }}, '{{ addslashes($s->catatan ?? '') }}')" class="px-3 py-1.5 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-100 transition-all inline-flex items-center gap-1 cursor-pointer">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5"></i>
                            <span>Input Skor</span>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-slate-400">Belum ada data peserta seleksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($seleksiList->hasPages())
    <div class="px-6 py-4 border-t border-indigo-50">{{ $seleksiList->links() }}</div>
    @endif
</div>

<!-- Modal Input Nilai -->
<div id="modalNilai" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div class="glass-card bg-white rounded-3xl p-6 sm:p-7 w-full max-w-md border border-indigo-100 shadow-2xl">
        <h3 class="text-base font-extrabold text-slate-900 mb-4 pb-2 border-b border-indigo-50">Input Nilai Ujian Seleksi</h3>
        <form id="formNilai" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nilai Tes Akademik (Skala 0 - 100)</label>
                <input type="number" name="nilai_akademik" id="inputAkademik" required min="0" max="100" step="0.01" class="glass-input w-full px-4 py-2.5 rounded-xl text-xs sm:text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Nilai Tes Wawancara / Minat (0 - 100)</label>
                <input type="number" name="nilai_wawancara" id="inputWawancara" required min="0" max="100" step="0.01" class="glass-input w-full px-4 py-2.5 rounded-xl text-xs sm:text-sm font-mono">
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Catatan Penguji (Opsional)</label>
                <textarea name="catatan" id="inputCatatan" rows="2" class="glass-input w-full px-4 py-2.5 rounded-xl text-xs sm:text-sm resize-none"></textarea>
            </div>
            <div class="p-3 rounded-2xl bg-indigo-50/60 border border-indigo-100 text-xs text-indigo-900">
                <i data-lucide="info" class="w-3.5 h-3.5 inline text-indigo-600 mr-1"></i>
                Formula Skor: <span class="font-bold text-indigo-700">(Akademik × 60%) + (Wawancara × 40%)</span>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalNilai').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all cursor-pointer">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-600/25 transition-all cursor-pointer">Simpan Skor</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openNilaiModal(id, akademik, wawancara, catatan) {
    document.getElementById('formNilai').action = '/admin/seleksi/nilai/' + id;
    document.getElementById('inputAkademik').value = akademik;
    document.getElementById('inputWawancara').value = wawancara;
    document.getElementById('inputCatatan').value = catatan;
    document.getElementById('modalNilai').classList.remove('hidden');
}
</script>
@endpush
@endsection
