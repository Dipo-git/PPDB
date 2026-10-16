@extends('layouts.siswa')

@section('title', 'Formulir Pendaftaran Siswa')
@section('header_title', 'Formulir Pendaftaran Siswa Baru')

@section('siswa_content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Header Banner -->
    <div class="glass-card rounded-2xl p-6 border border-white/10 flex items-center justify-between">
        <div>
            <h1 class="text-xl font-bold text-white flex items-center gap-2">
                <i data-lucide="clipboard-pen" class="w-5 h-5 text-cyan-400"></i>
                <span>Biodata & Formulir Pendaftaran PPDB</span>
            </h1>
            <p class="text-xs text-slate-400 mt-1">Lengkapi data diri secara valid sesuai dengan dokumen resmi kependudukan (KK/Akta).</p>
        </div>
        <div class="text-right hidden sm:block">
            <span class="text-xs text-slate-400 block">No. Pendaftaran:</span>
            <span class="text-sm font-bold font-mono text-cyan-400">{{ $pendaftaran->no_pendaftaran }}</span>
        </div>
    </div>

    <!-- Main Form -->
    <form action="{{ route('siswa.pendaftaran.update') }}" method="POST" class="space-y-6">
        @csrf

        <!-- Section 1: Pilihan Jurusan & Jalur Masuk -->
        <div class="glass-card rounded-2xl p-6 sm:p-8 border border-white/10 space-y-5">
            <div class="border-b border-white/10 pb-3 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-cyan-500/20 text-cyan-400 font-bold text-xs flex items-center justify-center font-mono">1</span>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Pilihan Jurusan & Jalur Pendaftaran</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="jurusan_id" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Pilihan Program Keahlian <span class="text-rose-400">*</span>
                    </label>
                    <select id="jurusan_id" name="jurusan_id" required class="glass-input w-full px-4 py-2.5 rounded-xl text-sm transition-all focus:border-cyan-500">
                        <option value="" disabled {{ old('jurusan_id', $pendaftaran->jurusan_id) ? '' : 'selected' }} class="bg-slate-900 text-slate-400">-- Pilih Jurusan Keahlian --</option>
                        @foreach($jurusan as $j)
                            <option value="{{ $j->id }}" {{ old('jurusan_id', $pendaftaran->jurusan_id) == $j->id ? 'selected' : '' }} class="bg-slate-900 text-white">
                                {{ $j->kode }} — {{ $j->nama }} (Sisa Kuota: {{ $j->kuota }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="jalur" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Jalur Masuk Seleksi <span class="text-rose-400">*</span>
                    </label>
                    <select id="jalur" name="jalur" required class="glass-input w-full px-4 py-2.5 rounded-xl text-sm transition-all focus:border-cyan-500">
                        <option value="reguler" {{ old('jalur', $pendaftaran->jalur) === 'reguler' ? 'selected' : '' }} class="bg-slate-900 text-white">Jalur Reguler (Tes Akademik)</option>
                        <option value="prestasi" {{ old('jalur', $pendaftaran->jalur) === 'prestasi' ? 'selected' : '' }} class="bg-slate-900 text-white">Jalur Prestasi (Nilai Rapor / Sertifikat)</option>
                        <option value="zonasi" {{ old('jalur', $pendaftaran->jalur) === 'zonasi' ? 'selected' : '' }} class="bg-slate-900 text-white">Jalur Zonasi Wilayah</option>
                        <option value="afirmasi" {{ old('jalur', $pendaftaran->jalur) === 'afirmasi' ? 'selected' : '' }} class="bg-slate-900 text-white">Jalur Afirmasi (KIP / KKS)</option>
                    </select>
                </div>
            </div>
        </div>

        <!-- Section 2: Data Diri Siswa -->
        <div class="glass-card rounded-2xl p-6 sm:p-8 border border-white/10 space-y-5">
            <div class="border-b border-white/10 pb-3 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-indigo-500/20 text-indigo-400 font-bold text-xs flex items-center justify-center font-mono">2</span>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Identitas Calon Peserta Didik</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="nik" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Nomor Induk Kependudukan (NIK - 16 Digit) <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" id="nik" name="nik" value="{{ old('nik', $pendaftaran->nik) }}" required maxlength="16" minlength="16"
                        placeholder="Contoh: 3271012345670001"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm font-mono focus:border-cyan-500">
                </div>

                <div>
                    <label for="nisn" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Nomor Induk Siswa Nasional (NISN - 10 Digit) <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" id="nisn" name="nisn" value="{{ old('nisn', $pendaftaran->nisn) }}" required maxlength="10" minlength="10"
                        placeholder="Contoh: 0071234567"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm font-mono focus:border-cyan-500">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                <div>
                    <label for="tempat_lahir" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Tempat Lahir <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" id="tempat_lahir" name="tempat_lahir" value="{{ old('tempat_lahir', $pendaftaran->tempat_lahir) }}" required
                        placeholder="Contoh: Bandung"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm focus:border-cyan-500">
                </div>

                <div>
                    <label for="tanggal_lahir" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Tanggal Lahir <span class="text-rose-400">*</span>
                    </label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pendaftaran->tanggal_lahir?->format('Y-m-d')) }}" required
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm focus:border-cyan-500">
                </div>

                <div>
                    <label for="jenis_kelamin" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Jenis Kelamin <span class="text-rose-400">*</span>
                    </label>
                    <select id="jenis_kelamin" name="jenis_kelamin" required class="glass-input w-full px-4 py-2.5 rounded-xl text-sm focus:border-cyan-500">
                        <option value="L" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin) === 'L' ? 'selected' : '' }} class="bg-slate-900 text-white">Laki-laki</option>
                        <option value="P" {{ old('jenis_kelamin', $pendaftaran->jenis_kelamin) === 'P' ? 'selected' : '' }} class="bg-slate-900 text-white">Perempuan</option>
                    </select>
                </div>
            </div>

            <div>
                <label for="alamat" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                    Alamat Lengkap Tempat Tinggal <span class="text-rose-400">*</span>
                </label>
                <textarea id="alamat" name="alamat" rows="2" required
                    placeholder="Nama jalan, RT/RW, Kelurahan, Kecamatan, Kota/Kabupaten"
                    class="glass-input w-full px-4 py-2.5 rounded-xl text-sm focus:border-cyan-500">{{ old('alamat', $pendaftaran->alamat) }}</textarea>
            </div>
        </div>

        <!-- Section 3: Data Asal Sekolah & Nilai -->
        <div class="glass-card rounded-2xl p-6 sm:p-8 border border-white/10 space-y-5">
            <div class="border-b border-white/10 pb-3 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-emerald-500/20 text-emerald-400 font-bold text-xs flex items-center justify-center font-mono">3</span>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Data Akademik & Sekolah Asal</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="asal_sekolah" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Nama SMP / MTs Asal <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" id="asal_sekolah" name="asal_sekolah" value="{{ old('asal_sekolah', $pendaftaran->asal_sekolah) }}" required
                        placeholder="Contoh: SMP Negeri 1 Bandung"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm focus:border-cyan-500">
                </div>

                <div>
                    <label for="nilai_rata_rapor" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Nilai Rata-rata Rapor (Skala 0 - 100) <span class="text-rose-400">*</span>
                    </label>
                    <input type="number" step="0.01" min="0" max="100" id="nilai_rata_rapor" name="nilai_rata_rapor" value="{{ old('nilai_rata_rapor', $pendaftaran->nilai_rata_rapor) }}" required
                        placeholder="Contoh: 88.50"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm font-mono focus:border-cyan-500">
                </div>
            </div>
        </div>

        <!-- Section 4: Data Orang Tua / Wali -->
        <div class="glass-card rounded-2xl p-6 sm:p-8 border border-white/10 space-y-5">
            <div class="border-b border-white/10 pb-3 flex items-center gap-2">
                <span class="w-6 h-6 rounded-full bg-purple-500/20 text-purple-400 font-bold text-xs flex items-center justify-center font-mono">4</span>
                <h2 class="text-sm font-bold uppercase tracking-wider text-white">Data Orang Tua / Wali</h2>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="nama_wali" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Nama Ayah / Ibu / Wali <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" id="nama_wali" name="nama_wali" value="{{ old('nama_wali', $pendaftaran->nama_wali) }}" required
                        placeholder="Nama penanggung jawab"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm focus:border-cyan-500">
                </div>

                <div>
                    <label for="no_wali" class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">
                        Nomor WhatsApp Orang Tua / Wali <span class="text-rose-400">*</span>
                    </label>
                    <input type="text" id="no_wali" name="no_wali" value="{{ old('no_wali', $pendaftaran->no_wali) }}" required
                        placeholder="Contoh: 081234567890"
                        class="glass-input w-full px-4 py-2.5 rounded-xl text-sm focus:border-cyan-500">
                </div>
            </div>
        </div>

        <!-- Action Button -->
        <div class="flex items-center justify-end gap-3 pt-4">
            <a href="{{ route('siswa.dashboard') }}" class="px-5 py-2.5 rounded-xl glass-card text-slate-300 hover:text-white text-xs font-semibold">
                Batal
            </a>
            <button type="submit" class="px-7 py-3 rounded-xl bg-gradient-to-r from-cyan-600 to-indigo-600 hover:from-cyan-500 hover:to-indigo-500 text-white font-semibold text-sm shadow-xl shadow-cyan-600/30 flex items-center gap-2">
                <i data-lucide="check" class="w-4 h-4"></i>
                <span>Simpan & Ajukan Formulir</span>
            </button>
        </div>
    </form>
</div>
@endsection
