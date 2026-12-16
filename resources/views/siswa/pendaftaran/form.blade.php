@extends('layouts.siswa')

@section('title', 'Formulir Pendaftaran PPDB')
@section('header_title', 'Formulir Pendaftaran Siswa')

@section('siswa_content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Top Banner Info -->
    <div class="glass-card bg-gradient-to-r from-indigo-50/90 via-white/80 to-purple-50/70 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-indigo-100/80 text-indigo-700 border border-indigo-200/80 mb-2 gap-1.5">
                <i data-lucide="clipboard-pen" class="w-3.5 h-3.5"></i>
                <span>FORMULIR BIODATA & JURUSAN</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-extrabold text-slate-900 tracking-tight">
                Pengisian Data Calon Siswa
            </h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-1 max-w-lg">
                Pastikan seluruh data diri dan pilihan jurusan diisi secara akurat sesuai dokumen resmi kependudukan (KK & Akta Kelahiran).
            </p>
        </div>

        <div class="text-left sm:text-right bg-white/90 border border-indigo-100 rounded-2xl p-4 shrink-0 shadow-2xs">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider block">No. Pendaftaran</span>
            <span class="text-sm font-mono font-extrabold text-indigo-600 block mt-0.5">{{ $pendaftaran?->no_pendaftaran ?? 'PPDB-2026-0000' }}</span>
            <span class="inline-block mt-1">
                <x-badge-status :status="$pendaftaran?->status_pendaftaran ?? 'draft'" />
            </span>
        </div>
    </div>

    <!-- Main Registration Form -->
    <form action="{{ route('siswa.pendaftaran.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- SECTION 1: PILIHAN JURUSAN (Disederhanakan tanpa Jalur Seleksi) -->
        <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-indigo-50">
                <div class="flex items-center space-x-3">
                    <span class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm">1</span>
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Pilihan Program Keahlian / Jurusan</h2>
                        <p class="text-xs text-slate-500">Tentukan program keahlian yang diminati untuk tahun ajaran baru.</p>
                    </div>
                </div>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">Langkah 1</span>
            </div>

            <input type="hidden" name="jalur" value="{{ old('jalur', $pendaftaran->jalur ?? 'reguler') }}">

            <div>
                <label for="jurusan_id" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Pilihan Program Keahlian <span class="text-rose-500">*</span>
                </label>
                <select id="jurusan_id" name="jurusan_id" required class="glass-input w-full px-4 py-3 rounded-xl text-sm font-medium focus:border-indigo-600">
                    <option value="" disabled {{ old('jurusan_id', $pendaftaran->jurusan_id) ? '' : 'selected' }}>-- Pilih Program Keahlian --</option>
                    @foreach($jurusan as $j)
                        <option value="{{ $j->id }}" {{ old('jurusan_id', $pendaftaran->jurusan_id) == $j->id ? 'selected' : '' }}>
                            {{ $j->kode }} — {{ $j->nama }} (Daya Tampung: {{ $j->kuota }})
                        </option>
                    @endforeach
                </select>
                @error('jurusan_id')
                    <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- SECTION 2: IDENTITAS DIRI SISWA (Sesuai Frame Figma 104:6642) -->
        <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-indigo-50">
                <div class="flex items-center space-x-3">
                    <span class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm">2</span>
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Identitas Calon Peserta Didik</h2>
                        <p class="text-xs text-slate-500">Data kependudukan dan riwayat pendidikan pendaftar.</p>
                    </div>
                </div>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">Langkah 2</span>
            </div>

            <!-- NIK & NISN -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="nik" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nomor Induk Kependudukan (NIK) <span class="text-slate-400 font-normal lowercase">(opsional jika belum ada)</span>
                    </label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik', $pendaftaran->nik) }}" maxlength="16"
                        placeholder="Contoh: 3271012345670001 (opsional)"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm font-mono @error('nik') border-rose-400 @enderror">
                    @error('nik')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="nisn" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nomor Induk Siswa Nasional (NISN - 10 Digit) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nisn" name="nisn" value="{{ old('nisn', $pendaftaran->nisn) }}" required maxlength="10" minlength="10"
                        placeholder="Contoh: 0071234567"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm font-mono @error('nisn') border-rose-400 @enderror">
                    @error('nisn')
                        <p class="text-xs text-rose-600 mt-1 font-medium">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Tempat Lahir, Tanggal Lahir, Gender -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
                <div>
                    <label for="tempat_lahir" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Tempat Lahir <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir) }}" required
                        placeholder="Kota / Kabupaten"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm">
                </div>

                <div>
                    <label for="tanggal_lahir" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Tanggal Lahir <span class="text-rose-500">*</span>
                    </label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pendaftaran->tanggal_lahir ? (is_string($pendaftaran->tanggal_lahir) ? $pendaftaran->tanggal_lahir : $pendaftaran->tanggal_lahir->format('Y-m-d')) : '') }}" required
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm">
                </div>

                <div>
                    <label for="jenis_kelamin" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Jenis Kelamin <span class="text-rose-500">*</span>
                    </label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required class="glass-input w-full px-4 py-2.5 rounded-xl text-sm font-medium">
                        <option value="L" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin) === 'L' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin) === 'P' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
            </div>

            <!-- Asal Sekolah & Nilai Rapor -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="asal_sekolah" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Sekolah Asal (SMP / MTs) <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah', $pendaftaran->asal_sekolah) }}" required
                        placeholder="Contoh: SMP Negeri 1 Unggulan"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm">
                </div>

                <div>
                    <label for="nilai_rata_rapor" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nilai Rata-rata Rapor (Sem. 1–5) <span class="text-rose-500">*</span>
                    </label>
                    <input type="number" step="0.01" min="0" max="100" id="nilai_rata_rapor" name="nilai_rata_rapor" value="{{ old('nilai_rata_rapor', $pendaftaran->nilai_rata_rapor) }}" required
                        placeholder="Skala 0 - 100 (Contoh: 87.50)"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm font-mono">
                </div>
            </div>
        </div>

        <!-- SECTION 3: DATA ORANG TUA / WALI & ALAMAT -->
        <div class="glass-card bg-white/85 rounded-3xl p-6 sm:p-8 border border-indigo-100/90 shadow-[0_4px_24px_-2px_rgba(79,70,229,0.05)] space-y-6">
            <div class="flex items-center justify-between pb-4 border-b border-indigo-50">
                <div class="flex items-center space-x-3">
                    <span class="w-8 h-8 rounded-xl bg-indigo-600 text-white font-extrabold text-sm flex items-center justify-center shadow-sm">3</span>
                    <div>
                        <h2 class="text-sm sm:text-base font-extrabold text-slate-900">Data Kontak & Orang Tua / Wali</h2>
                        <p class="text-xs text-slate-500">Informasi wali untuk keperluan komunikasi dan administrasi sekolah.</p>
                    </div>
                </div>
                <span class="text-xs font-bold text-indigo-600 bg-indigo-50 px-3 py-1 rounded-full">Langkah 3</span>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label for="nama_wali" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        Nama Lengkap Orang Tua / Wali <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="nama_wali" name="nama_wali" value="{{ old('nama_wali', $pendaftaran->nama_wali) }}" required
                        placeholder="Nama Ayah / Ibu / Wali"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm">
                </div>

                <div>
                    <label for="no_wali" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                        No. Telepon / WhatsApp Wali <span class="text-rose-500">*</span>
                    </label>
                    <input type="text" id="no_wali" name="no_wali" value="{{ old('no_wali', $pendaftaran->no_wali) }}" required
                        placeholder="08123456789"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm font-mono">
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Alamat Lengkap Tempat Tinggal <span class="text-rose-500">*</span>
                </label>
                <textarea id="alamat" name="alamat" rows="3" required
                    placeholder="Tuliskan nama jalan, RT/RW, kelurahan, kecamatan, dan kota domisili..."
                    class="glass-input w-full px-4 py-3 rounded-xl text-sm">{{ old('alamat', $pendaftaran->alamat) }}</textarea>
            </div>
        </div>

        <!-- Submit & Save Actions -->
        <div class="flex flex-col sm:flex-row items-center justify-between gap-4 pt-2">
            <a href="{{ route('siswa.dashboard') }}" class="w-full sm:w-auto px-6 py-3 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs text-center transition-all">
                &larr; Kembali ke Dashboard
            </a>

            <button type="submit" class="w-full sm:w-auto px-8 py-3.5 rounded-xl bg-gradient-to-r from-indigo-600 to-violet-600 hover:from-indigo-700 hover:to-violet-700 text-white font-extrabold text-sm shadow-lg shadow-indigo-600/25 hover:shadow-indigo-600/35 transition-all flex items-center justify-center space-x-2 cursor-pointer">
                <i data-lucide="check-circle-2" class="w-4 h-4"></i>
                <span>Simpan & Ajukan Pendaftaran</span>
            </button>
        </div>
    </form>
</div>
@endsection
