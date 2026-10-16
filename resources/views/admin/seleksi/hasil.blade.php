@extends('layouts.admin')

@section('title', 'Yudisium Hasil Seleksi')
@section('header_title', 'Penetapan Hasil Seleksi & Kelulusan')

@section('admin_content')
<!-- Filter & Summary Bar -->
<div class="glass-card rounded-2xl p-5 mb-6">
    <form method="GET" action="{{ route('admin.seleksi.hasil') }}" class="flex flex-col md:flex-row gap-3">
        <select name="jurusan_id" class="glass-input px-3.5 py-2.5 rounded-xl text-sm flex-1">
            <option value="">Semua Jurusan</option>
            @foreach($jurusan as $j)
                <option value="{{ $j->id }}" {{ ($jurusanId ?? '') == $j->id ? 'selected' : '' }}>{{ $j->kode }} - {{ $j->nama }} (Kuota: {{ $j->kuota }})</option>
            @endforeach
        </select>
        <select name="hasil" class="glass-input px-3.5 py-2.5 rounded-xl text-sm min-w-[180px]">
            <option value="">Semua Keputusan</option>
            <option value="menunggu" {{ ($hasilFilter ?? '') == 'menunggu' ? 'selected' : '' }}>Menunggu Yudisium</option>
            <option value="lulus" {{ ($hasilFilter ?? '') == 'lulus' ? 'selected' : '' }}>Dinyatakan Lulus</option>
            <option value="cadangan" {{ ($hasilFilter ?? '') == 'cadangan' ? 'selected' : '' }}>Cadangan</option>
            <option value="tidak_lulus" {{ ($hasilFilter ?? '') == 'tidak_lulus' ? 'selected' : '' }}>Tidak Lulus</option>
        </select>
        <button type="submit" class="px-5 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition-all shadow-lg shadow-indigo-500/25">
            <i data-lucide="filter" class="w-4 h-4 inline mr-1"></i>Filter
        </button>
    </form>
</div>

