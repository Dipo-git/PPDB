@extends('layouts.admin')

@section('title', 'Jadwal Seleksi')
@section('header_title', 'Penjadwalan Sesi Ujian Seleksi')

@section('admin_content')
<!-- Header Info & Filter Tabs (Sesuai Frame Figma Seleksi Portal Admin 104:3350) -->
<div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-7 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <h2 class="text-base font-extrabold text-slate-900">Manajemen Ruang & Sesi Tes</h2>
        <p class="text-xs text-slate-500 mt-0.5">Hanya calon siswa yang telah diverifikasi <strong class="text-emerald-700">Lunas Pembayaran</strong> yang dapat dijadwalkan sesi ujiannya.</p>
    </div>

    <!-- Filter Tab: Lunas vs Semua -->
    <div class="flex items-center gap-2 bg-slate-100/80 p-1 rounded-2xl border border-slate-200/80 text-xs font-bold">
        <a href="{{ route('admin.seleksi.jadwal', ['status_bayar' => 'terverifikasi']) }}" 
           class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 {{ $statusBayar === 'terverifikasi' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
            <i data-lucide="shield-check" class="w-3.5 h-3.5 text-emerald-600"></i>
            <span>Siap Dijadwalkan (Lunas)</span>
            <span class="ml-1 px-1.5 py-0.2 rounded-md bg-emerald-100 text-emerald-800 text-[10px]">{{ $countLunas }}</span>
        </a>

        <a href="{{ route('admin.seleksi.jadwal', ['status_bayar' => 'semua']) }}" 
           class="px-4 py-2 rounded-xl transition-all flex items-center gap-1.5 {{ $statusBayar === 'semua' ? 'bg-white text-indigo-700 shadow-sm' : 'text-slate-600 hover:text-slate-900' }}">
            <i data-lucide="users" class="w-3.5 h-3.5"></i>
            <span>Semua Peserta</span>
            <span class="ml-1 px-1.5 py-0.2 rounded-md bg-slate-200 text-slate-700 text-[10px]">{{ $countSemua }}</span>
        </a>
    </div>
</div>

<div class="glass-card bg-white/85 rounded-3xl border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-xs text-left">
            <thead>
                <tr class="border-b border-indigo-50 text-slate-400 font-bold uppercase tracking-wider bg-indigo-50/30">
                    <th class="px-6 py-4">No. Pendaftaran</th>
                    <th class="px-6 py-4">Nama Lengkap</th>
                    <th class="px-6 py-4">Program Keahlian</th>
                    <th class="px-6 py-4">Status Pembayaran</th>
                    <th class="px-6 py-4">Waktu Ujian</th>
                    <th class="px-6 py-4">Sesi & Ruangan</th>
                    <th class="px-6 py-4">Presensi</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-indigo-50/60">
                @forelse($seleksiList as $s)
                @php
                    $isLunas = $s->pendaftaran?->pembayaran?->status === 'terverifikasi';
                @endphp
                <tr class="hover:bg-indigo-50/30 transition-colors {{ !$isLunas ? 'bg-slate-50/40 opacity-75' : '' }}">
                    <td class="px-6 py-4 font-mono font-bold text-indigo-600">{{ $s->pendaftaran->no_pendaftaran ?? '-' }}</td>
                    <td class="px-6 py-4">
                        <div class="font-bold text-slate-900">{{ $s->pendaftaran->user->name ?? '-' }}</div>
                        <div class="text-[10px] text-slate-400 font-mono">{{ $s->pendaftaran->nisn ? 'NISN: ' . $s->pendaftaran->nisn : '' }}</div>
                    </td>
                    <td class="px-6 py-4">
                        <span class="font-bold text-indigo-700 bg-indigo-50 px-2 py-0.5 rounded-md border border-indigo-100/60">{{ $s->pendaftaran->jurusan->kode ?? '-' }}</span>
                    </td>
                    <td class="px-6 py-4">
                        <x-badge-status :status="$s->pendaftaran->pembayaran?->status ?? 'belum_bayar'" />
                    </td>
                    <td class="px-6 py-4 text-slate-600 font-medium font-mono">
                        {{ $s->jadwal_ujian ? \Carbon\Carbon::parse($s->jadwal_ujian)->format('d M Y H:i') : 'Belum Ditentukan' }}
                    </td>
                    <td class="px-6 py-4 text-slate-600 font-semibold">
                        {{ $s->sesi ? $s->sesi . ' • ' . $s->ruangan : '-' }}
                    </td>
                    <td class="px-6 py-4"><x-badge-status :status="$s->status_kehadiran" /></td>
                    <td class="px-6 py-4 text-center">
                        @if($isLunas)
                            <button onclick="openJadwalModal({{ $s->id }}, '{{ $s->jadwal_ujian ?? '' }}', '{{ $s->sesi ?? '' }}', '{{ $s->ruangan ?? '' }}', '{{ $s->status_kehadiran }}')" 
                                    class="p-2 rounded-xl bg-indigo-50 hover:bg-indigo-100 text-indigo-700 border border-indigo-200 transition-all cursor-pointer inline-flex items-center gap-1 shadow-2xs font-bold" 
                                    title="Atur Jadwal Ujian">
                                <i data-lucide="calendar" class="w-3.5 h-3.5"></i>
                                <span>Atur Jadwal</span>
                            </button>
                        @else
                            <button disabled class="p-2 rounded-xl bg-slate-100 text-slate-400 border border-slate-200 cursor-not-allowed inline-flex items-center gap-1" 
                                    title="Terkunci: Pembayaran peserta belum terverifikasi lunas">
                                <i data-lucide="lock" class="w-3.5 h-3.5"></i>
                                <span>Belum Bayar</span>
                            </button>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-slate-400">
                        @if($statusBayar === 'terverifikasi')
                            Tidak ada peserta dengan pembayaran lunas yang menunggu penjadwalan.
                        @else
                            Belum ada calon peserta didik terdaftar.
                        @endif
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($seleksiList->hasPages())
    <div class="px-6 py-4 border-t border-indigo-50">{{ $seleksiList->links() }}</div>
    @endif
</div>

<!-- Modal Edit Jadwal -->
<div id="modalJadwal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-xs">
    <div class="glass-card bg-white rounded-3xl p-6 sm:p-7 w-full max-w-md border border-indigo-100 shadow-2xl">
        <h3 class="text-base font-extrabold text-slate-900 mb-4 pb-2 border-b border-indigo-50 flex items-center gap-2">
            <i data-lucide="calendar" class="w-4 h-4 text-indigo-600"></i>
            <span>Atur Jadwal & Ruangan Ujian</span>
        </h3>
        <form id="formJadwal" method="POST" class="space-y-4">
            @csrf @method('PUT')
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Tanggal & Waktu Ujian</label>
                <input type="datetime-local" name="jadwal_ujian" id="editJadwal" required class="glass-input w-full px-4 py-2.5 rounded-xl text-xs sm:text-sm">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Sesi</label>
                    <input type="text" name="sesi" id="editSesi" required placeholder="Contoh: Sesi 1 (Pagi)" class="glass-input w-full px-4 py-2.5 rounded-xl text-xs sm:text-sm">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Ruangan</label>
                    <input type="text" name="ruangan" id="editRuangan" required placeholder="Contoh: Lab Komputer 1" class="glass-input w-full px-4 py-2.5 rounded-xl text-xs sm:text-sm">
                </div>
            </div>
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Status Kehadiran</label>
                <select name="status_kehadiran" id="editKehadiran" class="glass-input w-full px-4 py-2.5 rounded-xl text-xs sm:text-sm font-medium">
                    <option value="terjadwal">Terjadwal</option>
                    <option value="hadir">Hadir Ujian</option>
                    <option value="tidak_hadir">Tidak Hadir</option>
                </select>
            </div>
            <div class="flex gap-3 pt-2">
                <button type="button" onclick="document.getElementById('modalJadwal').classList.add('hidden')" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all cursor-pointer">Batal</button>
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl text-xs font-bold bg-indigo-600 hover:bg-indigo-700 text-white shadow-md shadow-indigo-600/25 transition-all cursor-pointer">Simpan Jadwal</button>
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
