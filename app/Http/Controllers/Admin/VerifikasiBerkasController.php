<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Berkas;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class VerifikasiBerkasController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu');

        $query = Berkas::with(['pendaftaran.user', 'pendaftaran.jurusan'])->latest();

        if ($status !== 'semua') {
            $query->where('status_verifikasi', $status);
        }

        $berkasList = $query->paginate(15)->withQueryString();

        return view('admin.verifikasi.index', compact('berkasList', 'status'));
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status_verifikasi' => ['required', 'in:valid,perbaikan'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $berkas = Berkas::findOrFail($id);
        $berkas->update([
            'status_verifikasi' => $request->input('status_verifikasi'),
            'catatan' => $request->input('catatan'),
        ]);

        // Check if all 5 documents of pendaftaran are valid
        $pendaftaran = $berkas->pendaftaran;
        if ($pendaftaran && $pendaftaran->berkas()->where('status_verifikasi', 'valid')->count() >= 5) {
            $pendaftaran->update(['status_pendaftaran' => 'terverifikasi']);
        }

        return back()->with('success', 'Status dokumen berhasil diperbarui!');
    }
}
