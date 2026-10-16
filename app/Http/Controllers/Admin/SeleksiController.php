<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Pendaftaran;
use App\Models\Seleksi;
use Illuminate\Http\Request;

class SeleksiController extends Controller
{
    public function jadwal(Request $request)
    {
        $seleksiList = Seleksi::with(['pendaftaran.user', 'pendaftaran.jurusan'])->latest()->paginate(15);
        return view('admin.seleksi.jadwal', compact('seleksiList'));
    }

    public function updateJadwal(Request $request, $id)
    {
        $data = $request->validate([
            'jadwal_ujian' => ['required', 'date'],
            'ruangan' => ['required', 'string', 'max:50'],
            'sesi' => ['required', 'string', 'max:50'],
            'status_kehadiran' => ['required', 'in:terjadwal,hadir,tidak_hadir'],
        ]);

        $seleksi = Seleksi::findOrFail($id);
        $seleksi->update($data);

        return back()->with('success', 'Jadwal & presensi ujian peserta berhasil diperbarui!');
    }

    public function nilai(Request $request)
    {
        $jurusanId = $request->query('jurusan_id');
        $query = Seleksi::with(['pendaftaran.user', 'pendaftaran.jurusan'])->latest();

        if ($jurusanId) {
            $query->whereHas('pendaftaran', function ($q) use ($jurusanId) {
                $q->where('jurusan_id', $jurusanId);
            });
        }

        $seleksiList = $query->paginate(15)->withQueryString();
        $jurusan = Jurusan::where('is_active', true)->get();

        return view('admin.seleksi.nilai', compact('seleksiList', 'jurusan', 'jurusanId'));
    }

    public function updateNilai(Request $request, $id)
    {
        $data = $request->validate([
            'nilai_akademik' => ['required', 'numeric', 'min:0', 'max:100'],
            'nilai_wawancara' => ['required', 'numeric', 'min:0', 'max:100'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        // Kalkulasi terbobot: 60% akademik + 40% wawancara
        $nilaiAkhir = ($data['nilai_akademik'] * 0.6) + ($data['nilai_wawancara'] * 0.4);
        $data['nilai_akhir'] = round($nilaiAkhir, 2);

        $seleksi = Seleksi::findOrFail($id);
        $seleksi->update($data);

        return back()->with('success', 'Nilai ujian seleksi berhasil disimpan!');
    }

    public function hasil(Request $request)
    {
        $jurusanId = $request->query('jurusan_id');
        $hasilFilter = $request->query('hasil');

        $query = Seleksi::with(['pendaftaran.user', 'pendaftaran.jurusan'])->orderByDesc('nilai_akhir');

        if ($jurusanId) {
            $query->whereHas('pendaftaran', function ($q) use ($jurusanId) {
                $q->where('jurusan_id', $jurusanId);
            });
        }

        if ($hasilFilter) {
            $query->where('hasil', $hasilFilter);
        }

        $seleksiList = $query->paginate(20)->withQueryString();
        $jurusan = Jurusan::where('is_active', true)->get();

        return view('admin.seleksi.hasil', compact('seleksiList', 'jurusan', 'jurusanId', 'hasilFilter'));
    }

    public function updateHasil(Request $request, $id)
    {
        $request->validate([
            'hasil' => ['required', 'in:menunggu,lulus,tidak_lulus,cadangan'],
        ]);

        $seleksi = Seleksi::findOrFail($id);
        $seleksi->update(['hasil' => $request->input('hasil')]);

        return back()->with('success', 'Keputusan hasil seleksi berhasil diperbarui!');
    }
}
