<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;

class VerifikasiPembayaranController extends Controller
{
    public function index(Request $request)
    {
        $status = $request->query('status', 'menunggu_verifikasi');

        $query = Pembayaran::with(['pendaftaran.user', 'pendaftaran.jurusan'])->latest();

        if ($status !== 'semua') {
            $query->where('status', $status);
        }

        $pembayaranList = $query->paginate(15)->withQueryString();

        return view('admin.pembayaran.index', compact('pembayaranList', 'status'));
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', 'in:terverifikasi,ditolak'],
            'catatan_admin' => ['nullable', 'string', 'max:500'],
        ]);

        $pembayaran = Pembayaran::findOrFail($id);
        $pembayaran->update([
            'status' => $request->input('status'),
            'catatan_admin' => $request->input('catatan_admin'),
        ]);

        return back()->with('success', 'Status verifikasi pembayaran berhasil disimpan!');
    }
}
