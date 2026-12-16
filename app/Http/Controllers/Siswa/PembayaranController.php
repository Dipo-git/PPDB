<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PembayaranController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $pendaftaran = $user->getOrCreatePendaftaran();
        $pembayaran = $pendaftaran->pembayaran;

        // Check if berkas is verified
        $berkasValidCount = $pendaftaran->berkas()->where('status_verifikasi', 'valid')->count();
        $isBerkasVerified = ($pendaftaran->status_pendaftaran === 'terverifikasi') || ($berkasValidCount >= 5);

        return view('siswa.pembayaran.index', compact('pendaftaran', 'pembayaran', 'isBerkasVerified', 'berkasValidCount'));
    }

    public function uploadBukti(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => ['required', 'in:transfer_bank,qris_manual,tunai'],
            'tanggal_bayar' => ['nullable', 'date'],
            'bukti_transfer' => ['required', 'file', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $user = Auth::user();
        $pendaftaran = $user->getOrCreatePendaftaran();

        $berkasValidCount = $pendaftaran->berkas()->where('status_verifikasi', 'valid')->count();
        $isBerkasVerified = ($pendaftaran->status_pendaftaran === 'terverifikasi') || ($berkasValidCount >= 5);

        if (!$isBerkasVerified) {
            return back()->with('error', 'Pembayaran belum dapat diproses karena berkas pendaftaran Anda belum diverifikasi oleh panitia.');
        }

        $pembayaran = $pendaftaran->pembayaran;

        if ($pembayaran->bukti_transfer_path && Storage::disk('public')->exists($pembayaran->bukti_transfer_path)) {
            Storage::disk('public')->delete($pembayaran->bukti_transfer_path);
        }

        $path = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        $pembayaran->update([
            'metode_pembayaran' => $request->input('metode_pembayaran'),
            'bukti_transfer_path' => $path,
            'tanggal_bayar' => $request->input('tanggal_bayar', now()->toDateString()),
            'status' => 'menunggu_verifikasi',
            'catatan_admin' => null,
        ]);

        return back()->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi bagian keuangan.');
    }
}
