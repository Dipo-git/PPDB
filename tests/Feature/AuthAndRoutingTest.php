<?php

namespace Tests\Feature;

use App\Models\User;
use Tests\TestCase;

class AuthAndRoutingTest extends TestCase
{
    public function test_landing_page_accessible(): void
    {
        $response = $this->get('/');
        $response->assertStatus(200);
    }

    public function test_siswa_login_and_access_routes(): void
    {
        $siswa = User::where('role', 'siswa')->first();
        $this->assertNotNull($siswa, 'Akun siswa harus ada di database.');

        // Test login POST
        $response = $this->post('/login', [
            'login' => $siswa->email,
            'password' => 'password',
        ]);
        $response->assertRedirect(route('siswa.dashboard'));

        // Test authenticated siswa routes
        $this->actingAs($siswa);

        $routes = [
            'siswa.dashboard',
            'siswa.pendaftaran.form',
            'siswa.berkas.index',
            'siswa.pembayaran.index',
            'siswa.seleksi.kartu',
            'siswa.hasil.index',
            'siswa.daftar-ulang.index',
        ];

        foreach ($routes as $routeName) {
            $resp = $this->get(route($routeName));
            $resp->assertStatus(200);
        }
    }

    public function test_admin_login_and_access_routes(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin, 'Akun admin harus ada di database.');

        // Test login POST
        $response = $this->post('/login', [
            'login' => $admin->email,
            'password' => 'password',
        ]);
        $response->assertRedirect(route('admin.dashboard'));

        // Test authenticated admin routes
        $this->actingAs($admin);

        $routes = [
            'admin.dashboard',
            'admin.jurusan.index',
            'admin.siswa.index',
            'admin.verifikasi.index',
            'admin.pembayaran.index',
            'admin.seleksi.jadwal',
            'admin.seleksi.nilai',
            'admin.seleksi.hasil',
            'admin.daftar-ulang.index',
            'admin.laporan.index',
        ];

        foreach ($routes as $routeName) {
            $resp = $this->get(route($routeName));
            $resp->assertStatus(200);
        }
    }
}
