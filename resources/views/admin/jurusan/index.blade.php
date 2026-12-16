@extends('layouts.admin')

@section('title', 'Data Jurusan')
@section('header_title', 'Data Master Jurusan')

@section('admin_content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-xl font-bold text-slate-900">Program Keahlian</h2>
        <p class="text-xs text-slate-500 mt-0.5">Kelola data program studi, kuota daya tampung, dan status pendaftaran aktif.</p>
    </div>
    <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-700 text-white text-xs font-semibold transition-all shadow-md shadow-indigo-600/20 active:scale-95">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Jurusan
    </button>
</div>

<!-- Jurusan Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($jurusan as $j)
    <div class="glass-card glass-card-hover rounded-2xl p-5 relative group border border-indigo-100/70">
        <div class="flex items-start justify-between mb-3">
            <div>
                <span class="inline-block text-[11px] font-bold px-2.5 py-1 rounded-lg bg-indigo-50 border border-indigo-100 text-indigo-700 mb-2">{{ $j->kode }}</span>
                <h3 class="text-base font-bold text-slate-900 leading-snug">{{ $j->nama }}</h3>
            </div>
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <button onclick="openEditModal({{ $j->id }}, '{{ $j->kode }}', '{{ addslashes($j->nama) }}', '{{ addslashes($j->deskripsi ?? '') }}', {{ $j->kuota }}, {{ $j->is_active ? 'true' : 'false' }})" class="p-1.5 rounded-lg text-slate-400 hover:text-indigo-600 hover:bg-indigo-50 transition-colors" title="Edit Jurusan">
                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                </button>
                @if($j->pendaftaran_count === 0)
                <form action="{{ route('admin.jurusan.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Yakin hapus jurusan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors" title="Hapus Jurusan">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        <p class="text-xs text-slate-500 leading-relaxed mb-4 line-clamp-2">{{ $j->deskripsi ?? 'Tidak ada deskripsi rinci untuk program keahlian ini.' }}</p>

        <div class="flex items-center justify-between pt-3 border-t border-slate-100">
            <div class="flex items-center gap-4">
                <div class="text-center">
                    <div class="text-lg font-bold text-slate-800">{{ $j->kuota }}</div>
                    <div class="text-[10px] text-slate-400 uppercase tracking-wider font-semibold">Kuota</div>
                </div>
                <div class="h-8 w-px bg-slate-200"></div>
                <div class="text-center">
                    <div class="text-lg font-bold text-indigo-600">{{ $j->pendaftaran_count }}</div>
                    <div class="text-[10px] text-slate-400 uppercase tracking-wider font-semibold">Pendaftar</div>
                </div>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $j->is_active ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-slate-100 text-slate-600 border border-slate-200' }}">
                {{ $j->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        <!-- Progress bar of kuota -->
        @php $pct = $j->kuota > 0 ? min(100, round(($j->pendaftaran_count / $j->kuota) * 100)) : 0; @endphp
        <div class="mt-3.5 w-full bg-slate-100 rounded-full h-1.5 overflow-hidden">
            <div class="h-1.5 rounded-full transition-all duration-500 {{ $pct >= 90 ? 'bg-rose-500' : ($pct >= 60 ? 'bg-amber-500' : 'bg-indigo-600') }}" style="width: {{ $pct }}%"></div>
        </div>
        <div class="text-[10px] text-slate-400 font-medium mt-1 text-right">{{ $pct }}% kuota terpenuhi</div>
    </div>
    @empty
    <div class="col-span-full glass-card rounded-2xl p-12 text-center border border-indigo-100/70">
        <div class="w-12 h-12 rounded-xl bg-indigo-50 text-indigo-500 flex items-center justify-center mx-auto mb-3">
            <i data-lucide="layers" class="w-6 h-6"></i>
        </div>
        <h4 class="text-sm font-bold text-slate-800 mb-1">Belum Ada Program Keahlian</h4>
        <p class="text-xs text-slate-500 max-w-sm mx-auto mb-4">Tambahkan jurusan baru untuk membuka jalur seleksi bagi calon siswa.</p>
        <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-700 transition-colors shadow-sm">
            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
            Tambah Jurusan Sekarang
        </button>
    </div>
    @endforelse
</div>

<!-- Modal Tambah Jurusan -->
<div id="modalTambah" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md border border-indigo-100 shadow-2xl animate-in fade-in duration-200">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-base font-bold text-slate-900">Tambah Jurusan Baru</h3>
                <p class="text-xs text-slate-500">Definisikan kuota dan data program keahlian</p>
            </div>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('admin.jurusan.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kode Jurusan</label>
                <input type="text" name="kode" required maxlength="20" placeholder="Contoh: RPL, TKJ, AKL" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-xs uppercase font-semibold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Program Keahlian</label>
                <input type="text" name="nama" required maxlength="150" placeholder="Contoh: Rekayasa Perangkat Lunak" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kuota Daya Tampung Siswa</label>
                <input type="number" name="kuota" required min="1" value="36" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-xs font-medium">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Singkat (Opsional)</label>
                <textarea name="deskripsi" rows="3" placeholder="Gambaran kompetensi atau keunggulan jurusan..." class="glass-input w-full px-3.5 py-2.5 rounded-xl text-xs resize-none"></textarea>
            </div>
            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_active" id="is_active_add" value="1" checked class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500 border-slate-300">
                <label for="is_active_add" class="text-xs font-medium text-slate-700 cursor-pointer">Buka pendaftaran untuk jurusan ini</label>
            </div>
            <div class="flex gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 border border-slate-200 hover:bg-slate-50 transition-colors">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white transition-all shadow-md shadow-indigo-600/20">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Jurusan -->
<div id="modalEdit" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/40 backdrop-blur-sm">
    <div class="bg-white rounded-2xl p-6 w-full max-w-md border border-indigo-100 shadow-2xl animate-in fade-in duration-200">
        <div class="flex items-center justify-between mb-5">
            <div>
                <h3 class="text-base font-bold text-slate-900">Perbarui Jurusan</h3>
                <p class="text-xs text-slate-500">Sesuaikan kuota dan status program keahlian</p>
            </div>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="p-1.5 rounded-lg text-slate-400 hover:text-slate-700 hover:bg-slate-100 transition-colors">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form id="formEdit" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kode Jurusan</label>
                <input type="text" name="kode" id="editKode" required maxlength="20" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-xs uppercase font-semibold">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Program Keahlian</label>
                <input type="text" name="nama" id="editNama" required maxlength="150" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-xs">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Kuota Daya Tampung Siswa</label>
                <input type="number" name="kuota" id="editKuota" required min="1" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-xs font-medium">
            </div>
            <div>
                <label class="block text-xs font-semibold text-slate-700 mb-1.5">Deskripsi Singkat</label>
                <textarea name="deskripsi" id="editDeskripsi" rows="3" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-xs resize-none"></textarea>
            </div>
            <div class="flex items-center gap-2 pt-1">
                <input type="checkbox" name="is_active" id="editIsActive" value="1" class="w-4 h-4 rounded text-indigo-600 focus:ring-indigo-500 border-slate-300">
                <label for="editIsActive" class="text-xs font-medium text-slate-700 cursor-pointer">Buka pendaftaran untuk jurusan ini</label>
            </div>
            <div class="flex gap-3 pt-3">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-semibold text-slate-600 border border-slate-200 hover:bg-slate-50 transition-colors">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-semibold bg-indigo-600 hover:bg-indigo-700 text-white transition-all shadow-md shadow-indigo-600/20">Perbarui Data</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openEditModal(id, kode, nama, deskripsi, kuota, isActive) {
    document.getElementById('formEdit').action = '/admin/jurusan/' + id;
    document.getElementById('editKode').value = kode;
    document.getElementById('editNama').value = nama;
    document.getElementById('editDeskripsi').value = deskripsi;
    document.getElementById('editKuota').value = kuota;
    document.getElementById('editIsActive').checked = isActive;
    document.getElementById('modalEdit').classList.remove('hidden');
    if (window.lucide) window.lucide.createIcons();
}
</script>
@endpush
@endsection

