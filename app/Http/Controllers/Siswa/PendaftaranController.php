<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function showForm()
    {
        $user = Auth::user();
        $pendaftaran = $user->getOrCreatePendaftaran();
        $jurusan = Jurusan::where('is_active', true)->get();

        return view('siswa.pendaftaran.form', compact('user', 'pendaftaran', 'jurusan'));
    }

    public function updateForm(Request $request)
    {
        $user = Auth::user();
        $pendaftaran = $user->getOrCreatePendaftaran();

        $data = $request->validate([
            'jurusan_id' => ['required', 'exists:jurusan,id'],
            'nik' => ['nullable', 'string', 'max:20'],
            'nisn' => ['required', 'string', 'digits:10'],
            'tempat_lahir' => ['required', 'string', 'max:100'],
            'tanggal_lahir' => ['required', 'date'],
            'jenis_kelamin' => ['required', 'in:L,P'],
            'asal_sekolah' => ['required', 'string', 'max:150'],
            'nilai_rata_rapor' => ['required', 'numeric', 'min:0', 'max:100'],
            'alamat' => ['required', 'string'],
            'nama_wali' => ['required', 'string', 'max:150'],
            'no_wali' => ['required', 'string', 'max:20'],
        ]);

        $data['jalur'] = 'reguler';
        $data['status_pendaftaran'] = 'diajukan';
        $data['tanggal_daftar'] = now()->toDateString();

        $pendaftaran->update($data);

        return redirect()->route('siswa.berkas.index')->with('success', 'Formulir pendaftaran berhasil disimpan! Silakan lengkapi berkas persyaratan.');
    }
}
