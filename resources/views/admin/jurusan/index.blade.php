@extends('layouts.admin')

@section('title', 'Data Jurusan')
@section('header_title', 'Data Master Jurusan')

@section('admin_content')
<div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 mb-6">
    <div>
        <h2 class="text-lg font-bold text-white">Program Keahlian</h2>
        <p class="text-sm text-slate-400 mt-0.5">Kelola data jurusan, kuota, dan status pendaftaran.</p>
    </div>
    <button onclick="document.getElementById('modalTambah').classList.remove('hidden')" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-indigo-600 hover:bg-indigo-500 text-white text-sm font-semibold transition-all shadow-lg shadow-indigo-500/25">
        <i data-lucide="plus" class="w-4 h-4"></i>
        Tambah Jurusan
    </button>
</div>

<!-- Jurusan Cards Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
    @forelse($jurusan as $j)
    <div class="glass-card glass-card-hover rounded-2xl p-5 relative group">
        <div class="flex items-start justify-between mb-3">
            <div>
                <span class="inline-block text-xs font-bold px-2.5 py-1 rounded-lg bg-indigo-500/20 text-indigo-300 mb-2">{{ $j->kode }}</span>
                <h3 class="text-base font-semibold text-white leading-snug">{{ $j->nama }}</h3>
            </div>
            <div class="flex items-center gap-1 opacity-0 group-hover:opacity-100 transition-opacity">
                <button onclick="openEditModal({{ $j->id }}, '{{ $j->kode }}', '{{ addslashes($j->nama) }}', '{{ addslashes($j->deskripsi ?? '') }}', {{ $j->kuota }}, {{ $j->is_active ? 'true' : 'false' }})" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10">
                    <i data-lucide="edit-3" class="w-4 h-4"></i>
                </button>
                @if($j->pendaftaran_count === 0)
                <form action="{{ route('admin.jurusan.destroy', $j->id) }}" method="POST" onsubmit="return confirm('Yakin hapus jurusan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="p-1.5 rounded-lg text-rose-400 hover:text-white hover:bg-rose-500/20">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </form>
                @endif
            </div>
        </div>
        <p class="text-xs text-slate-400 leading-relaxed mb-4">{{ $j->deskripsi ?? 'Tidak ada deskripsi.' }}</p>

        <div class="flex items-center justify-between pt-3 border-t border-white/10">
            <div class="flex items-center gap-4">
                <div class="text-center">
                    <div class="text-lg font-bold text-white">{{ $j->kuota }}</div>
                    <div class="text-[10px] text-slate-500 uppercase tracking-wider">Kuota</div>
                </div>
                <div class="h-8 w-px bg-white/10"></div>
                <div class="text-center">
                    <div class="text-lg font-bold text-cyan-400">{{ $j->pendaftaran_count }}</div>
                    <div class="text-[10px] text-slate-500 uppercase tracking-wider">Pendaftar</div>
                </div>
            </div>
            <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $j->is_active ? 'bg-emerald-500/15 text-emerald-400' : 'bg-rose-500/15 text-rose-400' }}">
                {{ $j->is_active ? 'Aktif' : 'Nonaktif' }}
            </span>
        </div>

        <!-- Progress bar of kuota -->
        @php $pct = $j->kuota > 0 ? min(100, round(($j->pendaftaran_count / $j->kuota) * 100)) : 0; @endphp
        <div class="mt-3 w-full bg-white/5 rounded-full h-1.5">
            <div class="h-1.5 rounded-full transition-all duration-500 {{ $pct >= 90 ? 'bg-rose-500' : ($pct >= 60 ? 'bg-amber-500' : 'bg-indigo-500') }}" style="width: {{ $pct }}%"></div>
        </div>
        <div class="text-[10px] text-slate-500 mt-1 text-right">{{ $pct }}% terisi</div>
    </div>
    @empty
    <div class="col-span-full glass-card rounded-2xl p-12 text-center">
        <i data-lucide="layers" class="w-12 h-12 text-slate-600 mx-auto mb-3"></i>
        <p class="text-sm text-slate-400">Belum ada data jurusan. Klik tombol <strong class="text-indigo-400">Tambah Jurusan</strong> untuk memulai.</p>
    </div>
    @endforelse
</div>

<!-- Modal Tambah Jurusan -->
<div id="modalTambah" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
    <div class="glass-card rounded-2xl p-6 w-full max-w-md border border-white/15 shadow-2xl">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-base font-bold text-white">Tambah Jurusan Baru</h3>
            <button onclick="document.getElementById('modalTambah').classList.add('hidden')" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form action="{{ route('admin.jurusan.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Kode Jurusan</label>
                <input type="text" name="kode" required maxlength="20" placeholder="Contoh: RPL" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Nama Program Keahlian</label>
                <input type="text" name="nama" required maxlength="150" placeholder="Rekayasa Perangkat Lunak" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Kuota Daya Tampung</label>
                <input type="number" name="kuota" required min="1" value="36" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Deskripsi (opsional)</label>
                <textarea name="deskripsi" rows="3" placeholder="Gambaran umum program keahlian..." class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm resize-none"></textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="is_active_add" value="1" checked class="w-4 h-4 rounded bg-slate-800 border-slate-600 text-indigo-600 focus:ring-indigo-500">
                <label for="is_active_add" class="text-xs text-slate-300">Aktif menerima pendaftaran</label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalTambah').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-300 border border-white/10 hover:bg-white/5 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white transition-all shadow-lg shadow-indigo-500/25">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Edit Jurusan -->
<div id="modalEdit" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
    <div class="glass-card rounded-2xl p-6 w-full max-w-md border border-white/15 shadow-2xl">
        <div class="flex items-center justify-between mb-5">
            <h3 class="text-base font-bold text-white">Edit Jurusan</h3>
            <button onclick="document.getElementById('modalEdit').classList.add('hidden')" class="p-1.5 rounded-lg text-slate-400 hover:text-white hover:bg-white/10">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>
        <form id="formEdit" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Kode Jurusan</label>
                <input type="text" name="kode" id="editKode" required maxlength="20" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Nama Program Keahlian</label>
                <input type="text" name="nama" id="editNama" required maxlength="150" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Kuota Daya Tampung</label>
                <input type="number" name="kuota" id="editKuota" required min="1" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Deskripsi</label>
                <textarea name="deskripsi" id="editDeskripsi" rows="3" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm resize-none"></textarea>
            </div>
            <div class="flex items-center gap-2">
                <input type="checkbox" name="is_active" id="editIsActive" value="1" class="w-4 h-4 rounded bg-slate-800 border-slate-600 text-indigo-600 focus:ring-indigo-500">
                <label for="editIsActive" class="text-xs text-slate-300">Aktif menerima pendaftaran</label>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalEdit').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-300 border border-white/10 hover:bg-white/5 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white transition-all shadow-lg shadow-indigo-500/25">Perbarui</button>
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
