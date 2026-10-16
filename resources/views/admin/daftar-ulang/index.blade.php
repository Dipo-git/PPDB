@extends('layouts.admin')

@section('title', 'Verifikasi Daftar Ulang')
@section('header_title', 'Administrasi Daftar Ulang Siswa')

@section('admin_content')
<!-- Filter Status Bar -->
<div class="glass-card rounded-2xl p-5 mb-6 flex flex-col sm:flex-row items-center justify-between gap-4">
    <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto">
        <a href="{{ route('admin.daftar-ulang.index') }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all {{ empty($status) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-500/25' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-white/5' }}">
            Semua Status
        </a>
        <a href="{{ route('admin.daftar-ulang.index', ['status' => 'belum']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all {{ ($status ?? '') == 'belum' ? 'bg-amber-600 text-white shadow-lg shadow-amber-500/25' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-white/5' }}">
            Belum Konfirmasi
        </a>
        <a href="{{ route('admin.daftar-ulang.index', ['status' => 'diproses']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all {{ ($status ?? '') == 'diproses' ? 'bg-cyan-600 text-white shadow-lg shadow-cyan-500/25' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-white/5' }}">
            Sedang Diproses
        </a>
        <a href="{{ route('admin.daftar-ulang.index', ['status' => 'selesai']) }}" class="px-4 py-2 rounded-xl text-xs font-semibold transition-all {{ ($status ?? '') == 'selesai' ? 'bg-emerald-600 text-white shadow-lg shadow-emerald-500/25' : 'text-slate-400 hover:text-white hover:bg-white/5 border border-white/5' }}">
            Selesai / Sah
        </a>
    </div>

    <span class="text-xs text-slate-400">
        Menampilkan <span class="text-white font-semibold">{{ $daftarUlangList->total() }}</span> siswa yang lulus
    </span>
</div>

<!-- Table Card -->
<div class="glass-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-white/10 text-slate-400 text-xs uppercase tracking-wider bg-white/[0.02]">
                    <th class="px-5 py-3.5">No. Pendaftaran</th>
                    <th class="px-5 py-3.5">Nama Siswa</th>
                    <th class="px-5 py-3.5">Jurusan Diterima</th>
                    <th class="px-5 py-3.5">Tgl Konfirmasi</th>
                    <th class="px-5 py-3.5">Berkas Tambahan</th>
                    <th class="px-5 py-3.5 text-center">Status</th>
                    <th class="px-5 py-3.5 text-center">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($daftarUlangList as $du)
                <tr class="border-b border-white/5 hover:bg-white/[0.03] transition-colors">
                    <td class="px-5 py-3.5 font-mono text-xs text-indigo-300">
                        {{ $du->pendaftaran->no_pendaftaran ?? '-' }}
                    </td>
                    <td class="px-5 py-3.5">
                        <div class="text-white text-sm font-semibold">{{ $du->pendaftaran->user->name ?? '-' }}</div>
                        <div class="text-xs text-slate-400">{{ $du->pendaftaran->user->phone ?? '-' }}</div>
                    </td>
                    <td class="px-5 py-3.5">
                        <span class="text-xs px-2.5 py-1 rounded-md bg-indigo-500/10 text-indigo-300 font-medium border border-indigo-500/20">
                            {{ $du->pendaftaran->jurusan->kode ?? '-' }} - {{ $du->pendaftaran->jurusan->nama ?? '-' }}
                        </span>
                    </td>
                    <td class="px-5 py-3.5 text-xs text-slate-300">
                        {{ $du->tanggal_daftar_ulang ? \Carbon\Carbon::parse($du->tanggal_daftar_ulang)->isoFormat('D MMMM Y') : 'Belum submit' }}
                    </td>
                    <td class="px-5 py-3.5">
                        @if($du->berkas_tambahan_path)
                            <a href="{{ asset('storage/' . $du->berkas_tambahan_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg text-xs font-medium bg-cyan-500/10 text-cyan-300 hover:bg-cyan-500/20 border border-cyan-500/20 transition-all">
                                <i data-lucide="file-text" class="w-3.5 h-3.5"></i> Lihat Dokumen
                            </a>
                        @else
                            <span class="text-xs text-slate-500 italic">Tidak ada lampiran</span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-center">
                        @if($du->status === 'selesai')
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-500/15 text-emerald-400 border border-emerald-500/30">
                                <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i> Selesai
                            </span>
                        @elseif($du->status === 'diproses')
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-cyan-500/15 text-cyan-400 border border-cyan-500/30">
                                <i data-lucide="clock" class="w-3.5 h-3.5"></i> Diproses
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-semibold bg-amber-500/15 text-amber-400 border border-amber-500/30">
                                <i data-lucide="alert-circle" class="w-3.5 h-3.5"></i> Belum Konfirmasi
                            </span>
                        @endif
                    </td>
                    <td class="px-5 py-3.5 text-center">
                        <button onclick="openVerifikasiModal({{ $du->id }}, '{{ $du->status }}', '{{ addslashes($du->catatan ?? '') }}', '{{ addslashes($du->pendaftaran->user->name ?? 'Siswa') }}')" class="px-3.5 py-1.5 rounded-lg text-xs font-medium bg-indigo-600/20 text-indigo-300 hover:bg-indigo-600/40 border border-indigo-500/30 transition-all">
                            <i data-lucide="check-square" class="w-3.5 h-3.5 inline mr-1"></i> Verifikasi
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-5 py-12 text-center text-slate-500 text-sm">
                        <i data-lucide="user-x" class="w-8 h-8 mx-auto mb-2 text-slate-600"></i>
                        Belum ada data pendaftar yang siap melakukan daftar ulang.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($daftarUlangList->hasPages())
    <div class="px-5 py-4 border-t border-white/10">
        {{ $daftarUlangList->links() }}
    </div>
    @endif
