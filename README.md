# Sistem Informasi Penerimaan Peserta Didik Baru (PPDB)

Aplikasi web PPDB untuk simulasi proses penerimaan siswa baru di SMK. Proyek ini dibuat sebagai tugas mata kuliah **Pemrograman 2**.

## Tentang Aplikasi

Aplikasi menyediakan alur pendaftaran online untuk calon siswa dan pengelolaan seleksi untuk panitia/admin. Pengguna dapat mendaftar dan masuk dengan peran siswa, sementara admin mengelola data serta memantau proses penerimaan.

### Fitur

- Registrasi dan login calon siswa.
- Pengisian formulir pendaftaran dan pemilihan jurusan.
- Pengunggahan berkas persyaratan.
- Informasi pembayaran dan pengunggahan bukti pembayaran.
- Dashboard siswa untuk melihat status pendaftaran, seleksi, dan hasil.
- Dashboard admin untuk mengelola jurusan dan data pendaftar.
- Verifikasi berkas dan pembayaran oleh admin.
- Pengelolaan jadwal seleksi, nilai, hasil seleksi, serta daftar ulang.
- Halaman laporan pendaftaran.

## Teknologi

- PHP 8.2 atau lebih baru
- Laravel 12
- MySQL/MariaDB
- Node.js dan npm
- Vite dan Tailwind CSS

## Persiapan

Pastikan perangkat sudah memiliki:

- [XAMPP](https://www.apachefriends.org/) dengan Apache, MySQL, dan ekstensi PHP `pdo_mysql` aktif.
- [Composer](https://getcomposer.org/)
- [Node.js LTS](https://nodejs.org/) beserta npm
- Git, jika proyek belum tersedia di komputer

## Cara Menjalankan di Komputer Lokal

### 1. Siapkan proyek dan database

Jika belum mengunduh proyek:

```bash
git clone <URL_REPOSITORY>
cd PPDB
```

Jalankan Apache dan MySQL dari XAMPP, lalu buka phpMyAdmin di `http://localhost/phpmyadmin` dan buat database bernama `ppdb`.

### 2. Pasang dependensi

Dari folder proyek, jalankan:

```bash
composer install
npm install
```

### 3. Atur konfigurasi aplikasi

Salin file konfigurasi contoh:

```bash
copy .env.example .env
```

Pada Windows PowerShell, bila perintah `copy` tidak tersedia, gunakan:

```powershell
Copy-Item .env.example .env
```

Buka `.env` dan sesuaikan konfigurasi aplikasi serta database lokal. Contoh untuk MySQL XAMPP dengan konfigurasi standar:

```env
APP_NAME="PPDB SMK 2026"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://127.0.0.1:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ppdb
DB_USERNAME=root
DB_PASSWORD=
```

Jika MySQL XAMPP menggunakan kata sandi atau port berbeda, sesuaikan nilainya. Jangan mengunggah `.env` ke repository karena file ini dapat berisi konfigurasi dan rahasia lokal.

### 4. Buat application key dan siapkan tabel

```bash
php artisan key:generate
php artisan migrate --seed
php artisan storage:link
```

Seeder membuat data jurusan dan akun demo. Perintah `migrate --seed` tidak menghapus data yang sudah ada. Hindari `migrate:fresh` pada database yang berisi data penting karena perintah tersebut menghapus semua tabel.

### 5. Build aset dan jalankan aplikasi

```bash
npm run build
php artisan serve
```

Buka alamat yang ditampilkan Artisan, biasanya `http://127.0.0.1:8000`. Untuk pengembangan frontend dengan Vite, jalankan `npm run dev` di terminal terpisah selama server Laravel berjalan.

## Akun Demo

Setelah menjalankan seeder, akun berikut dapat digunakan:

| Peran | Username atau email | Kata sandi |
|---|---|---|
| Admin | `admin` atau `admin@ppdb.test` | `password` |
| Siswa (sudah memiliki data pendaftaran demo) | `budi` atau `budi@ppdb.test` | `password` |
| Siswa (akun baru demo) | `siti` atau `siti@ppdb.test` | `password123` |

Akun admin juga dapat dibuka melalui `http://127.0.0.1:8000/admin/login`. Akun dan data demo hanya untuk pengujian lokal; ganti kata sandi dan jangan gunakan kredensial tersebut untuk aplikasi publik.

## Panduan Penggunaan

### Calon siswa

1. Buka halaman utama, lalu pilih **Daftar Baru** untuk membuat akun, atau **Masuk Portal** jika sudah punya akun.
2. Masuk ke dashboard siswa dan lengkapi formulir pendaftaran, termasuk data diri, sekolah asal, wali, dan pilihan jurusan.
3. Unggah dokumen persyaratan pada menu berkas. Pantau status verifikasi dan perbaiki berkas jika diminta admin.
4. Buka menu pembayaran untuk melihat tagihan, lalu unggah bukti pembayaran sesuai instruksi aplikasi.
5. Setelah berkas dan pembayaran diproses, pantau dashboard untuk informasi jadwal seleksi, kartu peserta, dan pengumuman hasil.
6. Jika dinyatakan diterima, lengkapi konfirmasi daftar ulang melalui menu daftar ulang.

### Admin/panitia

1. Masuk sebagai admin melalui halaman login admin menggunakan akun demo di atas.
2. Gunakan dashboard untuk memantau pendaftar.
3. Kelola jurusan dan kuotanya, lalu periksa data siswa, berkas, serta pembayaran pada menu yang tersedia.
4. Atur jadwal seleksi, masukkan nilai, dan perbarui hasil seleksi.
5. Pantau daftar ulang serta buka laporan untuk melihat rekapitulasi.

## Pengujian

Jalankan test aplikasi dengan:

```bash
php artisan test
```

## Catatan Repository

- Jangan commit `.env`, kredensial, file upload siswa, atau database produksi.
- Folder `vendor` dan `node_modules` tidak perlu diunggah; keduanya dapat dibuat ulang dengan Composer dan npm.
- File hasil build frontend dibuat dengan `npm run build`.
