<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SeleksiController extends Controller
{
    public function kartuUjian()
    {
        $user = Auth::user();
        $pendaftaran = $user->pendaftaran()->with(['jurusan', 'pembayaran', 'seleksi'])->first();
        $seleksi = $pendaftaran?->seleksi;

        return view('siswa.seleksi.kartu', compact('pendaftaran', 'seleksi'));
    }

    public function pengumumanHasil()
    {
        $user = Auth::user();
        $pendaftaran = $user->pendaftaran()->with(['jurusan', 'seleksi', 'daftarUlang'])->first();
        $seleksi = $pendaftaran?->seleksi;

        return view('siswa.hasil.index', compact('pendaftaran', 'seleksi'));
    }
}
