@extends('layouts.admin')

@section('title', 'Input Nilai Tes')
@section('header_title', 'Penilaian Ujian Seleksi')

@section('admin_content')
<!-- Filter by Jurusan -->
<div class="glass-card rounded-2xl p-5 mb-6">
    <form method="GET" action="{{ route('admin.seleksi.nilai') }}" class="flex flex-col sm:flex-row gap-3">
        <select name="jurusan_id" class="glass-input px-3.5 py-2.5 rounded-xl text-sm flex-1">
            <option value="">Semua Jurusan</option>
            @foreach($jurusan as $j)
                <option value="{{ $j->id }}" {{ ($jurusanId ?? '') == $j->id ? 'selected' : '' }}>{{ $j->kode }} - {{ $j->nama }}</option>
            @endforeach
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition-all shadow-lg shadow-indigo-500/25">
            <i data-lucide="filter" class="w-4 h-4 inline mr-1"></i>Filter
        </button>
    </form>
</div>

<div class="glass-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-white/10 text-slate-400 text-xs uppercase tracking-wider bg-white/[0.02]">
                    <th class="px-5 py-3.5">No. Pendaftaran</th>
                    <th class="px-5 py-3.5">Nama</th>
                    <th class="px-5 py-3.5">Jurusan</th>
                    <th class="px-5 py-3.5 text-center">Akademik (60%)</th>
                    <th class="px-5 py-3.5 text-center">Wawancara (40%)</th>
                    <th class="px-5 py-3.5 text-center">Nilai Akhir</th>
                    <th class="px-5 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seleksiList as $s)
                <tr class="border-b border-white/5 hover:bg-white/[0.03] transition-colors">
                    <td class="px-5 py-3 font-mono text-xs text-indigo-300">{{ $s->pendaftaran->no_pendaftaran ?? '-' }}</td>
                    <td class="px-5 py-3 text-white text-sm">{{ $s->pendaftaran->user->name ?? '-' }}</td>
                    <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-md bg-cyan-500/10 text-cyan-300 font-medium">{{ $s->pendaftaran->jurusan->kode ?? '-' }}</span></td>
                    <td class="px-5 py-3 text-center text-white font-semibold">{{ $s->nilai_akademik ?? '-' }}</td>
                    <td class="px-5 py-3 text-center text-white font-semibold">{{ $s->nilai_wawancara ?? '-' }}</td>
                    <td class="px-5 py-3 text-center">
                        <span class="text-lg font-bold {{ $s->nilai_akhir >= 70 ? 'text-emerald-400' : ($s->nilai_akhir > 0 ? 'text-amber-400' : 'text-slate-500') }}">{{ $s->nilai_akhir > 0 ? $s->nilai_akhir : '-' }}</span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <button onclick="openNilaiModal({{ $s->id }}, {{ $s->nilai_akademik ?? 0 }}, {{ $s->nilai_wawancara ?? 0 }}, '{{ addslashes($s->catatan ?? '') }}')" class="px-3 py-1.5 rounded-lg text-xs font-medium bg-indigo-600/20 text-indigo-300 hover:bg-indigo-600/40 transition-all">
                            <i data-lucide="edit-3" class="w-3.5 h-3.5 inline mr-0.5"></i> Input
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-slate-500 text-sm">Belum ada data peserta seleksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($seleksiList->hasPages())
    <div class="px-5 py-4 border-t border-white/10">{{ $seleksiList->links() }}</div>
    @endif
</div>

<!-- Modal Input Nilai -->
<div id="modalNilai" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
    <div class="glass-card rounded-2xl p-6 w-full max-w-md border border-white/15 shadow-2xl">
        <h3 class="text-base font-bold text-white mb-4">Input Nilai Ujian</h3>
        <form id="formNilai" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Nilai Akademik (0 - 100)</label>
                <input type="number" name="nilai_akademik" id="inputAkademik" required min="0" max="100" step="0.01" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Nilai Wawancara (0 - 100)</label>
                <input type="number" name="nilai_wawancara" id="inputWawancara" required min="0" max="100" step="0.01" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Catatan (opsional)</label>
                <textarea name="catatan" id="inputCatatan" rows="2" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm resize-none"></textarea>
            </div>
            <div class="p-3 rounded-xl bg-indigo-500/10 border border-indigo-500/20 text-xs text-slate-300">
                <i data-lucide="info" class="w-3.5 h-3.5 inline text-indigo-400 mr-1"></i>
                Formula: <span class="text-white font-semibold">(Akademik × 60%) + (Wawancara × 40%)</span>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalNilai').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-300 border border-white/10 hover:bg-white/5">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-500/25">Simpan Nilai</button>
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
