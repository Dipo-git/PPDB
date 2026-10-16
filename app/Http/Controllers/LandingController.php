<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class LandingController extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::where('is_active', true)->get();
        $totalPendaftar = Pendaftaran::count();
        $totalKuota = $jurusan->sum('kuota');
        $totalDiterima = Pendaftaran::whereHas('seleksi', function ($q) {
            $q->where('hasil', 'lulus');
        })->count();

        return view('landing', compact('jurusan', 'totalPendaftar', 'totalKuota', 'totalDiterima'));
    }
}
