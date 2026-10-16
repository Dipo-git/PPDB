<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jurusan = [
            [
                'kode' => 'RPL',
                'nama' => 'Rekayasa Perangkat Lunak',
                'deskripsi' => 'Fokus pada pengembangan aplikasi web, mobile, sistem informasi, dan komputasi awan.',
                'kuota' => 72,
                'is_active' => true,
            ],
            [
                'kode' => 'TKJ',
                'nama' => 'Teknik Komputer dan Jaringan',
                'deskripsi' => 'Mempelajari arsitektur jaringan komputer, administrasi server, keamanan siber, dan mikrotik.',
                'kuota' => 72,
                'is_active' => true,
            ],
            [
                'kode' => 'DKV',
                'nama' => 'Desain Komunikasi Visual',
                'deskripsi' => 'Desain grafis modern, animasi 2D/3D, UI/UX design, videografi, dan periklanan digital.',
                'kuota' => 36,
                'is_active' => true,
            ],
            [
                'kode' => 'SIJA',
                'nama' => 'Sistem Informatika Jaringan dan Aplikasi',
                'deskripsi' => 'Program 4 tahun yang menggabungkan integrasi cloud computing, IoT, dan otomasi industri.',
                'kuota' => 36,
                'is_active' => true,
            ],
        ];

        foreach ($jurusan as $j) {
            Jurusan::updateOrCreate(['kode' => $j['kode']], $j);
        }
    }
}
?>
