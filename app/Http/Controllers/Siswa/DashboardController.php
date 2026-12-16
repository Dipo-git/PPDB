<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pendaftaran = $user->getOrCreatePendaftaran();
        $pendaftaran->loadMissing(['jurusan', 'berkas', 'pembayaran', 'seleksi', 'daftarUlang']);

        // Calculate progress percentage
        $progress = 15; // default since account created
        if ($pendaftaran) {
            if ($pendaftaran->jurusan_id && $pendaftaran->nik) $progress += 25; // Form filled
            if ($pendaftaran->berkas()->count() >= 3) $progress += 20; // Berkas uploaded
            if ($pendaftaran->pembayaran?->status === 'terverifikasi') $progress += 15; // Bayar verified
            if ($pendaftaran->seleksi?->status_kehadiran === 'hadir' || $pendaftaran->seleksi?->nilai_akhir > 0) $progress += 10;
            if (in_array($pendaftaran->seleksi?->hasil, ['lulus', 'tidak_lulus'])) $progress += 10;
            if ($pendaftaran->daftarUlang?->status === 'selesai') $progress += 5;
        }

        return view('siswa.dashboard', compact('user', 'pendaftaran', 'progress'));
    }
}