<!-- Table Card -->
<div class="glass-card rounded-2xl overflow-hidden">
    <div class="px-6 py-4 border-b border-white/10 flex items-center justify-between">
        <div>
            <h3 class="text-sm font-bold text-white">Daftar Peringkat Nilai & Keputusan</h3>
            <p class="text-xs text-slate-400 mt-0.5">Urutan berdasarkan perolehan Nilai Akhir akumulasi</p>
        </div>
        <span class="text-xs px-3 py-1.5 rounded-lg bg-indigo-500/10 border border-indigo-500/20 text-indigo-300 font-medium">
            Total: {{ $seleksiList->total() }} Peserta
        </span>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-white/10 text-slate-400 text-xs uppercase tracking-wider bg-white/[0.02]">
                    <th class="px-5 py-3.5 text-center">Rank</th>
                    <th class="px-5 py-3.5">No. Pendaftaran</th>
                    <th class="px-5 py-3.5">Nama Calon Siswa</th>
                    <th class="px-5 py-3.5">Pilihan Jurusan</th>
                    <th class="px-5 py-3.5 text-center">Nilai Akhir</th>
                    <th class="px-5 py-3.5 text-center">Keputusan Hasil</th>
                    <th class="px-5 py-3.5 text-center">Aksi Ketetapan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seleksiList as $idx => $s)
                <tr class="border-b border-white/5 hover:bg-white/[0.03] transition-colors">
                    <td class="px-5 py-3 text-center">
                        <span class="w-7 h-7 rounded-full inline-flex items-center justify-center text-xs font-bold {{ $idx < 3 ? 'bg-amber-500/20 text-amber-300 border border-amber-500/30' : 'bg-slate-800 text-slate-400' }}">
                            {{ $seleksiList->firstItem() + $idx }}
                        </span>
                    </td>
                    <td class="px-5 py-3 font-mono text-xs text-indigo-300">{{ $s->pendaftaran->no_pendaftaran ?? '-' }}</td>
                    <td class="px-5 py-3">
                        <div class="text-white text-sm font-medium">{{ $s->pendaftaran->user->name ?? '-' }}</div>
                        <div class="text-xs text-slate-400">{{ $s->pendaftaran->asal_sekolah ?? '-' }}</div>
                    </td>
                    <td class="px-5 py-3">
                        <span class="text-xs px-2.5 py-1 rounded-md bg-cyan-500/10 text-cyan-300 font-semibold border border-cyan-500/20">
                            {{ $s->pendaftaran->jurusan->kode ?? '-' }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        <span class="text-base font-extrabold {{ $s->nilai_akhir >= 75 ? 'text-emerald-400' : ($s->nilai_akhir >= 60 ? 'text-amber-400' : 'text-rose-400') }}">
                            {{ $s->nilai_akhir > 0 ? number_format($s->nilai_akhir, 2) : '0.00' }}
                        </span>
                    </td>
                    <td class="px-5 py-3 text-center">
                        @if($s->hasil === 'lulus')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                <i data-lucide="check-circle" class="w-3.5 h-3.5"></i> LULUS
                            </span>
                        @elseif($s->hasil === 'cadangan')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-400 border border-amber-500/30">
                                <i data-lucide="clock" class="w-3.5 h-3.5"></i> CADANGAN
                            </span>
                        @elseif($s->hasil === 'tidak_lulus')
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-rose-500/15 text-rose-400 border border-rose-500/30">
                                <i data-lucide="x-circle" class="w-3.5 h-3.5"></i> TIDAK LULUS
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-slate-500/15 text-slate-400 border border-slate-500/30">
                                <i data-lucide="help-circle" class="w-3.5 h-3.5"></i> MENUNGGU
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-3 text-center">
                        <button onclick="openHasilModal({{ $s->id }}, '{{ $s->hasil }}', '{{ addslashes($s->pendaftaran->user->name ?? 'Peserta') }}')" class="px-3.5 py-1.5 rounded-lg text-xs font-medium bg-indigo-600/20 text-indigo-300 hover:bg-indigo-600/40 border border-indigo-500/30 transition-all">
                            <i data-lucide="award" class="w-3.5 h-3.5 inline mr-1"></i> Tetapkan
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-slate-500 text-sm">
                        <i data-lucide="inbox" class="w-8 h-8 mx-auto mb-2 text-slate-600"></i>
                        Belum ada data nilai ujian peserta untuk yudisium.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($seleksiList->hasPages())
    <div class="px-5 py-4 border-t border-white/10">
        {{ $seleksiList->links() }}
    </div>
    @endif
</div>

<!-- Modal Penetapan Hasil -->
<div id="modalHasil" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
    <div class="glass-card rounded-2xl p-6 w-full max-w-md border border-white/15 shadow-2xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-white flex items-center gap-2">
                <i data-lucide="award" class="w-5 h-5 text-indigo-400"></i>
                Ketetapan Hasil Yudisium
            </h3>
            <button type="button" onclick="document.getElementById('modalHasil').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <p class="text-xs text-slate-400 mb-4">Ubah status kelulusan untuk: <span id="modalPesertaNama" class="text-white font-semibold"></span></p>

        <form id="formHasil" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-2">Pilih Status Kelulusan</label>
                <div class="space-y-2">
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-white/10 hover:border-emerald-500/50 cursor-pointer bg-white/[0.02] hover:bg-emerald-500/5 transition-all">
                        <input type="radio" name="hasil" value="lulus" id="optLulus" class="text-emerald-500 focus:ring-emerald-500">
                        <div>
                            <div class="text-sm font-semibold text-emerald-400">Dinyatakan LULUS</div>
                            <div class="text-xs text-slate-400">Siswa diterima dan dapat lanjut ke tahap Daftar Ulang</div>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-white/10 hover:border-amber-500/50 cursor-pointer bg-white/[0.02] hover:bg-amber-500/5 transition-all">
                        <input type="radio" name="hasil" value="cadangan" id="optCadangan" class="text-amber-500 focus:ring-amber-500">
                        <div>
                            <div class="text-sm font-semibold text-amber-400">CADANGAN</div>
                            <div class="text-xs text-slate-400">Diterima jika terdapat kuota dari siswa yang mengundurkan diri</div>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-white/10 hover:border-rose-500/50 cursor-pointer bg-white/[0.02] hover:bg-rose-500/5 transition-all">
                        <input type="radio" name="hasil" value="tidak_lulus" id="optTidakLulus" class="text-rose-500 focus:ring-rose-500">
                        <div>
                            <div class="text-sm font-semibold text-rose-400">TIDAK LULUS</div>
                            <div class="text-xs text-slate-400">Nilai akhir belum memenuhi passing grade kualifikasi</div>
                        </div>
                    </label>
                    <label class="flex items-center gap-3 p-3 rounded-xl border border-white/10 hover:border-slate-500/50 cursor-pointer bg-white/[0.02] hover:bg-slate-500/5 transition-all">
                        <input type="radio" name="hasil" value="menunggu" id="optMenunggu" class="text-slate-500">
                        <div>
                            <div class="text-sm font-semibold text-slate-300">MENUNGGU / BELUM DITETAPKAN</div>
                            <div class="text-xs text-slate-400">Masih dalam evaluasi dewan juri seleksi</div>
                        </div>
                    </label>
                </div>
            </div>

            <div class="flex gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modalHasil').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-300 border border-white/10 hover:bg-white/5 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-500/25 transition-all">Simpan Ketetapan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openHasilModal(id, currentHasil, name) {
    document.getElementById('formHasil').action = '/admin/seleksi/hasil/' + id;
    document.getElementById('modalPesertaNama').innerText = name;
    
    // Check radio
    const radios = document.getElementsByName('hasil');
    for (let r of radios) {
        r.checked = (r.value === currentHasil);
    }
    
    document.getElementById('modalHasil').classList.remove('hidden');
}
</script>
@endpush
@endsection
