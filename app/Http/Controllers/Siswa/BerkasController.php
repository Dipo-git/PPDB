<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Berkas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class BerkasController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pendaftaran = $user->pendaftaran;
        $berkas = $pendaftaran->berkas()->get()->keyBy('jenis_berkas');

        $jenisBerkas = [
            'kk' => ['title' => 'Kartu Keluarga (KK)', 'desc' => 'Scan / foto Kartu Keluarga asli yang masih berlaku.'],
            'akta' => ['title' => 'Akta Kelahiran', 'desc' => 'Scan / foto Akta Kelahiran resmi dari Disdukcapil.'],
            'ijazah' => ['title' => 'Ijazah / SKL Sementara', 'desc' => 'Surat Keterangan Lulus dari SMP/MTs asal.'],
            'rapor' => ['title' => 'Rapor Semester 1 - 5', 'desc' => 'Scan halaman identitas dan nilai rapor semester 1-5.'],
            'pas_foto' => ['title' => 'Pas Foto 3x4', 'desc' => 'Foto formal berseragam dengan latar belakang merah/biru.'],
        ];

        return view('siswa.berkas.index', compact('pendaftaran', 'berkas', 'jenisBerkas'));
    }

    public function upload(Request $request)
    {
        $request->validate([
            'jenis_berkas' => ['required', 'in:kk,akta,ijazah,rapor,pas_foto'],
            'file_dokumen' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'], // max 2MB
        ]);

        $user = Auth::user();
        $pendaftaran = $user->pendaftaran;
        $file = $request->file('file_dokumen');
        $jenis = $request->input('jenis_berkas');

        // Check if existing file exists, delete it
        $existing = Berkas::where('pendaftaran_id', $pendaftaran->id)->where('jenis_berkas', $jenis)->first();
        if ($existing && Storage::disk('public')->exists($existing->file_path)) {
            Storage::disk('public')->delete($existing->file_path);
        }

        // Store new file in storage/app/public/berkas/
        $path = $file->store('berkas', 'public');

        Berkas::updateOrCreate(
            [
                'pendaftaran_id' => $pendaftaran->id,
                'jenis_berkas' => $jenis,
            ],
            [
                'file_path' => $path,
                'original_name' => $file->getClientOriginalName(),
                'mime_type' => $file->getClientMimeType(),
                'file_size' => $file->getSize(),
                'status_verifikasi' => 'menunggu',
                'catatan' => null,
            ]
        );

        return back()->with('success', 'Berkas ' . strtoupper($jenis) . ' berhasil diunggah!');
    }
}
