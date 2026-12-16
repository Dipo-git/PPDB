<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JurusanController;
use App\Http\Controllers\Admin\CalonSiswaController;
use App\Http\Controllers\Admin\VerifikasiBerkasController;
use App\Http\Controllers\Admin\VerifikasiPembayaranController;
use App\Http\Controllers\Admin\SeleksiController;
use App\Http\Controllers\Admin\DaftarUlangController as AdminDaftarUlangController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Siswa\DashboardController as SiswaDashboardController;
use App\Http\Controllers\Siswa\PendaftaranController;
use App\Http\Controllers\Siswa\BerkasController;
use App\Http\Controllers\Siswa\PembayaranController;
use App\Http\Controllers\Siswa\SeleksiController as SiswaSeleksiController;
use App\Http\Controllers\Siswa\DaftarUlangController as SiswaDaftarUlangController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/
Route::get('/', [LandingController::class, 'index'])->name('landing');

Route::get('/home', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin() 
            ? redirect()->route('admin.dashboard') 
            : redirect()->route('siswa.dashboard');
    }
    return redirect()->route('landing');
})->name('home');

/*
|--------------------------------------------------------------------------
| Authentication Routes
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::get('/admin/login', [AuthController::class, 'showAdminLoginForm'])->name('admin.login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->middleware(['auth', 'role.admin'])->name('admin.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    // Data Master - Jurusan
    Route::get('/jurusan', [JurusanController::class, 'index'])->name('jurusan.index');
    Route::post('/jurusan', [JurusanController::class, 'store'])->name('jurusan.store');
    Route::put('/jurusan/{id}', [JurusanController::class, 'update'])->name('jurusan.update');
    Route::delete('/jurusan/{id}', [JurusanController::class, 'destroy'])->name('jurusan.destroy');

    // Data Calon Siswa
    Route::get('/siswa', [CalonSiswaController::class, 'index'])->name('siswa.index');
    Route::get('/siswa/{id}', [CalonSiswaController::class, 'show'])->name('siswa.show');
    Route::delete('/siswa/{id}', [CalonSiswaController::class, 'destroy'])->name('siswa.destroy');

    // Verifikasi Berkas
    Route::get('/verifikasi', [VerifikasiBerkasController::class, 'index'])->name('verifikasi.index');
    Route::put('/verifikasi/{id}', [VerifikasiBerkasController::class, 'verify'])->name('verifikasi.verify');

    // Verifikasi Pembayaran
    Route::get('/pembayaran', [VerifikasiPembayaranController::class, 'index'])->name('pembayaran.index');
    Route::put('/pembayaran/{id}', [VerifikasiPembayaranController::class, 'verify'])->name('pembayaran.verify');

    // Seleksi & Kelulusan
    Route::get('/seleksi/jadwal', [SeleksiController::class, 'jadwal'])->name('seleksi.jadwal');
    Route::put('/seleksi/jadwal/{id}', [SeleksiController::class, 'updateJadwal'])->name('seleksi.updateJadwal');
    Route::get('/seleksi/nilai', [SeleksiController::class, 'nilai'])->name('seleksi.nilai');
    Route::put('/seleksi/nilai/{id}', [SeleksiController::class, 'updateNilai'])->name('seleksi.updateNilai');
    Route::get('/seleksi/hasil', [SeleksiController::class, 'hasil'])->name('seleksi.hasil');
    Route::put('/seleksi/hasil/{id}', [SeleksiController::class, 'updateHasil'])->name('seleksi.updateHasil');

    // Daftar Ulang Admin (Dialihkan ke Hasil Seleksi)
    Route::redirect('/daftar-ulang', '/admin/seleksi/hasil')->name('daftar-ulang.index');

    // Laporan
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});

/*
|--------------------------------------------------------------------------
| Siswa Routes
|--------------------------------------------------------------------------
*/
Route::prefix('siswa')->middleware(['auth', 'role.siswa'])->name('siswa.')->group(function () {
    // Dashboard
    Route::get('/dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');

    // Pendaftaran
    Route::get('/pendaftaran', [PendaftaranController::class, 'showForm'])->name('pendaftaran.form');
    Route::post('/pendaftaran', [PendaftaranController::class, 'updateForm'])->name('pendaftaran.update');
    Route::post('/pendaftaran/store', [PendaftaranController::class, 'updateForm'])->name('pendaftaran.store');

    // Berkas
    Route::get('/berkas', [BerkasController::class, 'index'])->name('berkas.index');
    Route::post('/berkas', [BerkasController::class, 'upload'])->name('berkas.upload');

    // Pembayaran
    Route::get('/pembayaran', [PembayaranController::class, 'index'])->name('pembayaran.index');
    Route::post('/pembayaran/upload', [PembayaranController::class, 'uploadBukti'])->name('pembayaran.upload');

    // Seleksi & Kartu Ujian
    Route::get('/seleksi', [SiswaSeleksiController::class, 'kartuUjian'])->name('seleksi.kartu');
    Route::get('/seleksi/index', [SiswaSeleksiController::class, 'kartuUjian'])->name('seleksi.index');

    // Hasil Seleksi
    Route::get('/hasil', [SiswaSeleksiController::class, 'pengumumanHasil'])->name('hasil.index');

    // Daftar Ulang
    Route::get('/daftar-ulang', [SiswaDaftarUlangController::class, 'index'])->name('daftar-ulang.index');
    Route::post('/daftar-ulang', [SiswaDaftarUlangController::class, 'konfirmasi'])->name('daftar-ulang.konfirmasi');
    Route::post('/daftar-ulang/confirm', [SiswaDaftarUlangController::class, 'konfirmasi'])->name('daftar-ulang.confirm');
});
