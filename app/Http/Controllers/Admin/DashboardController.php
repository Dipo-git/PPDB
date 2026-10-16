<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Seleksi;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalPendaftar = Pendaftaran::count();
        $menungguVerifikasi = Pendaftaran::where('status_pendaftaran', 'diajukan')->count();
        $pembayaranMenunggu = Pembayaran::where('status', 'menunggu_verifikasi')->count();
        $totalLulus = Seleksi::where('hasil', 'lulus')->count();
        $totalDaftarUlang = Pendaftaran::where('status_pendaftaran', 'selesai')->count();

        // Data for Jurusan Bar Chart
        $jurusanList = Jurusan::withCount('pendaftaran')->get();
        $chartJurusanLabels = $jurusanList->pluck('kode')->toArray();
        $chartJurusanData = $jurusanList->pluck('pendaftaran_count')->toArray();

        // Data for Jalur Doughnut Chart
        $jalurData = Pendaftaran::selectRaw('jalur, count(*) as total')
            ->groupBy('jalur')
            ->pluck('total', 'jalur')
            ->toArray();

        // 5 Recent Applicants
        $recentApplicants = Pendaftaran::with(['user', 'jurusan', 'pembayaran', 'seleksi'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalPendaftar',
            'menungguVerifikasi',
            'pembayaranMenunggu',
            'totalLulus',
            'totalDaftarUlang',
            'chartJurusanLabels',
            'chartJurusanData',
            'jalurData',
            'recentApplicants'
        ));
    }
}
