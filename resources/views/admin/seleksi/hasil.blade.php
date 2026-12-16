@extends('layouts.admin')

@section('title', 'Yudisium Hasil Seleksi')
@section('header_title', 'Penetapan Hasil Seleksi & Yudisium')

@section('admin_content')
<!-- Filter & Summary Bar (Sesuai Frame Figma Hasil Seleksi Portal Admin 104:1338) -->
<div class="glass-card bg-white/85 rounded-3xl p-5 sm:p-6 mb-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)]">
    <form method="GET" action="{{ route('admin.seleksi.hasil') }}" class="flex flex-col md:flex-row gap-3">
        <select name="jurusan_id" class="glass-input px-4 py-2.5 rounded-xl text-xs sm:text-sm flex-1 font-medium">
            <option value="">Semua Program Keahlian</option>
            @foreach($jurusan as $j)
                <option value="{{ $j->id }}" {{ ($jurusanId ?? '') == $j->id ? 'selected' : '' }}>{{ $j->kode }} - {{ $j->nama }} (Kuota: {{ $j->kuota }})</option>
            @endforeach
        </select>
        <select name="hasil" class="glass-input px-4 py-2.5 rounded-xl text-xs sm:text-sm min-w-[180px] font-medium">
            <option value="">Semua Keputusan</option>
            <option value="menunggu" {{ ($hasilFilter ?? '') == 'menunggu' ? 'selected' : '' }}>Menunggu Yudisium</option>
            <option value="lulus" {{ ($hasilFilter ?? '') == 'lulus' ? 'selected' : '' }}>Dinyatakan Lulus</option>
            <option value="cadangan" {{ ($hasilFilter ?? '') == 'cadangan' ? 'selected' : '' }}>Cadangan</option>
            <option value="tidak_lulus" {{ ($hasilFilter ?? '') == 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-bold transition-all shadow-md shadow-indigo-600/20 flex items-center justify-center gap-1.5 cursor-pointer">
            <i data-lucide="filter" class="w-4 h-4"></i>
            <span>Filter Hasil</span>
        </button>
    </form>
</div>

<!-- Table Card -->
<div class="glass-card bg-white/85 rounded-3xl border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] overflow-hidden">
    <div class="px-6 py-4.5 border-b border-indigo-50 flex items-center justify-between bg-indigo-50/20">
        <div>
            <h3 class="text-sm font-extrabold text-slate-900">Peringkat Skor Akumulasi & Penetapan Kelulusan</h3>
            <p class="text-xs text-slate-500 mt-0.5">Urutan peringkat otomatis berdasarkan akumulasi nilai akademik dan wawancara</p>
        </div>
        <span class="text-xs px-3.5 py-1.5 rounded-xl bg-indigo-50 border border-indigo-100 text-indigo-700 font-bold font-mono">
            Total: {{ $seleksiList->total() }} Peserta
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-indigo-50 text-slate-400 font-bold uppercase tracking-wider bg-indigo-50/30">
                    <th class="px-6 py-4 text-center">Rank</th>
                    <th class="px-6 py-4">No. Pendaftaran</th>
                    <th class="px-6 py-4">Nama Calon Siswa</th>
                    <th class="px-6 py-4">Program Keahlian</th>
                    <th class="px-6 py-4 text-center">Nilai Akhir</th>
                    <th class="px-6 py-4 text-center">Keputusan</th>
                    <th class="px-6 py-4 text-center">Aksi Ketetapan</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50/60">
                @forelse($seleksiList as $idx => $s)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-6 py-4 text-center">
                        <span class="w-7 h-7 rounded-xl inline-flex items-center justify-center text-xs font-black {{ $idx < 3 ? 'bg-amber-100 text-amber-800 border border-amber-200' : 'bg-slate-100 text-slate-600' }}">
                            {{ $seleksiList->firstItem() + $idx }}
                        </span>
                    </td>
                    <td class="px-6 py-4 font-mono font-bold text-indigo-600">{{ $s->pendaftaran->no_pendaftaran ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <div class="text-slate-900 text-xs font-bold">{{ $s->pendaftaran->user->name ?? '-' }}</div>
                        <div class="text-[11px] text-slate-400">{{ $s->pendaftaran->asal_sekolah ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-100/60">
                            {{ $s->pendaftaran->jurusan->kode ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="text-sm font-black font-mono {{ $s->nilai_akhir >= 75 ? 'text-emerald-600' : ($s->nilai_akhir >= 60 ? 'text-amber-600' : 'text-rose-600') }}">
                            {{ $s->nilai_akhir > 0 ? number_format($s->nilai_akhir, 2) : '0.00' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($s->hasil === 'lulus')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> LULUS
                            </span>
                        @elseif($s->hasil === 'cadangan')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                <i data-lucide="clock" class="w-3.5 h-3.5"></i> CADANGAN
                            </span>
                        @elseif($s->hasil === 'tidak_lulus')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                <i data-lucide="x-circle" class="w-3.5 h-3.5"></i> TIDAK LULUS
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                <i data-lucide="help-circle" class="w-3.5 h-3.5"></i> MENUNGGU
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="openHasilModal({{ $s->id }}, '{{ $s->hasil }}', '{{ addslashes($s->pendaftaran->user->name ?? 'Peserta') }}')" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-100 transition-all cursor-pointer inline-flex items-center gap-1">
                            <i data-lucide="award" class="w-3.5 h-3.5"></i>
                            <span>Tetapkan</span>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-slate-400">Belum ada data nilai ujian peserta yang masuk.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($seleksiList->hasPages())
    <div class="px-6 py-4 border-t border-indigo-50">{{ $seleksiList->links() }}</div>
    @endif
</div>

<!-- Modal Penetapan Hasil -->
<div id="modalHasil" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div class="glass-card bg-white rounded-3xl p-6 sm:p-7 w-full max-w-md border border-indigo-100 shadow-2xl">
        <h3 class="text-base font-extrabold text-slate-900 mb-1">Ketetapan Yudisium Kelulusan</h3>
        <p class="text-xs text-slate-500 mb-4" id="modalPesertaName">Peserta: -</p>
        
        <form id="formHasil" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Status Keputusan Panitia</label>
                <select name="hasil" id="selectHasil" required class="glass-input w-full px-4 py-2.5 rounded-xl text-xs sm:text-sm font-medium">
                    <option value="lulus">Lulus (Diterima)</option>
                    <option value="cadangan">Cadangan</option>
                    <option value="tidak_lulus">Tidak Lulus</option>
                    <option value="menunggu">Menunggu Keputusan</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Catatan Pleno (Opsional)</label>
                <textarea name="catatan" id="catatanHasil" rows="2" placeholder="Catatan pertimbangan yudisium..." class="glass-input w-full px-4 py-2.5 rounded-xl text-xs sm:text-sm resize-none"></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalHasil').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all cursor-pointer">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-600/25 transition-all cursor-pointer">Simpan Keputusan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openHasilModal(id, hasil, name) {
    document.getElementById('formHasil').action = '/admin/seleksi/hasil/' + id;
    document.getElementById('selectHasil').value = hasil;
    document.getElementById('modalPesertaName').textContent = 'Peserta: ' + name;
    document.getElementById('modalHasil').classList.remove('hidden');
}
</script>
@endpush
@endsection
