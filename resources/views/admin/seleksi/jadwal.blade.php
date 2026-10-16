@extends('layouts.admin')

@section('title', 'Jadwal Ujian')
@section('header_title', 'Penjadwalan Ujian Seleksi')

@section('admin_content')
<div class="glass-card rounded-2xl overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-sm text-left">
            <thead>
                <tr class="border-b border-white/10 text-slate-400 text-xs uppercase tracking-wider bg-white/[0.02]">
                    <th class="px-5 py-3.5">No. Pendaftaran</th>
                    <th class="px-5 py-3.5">Nama</th>
                    <th class="px-5 py-3.5">Jurusan</th>
                    <th class="px-5 py-3.5">Jadwal Ujian</th>
                    <th class="px-5 py-3.5">Sesi</th>
                    <th class="px-5 py-3.5">Ruangan</th>
                    <th class="px-5 py-3.5">Kehadiran</th>
                    <th class="px-5 py-3.5 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($seleksiList as $s)
                <tr class="border-b border-white/5 hover:bg-white/[0.03] transition-colors">
                    <td class="px-5 py-3 font-mono text-xs text-indigo-300">{{ $s->pendaftaran->no_pendaftaran ?? '-' }}</td>
                    <td class="px-5 py-3 text-white text-sm">{{ $s->pendaftaran->user->name ?? '-' }}</td>
                    <td class="px-5 py-3"><span class="text-xs px-2 py-1 rounded-md bg-cyan-500/10 text-cyan-300 font-medium">{{ $s->pendaftaran->jurusan->kode ?? '-' }}</span></td>
                    <td class="px-5 py-3 text-xs text-slate-300">{{ $s->jadwal_ujian ? \Carbon\Carbon::parse($s->jadwal_ujian)->format('d M Y H:i') : '-' }}</td>
                    <td class="px-5 py-3 text-xs text-slate-300">{{ $s->sesi ?? '-' }}</td>
                    <td class="px-5 py-3 text-xs text-slate-300">{{ $s->ruangan ?? '-' }}</td>
                    <td class="px-5 py-3"><x-badge-status :status="$s->status_kehadiran" /></td>
                    <td class="px-5 py-3 text-center">
                        <button onclick="openJadwalModal({{ $s->id }}, '{{ $s->jadwal_ujian ?? '' }}', '{{ $s->sesi ?? '' }}', '{{ $s->ruangan ?? '' }}', '{{ $s->status_kehadiran }}')" class="p-2 rounded-lg text-indigo-400 hover:text-white hover:bg-indigo-500/20 transition-all" title="Edit Jadwal">
                            <i data-lucide="edit-3" class="w-4 h-4"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-5 py-12 text-center text-slate-500 text-sm">Belum ada data peserta seleksi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($seleksiList->hasPages())
    <div class="px-5 py-4 border-t border-white/10">{{ $seleksiList->links() }}</div>
    @endif
</div>

<!-- Modal Edit Jadwal -->
<div id="modalJadwal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm">
    <div class="glass-card rounded-2xl p-6 w-full max-w-md border border-white/15 shadow-2xl">
        <h3 class="text-base font-bold text-white mb-4">Atur Jadwal Ujian</h3>
        <form id="formJadwal" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Tanggal & Waktu Ujian</label>
                <input type="datetime-local" name="jadwal_ujian" id="editJadwal" required class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Sesi</label>
                    <input type="text" name="sesi" id="editSesi" required placeholder="Sesi 1" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-slate-300 mb-1.5">Ruangan</label>
                    <input type="text" name="ruangan" id="editRuangan" required placeholder="Lab 1" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-slate-300 mb-1.5">Status Kehadiran</label>
                <select name="status_kehadiran" id="editKehadiran" class="glass-input w-full px-3.5 py-2.5 rounded-xl text-sm">
                    <option value="terjadwal">Terjadwal</option>
                    <option value="hadir">Hadir</option>
                    <option value="tidak_hadir">Tidak Hadir</option>
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalJadwal').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-medium text-slate-300 border border-white/10 hover:bg-white/5">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-sm font-semibold bg-indigo-600 hover:bg-indigo-500 text-white shadow-lg shadow-indigo-500/25">Simpan</button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
function openJadwalModal(id, jadwal, sesi, ruangan, kehadiran) {
    document.getElementById('formJadwal').action = '/admin/seleksi/jadwal/' + id;
    document.getElementById('editJadwal').value = jadwal ? jadwal.replace(' ', 'T').slice(0, 16) : '';
    document.getElementById('editSesi').value = sesi;
    document.getElementById('editRuangan').value = ruangan;
    document.getElementById('editKehadiran').value = kehadiran;
    document.getElementById('modalJadwal').classList.remove('hidden');
}
</script>
@endpush
@endsection
