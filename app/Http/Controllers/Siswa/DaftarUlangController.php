<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\DaftarUlang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DaftarUlangController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pendaftaran = $user->getOrCreatePendaftaran();
        $pendaftaran->loadMissing(['jurusan', 'seleksi', 'daftarUlang']);
        $daftarUlang = $pendaftaran?->daftarUlang;

        return view('siswa.daftar-ulang.index', compact('pendaftaran', 'daftarUlang'));
    }

    public function konfirmasi(Request $request)
    {
        $request->validate([
            'kesanggupan' => ['accepted'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $user = Auth::user();
        $pendaftaran = $user->getOrCreatePendaftaran();

        if ($pendaftaran?->seleksi?->hasil !== 'lulus') {
            return back()->with('error', 'Hanya peserta yang dinyatakan LULUS yang dapat melakukan daftar ulang.');
        }

        DaftarUlang::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id],
            [
                'tanggal_daftar_ulang' => now()->toDateString(),
                'status' => 'selesai',
                'catatan' => $request->input('catatan', 'Telah mengonfirmasi kesediaan daftar ulang.'),
            ]
        );

        $pendaftaran->update(['status_pendaftaran' => 'selesai']);

        return back()->with('success', 'Selamat! Konfirmasi daftar ulang Anda berhasil disimpan.');
    }
}
