<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Seleksi;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $jurusanId = $request->query('jurusan_id');
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');

        // Rekap per jurusan
        $jurusanRekap = Jurusan::withCount([
            'pendaftaran',
            'pendaftaran as lulus_count' => function ($q) {
                $q->whereHas('seleksi', fn($s) => $s->where('hasil', 'lulus'));
            },
            'pendaftaran as tidak_lulus_count' => function ($q) {
                $q->whereHas('seleksi', fn($s) => $s->where('hasil', 'tidak_lulus'));
            },
        ])->get();

        // Rekap keuangan
        $totalTagihan = Pembayaran::sum('nominal');
        $totalTerverifikasi = Pembayaran::where('status', 'terverifikasi')->sum('nominal');
        $totalMenunggu = Pembayaran::where('status', 'menunggu_verifikasi')->sum('nominal');

        // Detail pendaftar (with filters)
        $query = Pendaftaran::with(['user', 'jurusan', 'pembayaran', 'seleksi'])->latest();

        if ($jurusanId) {
            $query->where('jurusan_id', $jurusanId);
        }
        if ($startDate) {
            $query->whereDate('tanggal_daftar', '>=', $startDate);
        }
        if ($endDate) {
            $query->whereDate('tanggal_daftar', '<=', $endDate);
        }

        $pendaftarList = $query->paginate(20)->withQueryString();
        $jurusan = Jurusan::where('is_active', true)->get();

        return view('admin.laporan.index', compact(
            'jurusanRekap',
            'totalTagihan',
            'totalTerverifikasi',
            'totalMenunggu',
            'pendaftarList',
            'jurusan',
            'jurusanId',
            'startDate',
            'endDate'
        ));
    }
}
