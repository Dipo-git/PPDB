<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\Pembayaran;
use App\Models\Pendaftaran;
use App\Models\Seleksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin Default
        User::updateOrCreate(
            ['email' => 'admin@ppdb.test'],
            [
                'name' => 'Administrator PPDB',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'phone' => '081234567890',
            ]
        );

        // 2. Akun Siswa Demo 1 (Budi Santoso - Sudah submit formulir)
        $siswa1 = User::updateOrCreate(
            ['email' => 'budi@ppdb.test'],
            [
                'name' => 'Budi Santoso',
                'username' => 'budi',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'phone' => '082198765432',
            ]
        );

        $rpl = Jurusan::where('kode', 'RPL')->first();

        $pendaftaran1 = Pendaftaran::updateOrCreate(
            ['user_id' => $siswa1->id],
            [
                'jurusan_id' => $rpl?->id,
                'no_pendaftaran' => 'PPDB-2026-0001',
                'jalur' => 'reguler',
                'nik' => '3271012345670001',
                'nisn' => '0071234567',
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '2010-05-15',
                'jenis_kelamin' => 'L',
                'asal_sekolah' => 'SMP Negeri 1 Bandung',
                'nilai_rata_rapor' => 88.50,
                'alamat' => 'Jl. Asia Afrika No. 123, Bandung',
                'nama_wali' => 'Bambang Santoso',
                'no_wali' => '081211112222',
                'tanggal_daftar' => now()->toDateString(),
                'status_pendaftaran' => 'diajukan',
                'catatan_admin' => 'Menunggu verifikasi kelengkapan berkas fisik.',
            ]
        );

        Pembayaran::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran1->id],
            [
                'invoice_number' => 'INV-PPDB-2026-0001',
                'nominal' => 150000,
                'metode_pembayaran' => 'transfer_bank',
                'status' => 'belum_bayar',
            ]
        );

        Seleksi::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran1->id],
            [
                'status_kehadiran' => 'terjadwal',
                'hasil' => 'menunggu',
            ]
        );

        // 3. Akun Siswa Demo 2 (Siti Aminah - Akun Baru Belum Isi Formulir)
        User::updateOrCreate(
            ['email' => 'siti@ppdb.test'],
            [
                'name' => 'Siti Aminah',
                'username' => 'siti',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'phone' => '085712345678',
            ]
        );
    }
}
