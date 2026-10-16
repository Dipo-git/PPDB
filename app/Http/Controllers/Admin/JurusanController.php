<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::withCount('pendaftaran')->latest()->get();
        return view('admin.jurusan.index', compact('jurusan'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:jurusan,kode'],
            'nama' => ['required', 'string', 'max:150'],
            'kuota' => ['required', 'integer', 'min:1'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $data['is_active'] = $request->boolean('is_active', true);

        Jurusan::create($data);

        return back()->with('success', 'Jurusan baru berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $jurusan = Jurusan::findOrFail($id);

        $data = $request->validate([
            'kode' => ['required', 'string', 'max:20', 'unique:jurusan,kode,' . $jurusan->id],
            'nama' => ['required', 'string', 'max:150'],
            'kuota' => ['required', 'integer', 'min:1'],
            'deskripsi' => ['nullable', 'string'],
        ]);

        $data['is_active'] = $request->boolean('is_active');

        $jurusan->update($data);

        return back()->with('success', 'Data jurusan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $jurusan = Jurusan::findOrFail($id);
        
        if ($jurusan->pendaftaran()->count() > 0) {
            return back()->with('error', 'Tidak dapat menghapus jurusan yang sudah memiliki pendaftar.');
        }

        $jurusan->delete();

        return back()->with('success', 'Jurusan berhasil dihapus.');
    }
}
