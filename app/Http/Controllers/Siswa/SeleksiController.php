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
        $pendaftaran = $user->getOrCreatePendaftaran();
        $pendaftaran->loadMissing(['jurusan', 'pembayaran', 'seleksi']);
        $pembayaran = $pendaftaran->pembayaran;
        $seleksi = $pendaftaran?->seleksi;

        $isPaymentVerified = $pembayaran && $pembayaran->status === 'terverifikasi';
        $isScheduleAssigned = $seleksi && $seleksi->jadwal_ujian !== null;
        $canPrintCard = $isPaymentVerified && $isScheduleAssigned;

        return view('siswa.seleksi.kartu', compact('pendaftaran', 'pembayaran', 'seleksi', 'isPaymentVerified', 'isScheduleAssigned', 'canPrintCard'));
    }

    public function pengumumanHasil()
    {
        $user = Auth::user();
        $pendaftaran = $user->getOrCreatePendaftaran();
        $pendaftaran->loadMissing(['jurusan', 'seleksi', 'daftarUlang']);
        $seleksi = $pendaftaran?->seleksi;

        return view('siswa.hasil.index', compact('pendaftaran', 'seleksi'));
    }
}
