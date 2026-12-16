@extends('layouts.admin')

@section('title', 'Verifikasi Daftar Ulang')
@section('header_title', 'Administrasi & Approval Daftar Ulang')

@section('admin_content')
<!-- Filter Status Bar (Sesuai Frame Figma Daftar Ulang Portal Admin 104:1869) -->
<div class="glass-card bg-white/85 rounded-3xl p-5 sm:p-6 mb-6 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col sm:flex-row items-center justify-between gap-4">
    <div class="flex items-center gap-2 overflow-x-auto w-full sm:w-auto pb-1 sm:pb-0">
        <a href="{{ route('admin.daftar-ulang.index') }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ empty($status) ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'bg-slate-50 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 border border-slate-200/80' }}">
            Semua Status
        </a>
        <a href="{{ route('admin.daftar-ulang.index', ['status' => 'belum']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ ($status ?? '') == 'belum' ? 'bg-amber-600 text-white shadow-md shadow-amber-600/20' : 'bg-slate-50 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 border border-slate-200/80' }}">
            Belum Konfirmasi
        </a>
        <a href="{{ route('admin.daftar-ulang.index', ['status' => 'diproses']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ ($status ?? '') == 'diproses' ? 'bg-indigo-600 text-white shadow-md shadow-indigo-600/20' : 'bg-slate-50 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 border border-slate-200/80' }}">
            Sedang Diproses
        </a>
        <a href="{{ route('admin.daftar-ulang.index', ['status' => 'selesai']) }}" class="px-4 py-2 rounded-xl text-xs font-bold transition-all whitespace-nowrap {{ ($status ?? '') == 'selesai' ? 'bg-emerald-600 text-white shadow-md shadow-emerald-600/20' : 'bg-slate-50 text-slate-600 hover:text-indigo-600 hover:bg-indigo-50 border border-slate-200/80' }}">
            Sah / Terdaftar
        </a>
    </div>

    <span class="text-xs font-bold text-slate-500 font-mono">
        Total Siswa Lulus: <span class="text-indigo-600 font-black">{{ $daftarUlangList->total() }}</span>
    </span>
</div>

<!-- Table Card -->
<div class="glass-card bg-white/85 rounded-3xl border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-indigo-50 text-slate-400 font-bold uppercase tracking-wider bg-indigo-50/30">
                    <th class="px-6 py-4">No. Pendaftaran</th>
                    <th class="px-6 py-4">Nama Siswa</th>
                    <th class="px-6 py-4">Jurusan Diterima</th>
                    <th class="px-6 py-4">Tgl Konfirmasi</th>
                    <th class="px-6 py-4">Lampiran Tambahan</th>
                    <th class="px-6 py-4 text-center">Status</th>
                    <th class="px-6 py-4 text-center">Aksi Verifikasi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50/60">
                @forelse($daftarUlangList as $du)
                <tr class="hover:bg-indigo-50/30 transition-colors">
                    <td class="px-6 py-4 font-mono font-bold text-indigo-600">
                        {{ $du->pendaftaran->no_pendaftaran ?? '-' }}
                    </td>
                    <td class="px-6 py-4">
                        <div class="text-slate-900 font-bold text-xs">{{ $du->pendaftaran->user->name ?? '-' }}</div>
                        <div class="text-[11px] text-slate-400 font-mono">{{ $du->pendaftaran->user->phone ?? '-' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-indigo-700 bg-indigo-50 px-2.5 py-1 rounded-lg border border-indigo-100/60">
                            {{ $du->pendaftaran->jurusan->kode ?? '-' }} - {{ $du->pendaftaran->jurusan->nama ?? '-' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-slate-600 font-mono">
                        {{ $du->tanggal_daftar_ulang ? \Carbon\Carbon::parse($du->tanggal_daftar_ulang)->translatedFormat('d M Y') : 'Belum submit' }}
                    </td>
                    <td class="px-6 py-4">
                        @if($du->berkas_tambahan_path)
                            <a href="{{ asset('storage/' . $du->berkas_tambahan_path) }}" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-100 transition-all shadow-2xs">
                                <i data-lucide="file-text" class="w-3.5 h-3.5"></i>
                                <span>Dokumen</span>
                            </a>
                        @else
                            <span class="text-[11px] text-slate-400 italic">Tidak ada lampiran</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-center">
                        <x-badge-status :status="$du->status" />
                    </td>
                    <td class="px-6 py-4 text-center">
                        <button onclick="openVerifikasiModal({{ $du->id }}, '{{ $du->status }}', '{{ addslashes($du->catatan ?? '') }}', '{{ addslashes($du->pendaftaran->user->name ?? 'Siswa') }}')" class="px-3.5 py-1.5 rounded-xl text-xs font-bold bg-indigo-50 text-indigo-700 hover:bg-indigo-100 border border-indigo-100 transition-all inline-flex items-center gap-1 cursor-pointer">
                            <i data-lucide="check-square" class="w-3.5 h-3.5"></i>
                            <span>Verifikasi</span>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-12 text-center text-slate-400">
                        <i data-lucide="user-x" class="w-8 h-8 mx-auto mb-2 text-slate-300"></i>
                        Belum ada data pendaftar yang siap melakukan daftar ulang.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($daftarUlangList->hasPages())
    <div class="px-6 py-4 border-t border-indigo-50">{{ $daftarUlangList->links() }}</div>
    @endif
</div>

<!-- Modal Verifikasi Daftar Ulang -->
<div id="modalVerifikasi" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div class="glass-card bg-white rounded-3xl p-6 sm:p-7 w-full max-w-md border border-indigo-100 shadow-2xl">
        <h3 class="text-base font-extrabold text-slate-900 mb-1">Verifikasi Daftar Ulang</h3>
        <p class="text-xs text-slate-500 mb-4" id="modalSiswaName">Siswa: -</p>
        
        <form id="formVerifikasi" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Status Administrasi</label>
                <select name="status" id="selectStatus" required class="glass-input w-full px-4 py-2.5 rounded-xl text-xs sm:text-sm font-medium">
                    <option value="selesai">Selesai / Sah Terdaftar di Sekolah</option>
                    <option value="diproses">Sedang Diproses Kelengkapan Berkas</option>
                    <option value="belum">Belum Konfirmasi</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Catatan Tambahan Panitia</label>
                <textarea name="catatan" id="catatanDaftarUlang" rows="2" placeholder="Catatan pembagian gugus/seragam..." class="glass-input w-full px-4 py-2.5 rounded-xl text-xs sm:text-sm resize-none"></textarea>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalVerifikasi').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all cursor-pointer">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-600/25 transition-all cursor-pointer">Simpan Verifikasi</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openVerifikasiModal(id, status, catatan, name) {
    document.getElementById('formVerifikasi').action = '/admin/daftar-ulang/' + id;
    document.getElementById('selectStatus').value = status;
    document.getElementById('catatanDaftarUlang').value = catatan;
    document.getElementById('modalSiswaName').textContent = 'Siswa: ' + name;
    document.getElementById('modalVerifikasi').classList.remove('hidden');
}
</script>
@endpush
@endsection
