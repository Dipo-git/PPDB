<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DaftarUlang;
use Illuminate\Http\Request;

class DaftarUlangController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status');

        $query = DaftarUlang::with(['pendaftaran.user', 'pendaftaran.jurusan'])->latest();

        if ($status) {
            $query->where('status', $status);
        }

        $daftarUlangList = $query->paginate(15)->withQueryString();

        return view('admin.daftar-ulang.index', compact('daftarUlangList', 'status'));
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'in:belum,diproses,selesai'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $daftarUlang = DaftarUlang::findOrFail($id);
        $daftarUlang->update([
            'status' => $request->input('status'),
            'catatan' => $request->input('catatan'),
        ]);

        if ($request->input('status') === 'selesai') {
            $daftarUlang->pendaftaran->update(['status_pendaftaran' => 'selesai']);
        }

        return back()->with('success', 'Status daftar ulang siswa berhasil diverifikasi!');
    }
}