</div>

<!-- Modal Verifikasi Daftar Ulang -->
<div id="modalVerifikasi" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
    <div class="glass-card rounded-2xl p-6 w-full max-w-md border border-white/15 shadow-2xl">
        <div class="flex items-center justify-between mb-4">
            <h3 class="text-base font-bold text-white flex items-center gap-2">
                <i data-lucide="check-circle" class="w-5 h-5 text-indigo-400"></i>
                Verifikasi Daftar Ulang
            </h3>
            <button type="button" onclick="document.getElementById('modalVerifikasi').classList.add('hidden')" class="text-slate-400 hover:text-white">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>
        <p class="text-xs text-slate-400 mb-4">Siswa: <span id="modalSiswaNama" class="text-white font-semibold"></span></p>

        <form id="formVerifikasi" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Status Registrasi Ulang</label>
                <select name="status" id="selectStatus" required class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    <option value="belum">Belum Konfirmasi</option>
                    <option value="diproses">Sedang Diproses (Pemeriksaan Dokumen)</option>
                    <option value="selesai">Selesai (Resmi Jadi Siswa Baru)</option>
                </select>
            </div>

            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Catatan Verifikator (opsional)</label>
                <textarea name="catatan" id="textareaCatatan" rows="3" placeholder="Catatan kelengkapan seragam, berkas tambahan, dll..." class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm resize-none"></textarea>
            </div>

            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalVerifikasi').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-300 border border-white/10 hover:bg-white/5 transition-all">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-500/25 transition-all">Simpan Verifikasi</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openVerifikasiModal(id, currentStatus, currentCatatan, nama) {
    document.getElementById('formVerifikasi').action = '/admin/daftar-ulang/' + id;
    document.getElementById('modalSiswaNama').innerText = nama;
    document.getElementById('selectStatus').value = currentStatus;
    document.getElementById('textareaCatatan').value = currentCatatan;
    document.getElementById('modalVerifikasi').classList.remove('hidden');
}
</script>
@endpush
@endsection
