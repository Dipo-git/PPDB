<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Seleksi;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendaftar = Pendaftaran::count();
        $menungguVerifikasi = Pendaftaran::where('status_pendaftaran', 'diajukan')->count();
        $pembayaranMenunggu = Pembayaran::where('status', 'menunggu_verifikasi')->count();
        $totalLulus = Seleksi::where('hasil', 'lulus')->count();

        // 5 Recent Applicants
        $recentPendaftar = Pendaftaran::with(['user', 'jurusan', 'pembayaran', 'seleksi'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPendaftar',
            'menungguVerifikasi',
            'pembayaranMenunggu',
            'totalLulus',
            'recentPendaftar'
        ));
    }
}
