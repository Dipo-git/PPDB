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
        $pendaftaran = $user->getOrCreatePendaftaran();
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
        $user = Auth::user();
        $pendaftaran = $user->getOrCreatePendaftaran();

        $docTypes = [
            'kk' => 'Kartu Keluarga (KK)',
            'akta' => 'Akta Kelahiran',
            'ijazah' => 'Ijazah / SKL Sementara',
            'rapor' => 'Rapor Semester 1 - 5',
            'pas_foto' => 'Pas Foto 3x4',
        ];

        // 1. Backward compatibility: if single file upload is requested
        if ($request->has('jenis_berkas') && $request->hasFile('file_dokumen')) {
            $request->validate([
                'jenis_berkas' => ['required', 'in:kk,akta,ijazah,rapor,pas_foto'],
                'file_dokumen' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
            ]);

            $file = $request->file('file_dokumen');
            $jenis = $request->input('jenis_berkas');

            $existing = Berkas::where('pendaftaran_id', $pendaftaran->id)->where('jenis_berkas', $jenis)->first();
            if ($existing && Storage::disk('public')->exists($existing->file_path)) {
                Storage::disk('public')->delete($existing->file_path);
            }

            $path = $file->store('berkas', 'public');
            Berkas::updateOrCreate(
                ['pendaftaran_id' => $pendaftaran->id, 'jenis_berkas' => $jenis],
                [
                    'file_path' => $path,
                    'original_name' => $file->getClientOriginalName(),
                    'mime_type' => $file->getClientMimeType(),
                    'file_size' => $file->getSize(),
                    'status_verifikasi' => 'menunggu',
                    'catatan' => null,
                ]
            );

            if ($pendaftaran->berkas()->count() >= 5 && $pendaftaran->status_pendaftaran === 'draft') {
                $pendaftaran->update(['status_pendaftaran' => 'diajukan']);
            }

            return back()->with('success', 'Berkas ' . ($docTypes[$jenis] ?? strtoupper($jenis)) . ' berhasil diunggah!');
        }

        // 2. Batch upload for all 5 documents at once
        $rules = [];
        foreach (array_keys($docTypes) as $type) {
            if ($request->hasFile("berkas.$type")) {
                $rules["berkas.$type"] = ['file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'];
            }
        }
        $request->validate($rules);

        // Process uploaded files
        if ($request->hasFile('berkas')) {
            foreach ($request->file('berkas') as $type => $file) {
                if (isset($docTypes[$type]) && $file->isValid()) {
                    $existing = Berkas::where('pendaftaran_id', $pendaftaran->id)->where('jenis_berkas', $type)->first();
                    if ($existing && Storage::disk('public')->exists($existing->file_path)) {
                        Storage::disk('public')->delete($existing->file_path);
                    }

                    $path = $file->store('berkas', 'public');
                    Berkas::updateOrCreate(
                        ['pendaftaran_id' => $pendaftaran->id, 'jenis_berkas' => $type],
                        [
                            'file_path' => $path,
                            'original_name' => $file->getClientOriginalName(),
                            'mime_type' => $file->getClientMimeType(),
                            'file_size' => $file->getSize(),
                            'status_verifikasi' => 'menunggu',
                            'catatan' => null,
                        ]
                    );
                }
            }
        }

        // Check completeness across all 5 mandatory documents
        $existingKeys = $pendaftaran->berkas()->pluck('jenis_berkas')->toArray();
        $missing = [];
        foreach ($docTypes as $key => $title) {
            if (!in_array($key, $existingKeys)) {
                $missing[] = $title;
            }
        }

        if (count($missing) > 0) {
            return back()->with('error', 'Dokumen belum lengkap! Terdapat ' . count($missing) . ' berkas yang belum diisi: ' . implode(', ', $missing) . '. Harap pilih dan lengkapi seluruh berkas.');
        }

        // All 5 files are now present
        if ($pendaftaran->status_pendaftaran === 'draft') {
            $pendaftaran->update(['status_pendaftaran' => 'diajukan']);
        }

        return back()->with('success', 'Selamat! Seluruh 5 berkas persyaratan berhasil disimpan dan diajukan untuk verifikasi panitia.');
    }
}
