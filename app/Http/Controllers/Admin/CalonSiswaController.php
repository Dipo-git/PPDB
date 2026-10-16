<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;

class CalonSiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $jurusanId = $request->query('jurusan_id');
        $status = $request->query('status');

        $query = Pendaftaran::with(['user', 'jurusan', 'pembayaran', 'seleksi'])->latest();

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('no_pendaftaran', 'like', "%{$search}%")
                  ->orWhere('nik', 'like', "%{$search}%")
                  ->orWhere('nisn', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($uq) use ($search) {
                      $uq->where('name', 'like', "%{$search}%")
                         ->orWhere('email', 'like', "%{$search}%");
                  });
            });
        }

        if ($jurusanId) {
            $query->where('jurusan_id', $jurusanId);
        }

        if ($status) {
            $query->where('status_pendaftaran', $status);
        }

        $pendaftar = $query->paginate(10)->withQueryString();
        $jurusan = Jurusan::where('is_active', true)->get();

        return view('admin.siswa.index', compact('pendaftar', 'jurusan', 'search', 'jurusanId', 'status'));
    }

    public function show($id)
    {
        $pendaftaran = Pendaftaran::with(['user', 'jurusan', 'berkas', 'pembayaran', 'seleksi', 'daftarUlang'])->findOrFail($id);
        return view('admin.siswa.show', compact('pendaftaran'));
    }

    public function destroy($id)
    {
        $pendaftaran = Pendaftaran::findOrFail($id);
        $user = $pendaftaran->user;
        
        $pendaftaran->delete();
        if ($user) $user->delete();

        return redirect()->route('admin.siswa.index')->with('success', 'Data calon siswa berhasil dihapus.');
    }
}
