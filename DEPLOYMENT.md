# PANDUAN DEPLOYMENT APLIKASI PPDB KE WEB HOSTING

Dokumen ini memuat panduan komprehensif langkah demi langkah untuk mengunggah dan menjalankan aplikasi **Penerimaan Peserta Didik Baru (PPDB)** ke layanan Web Hosting publik (cPanel / VPS Linux / Cloud Hosting) maupun Local Server XAMPP.

---

## 1. Akun Default Sistem

| Peran | Username / Email | Password | Hak Akses |
|---|---|---|---|
| **Administrator (Panitia PPDB)** | `admin` / `admin@ppdb.test` | `admin123` | Akses penuh dashboard, verifikasi berkas, validasi pembayaran, input nilai tes, penetapan kelulusan, & cetak laporan. |
| **Calon Siswa Demo 1** | `budi` / `budi@ppdb.test` | `password123` | Sudah submit formulir biodata pendaftaran (Status: Diajukan). |
| **Calon Siswa Demo 2** | `siti` / `siti@ppdb.test` | `password123` | Akun baru, belum mengisi formulir pendaftaran. |

---

## 2. Persyaratan Server Hosting

- **PHP Version:** PHP 8.2 atau lebih baru
- **Ekstensi PHP Wajib:** `BCMath`, `Ctype`, `Fileinfo`, `JSON`, `Mbstring`, `OpenSSL`, `PDO`, `pdo_mysql`, `Tokenizer`, `XML`, `cURL`, `GD`
- **Database:** MySQL 8.x atau MariaDB 10.4+
- **Apache/Nginx Module:** `mod_rewrite` aktif untuk URL routing Laravel

---

## 3. Opsi A: Panduan Deploy ke Shared Hosting (cPanel)

Shared hosting cPanel adalah opsi paling umum dan terjangkau untuk sekolah. Ikuti 5 langkah berikut:

### Langkah 1: Persiapkan Berkas Aset Frontend
Pastikan aset CSS dan JS Tailwind sudah terkompilasi (sudah dilakukan di folder `public/build/`).
Jika melakukan perubahan kode UI di lokal, jalankan terlebih dahulu:
```bash
npm run build
```

### Langkah 2: Buat Database di cPanel
1. Masuk ke cPanel akun hosting Anda.
2. Buka menu **MySQL Database Wizard**:
   - Buat database baru (misal: `u12345_ppdb`).
   - Buat user database baru (misal: `u12345_dbuser`) dan buat password yang kuat.
   - Berikan hak akses penuh (**ALL PRIVILEGES**) kepada user tersebut ke database.
3. Buka menu **phpMyAdmin** di cPanel:
   - Pilih database yang baru dibuat.
   - Klik tab **Import**.
   - Pilih file `database/ppdb_db.sql` yang telah disediakan di proyek ini.
   - Klik **Go / Kirim** untuk mengimpor seluruh tabel relasional dan data awal.

### Langkah 3: Upload File Proyek ke File Manager
Ada dua struktur folder umum di cPanel:

#### Struktur Rekomendasi (Keamanan Maksimal):
Letakkan file core Laravel di luar direktori `public_html` agar file `.env` dan kode backend tidak bisa diakses publik secara langsung.
1. Buat folder baru di root direktori Anda (sejajar dengan `public_html`), misalnya folder `ppdb_core/`.
2. Upload seluruh file proyek **KECUALI folder `public`** ke dalam folder `ppdb_core/`.
3. Buka folder `public/` dari proyek Anda di lokal, lalu upload seluruh isinya langsung ke dalam direktori `public_html/`.
4. Buka dan edit file `public_html/index.php`:
   Ubah baris path autoload dan bootstrap menjadi:
   ```php
   require __DIR__.'/../ppdb_core/vendor/autoload.php';
   $app = require_once __DIR__.'/../ppdb_core/bootstrap/app.php';
   ```

### Langkah 4: Konfigurasi File `.env`
1. Buka folder proyek (`ppdb_core/`), temukan file `.env` (atau rename `.env.example` menjadi `.env`).
2. Sesuaikan konfigurasi berikut:
   ```env
   APP_NAME="PPDB SMK 2026"
   APP_ENV=production
   APP_DEBUG=false
   APP_URL=https://nama-domain-anda.com

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=u12345_ppdb
   DB_USERNAME=u12345_dbuser
   DB_PASSWORD=PasswordDatabaseAndaTadi

   FILESYSTEM_DISK=public
   SESSION_DRIVER=database
   ```
3. Generate Application Key jika belum terisi:
   ```bash
   php artisan key:generate
   ```

### Langkah 5: Membuat Symbolic Link Storage di Hosting
Agar file berkas (KK, Foto, Bukti Bayar) yang diupload siswa bisa dilihat secara publik di browser:

**Cara 1 (Jika cPanel memiliki Terminal/SSH):**
Jalankan perintah:
```bash
php artisan storage:link
```

**Cara 2 (Jika tidak ada akses Terminal / SSH):**
Buat file baru di dalam `public_html/symlink.php` dengan isi:
```php
<?php
$target = $_SERVER['DOCUMENT_ROOT'] . '/../ppdb_core/storage/app/public';
$shortcut = $_SERVER['DOCUMENT_ROOT'] . '/storage';
symlink($target, $shortcut);
echo "Symlink storage berhasil dibuat!";
?>
```
Buka `https://nama-domain-anda.com/symlink.php` satu kali melalui browser, lalu segera hapus file `symlink.php` tersebut demi keamanan.

---

## 4. Opsi B: Panduan Deploy ke VPS Linux (Ubuntu / Nginx / Apache)

Jika menggunakan VPS (DigitalOcean, AWS, Linode, IDCloudHost, dsb):

```bash
# 1. Update paket & clone repository
sudo apt update && sudo apt install -y php8.2 php8.2-fpm php8.2-mysql php8.2-curl php8.2-xml php8.2-mbstring php8.2-zip nginx mysql-server git composer
cd /var/www/
git clone <URL_REPO_ANDA> ppdb
cd ppdb

# 2. Install dependensi composer
composer install --no-dev --optimize-autoloader

# 3. Setup environment & database
cp .env.example .env
nano .env # Sesuaikan DB_DATABASE, DB_USERNAME, DB_PASSWORD, APP_URL
php artisan key:generate
php artisan migrate --force
php artisan db:seed --force
php artisan storage:link

# 4. Atur permission folder storage & bootstrap/cache
sudo chown -R www-data:www-data /var/www/ppdb/storage /var/www/ppdb/bootstrap/cache
sudo chmod -R 775 /var/www/ppdb/storage /var/www/ppdb/bootstrap/cache

# 5. Optimasi Cache Laravel untuk Produksi
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

### Konfigurasi Nginx Server Block:
```nginx
server {
    listen 80;
    server_name ppdb.sekolah-anda.sch.id;
    root /var/www/ppdb/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;
    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.2-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

---

## 5. Fitur Siap Pakai & Checklist Pengujian

- [x] **Autentikasi:** Login & Register akun Siswa, Multi-role Guard (Admin & Siswa).
- [x] **Manajemen Jurusan:** Admin dapat menambah, mengedit kuota, dan menonaktifkan program keahlian.
- [x] **Pendaftaran Siswa:** Pengisian biodata multi-section (data diri, wali, asal sekolah, nilai rapor, pilihan jurusan).
- [x] **Upload Berkas Persyaratan:** Upload dokumen PDF/JPG/PNG ke disk storage dengan validasi tipe dan ukuran file.
- [x] **Verifikasi Dokumen:** Admin memverifikasi berkas dengan preview gambar/PDF dan catatan revisi.
- [x] **Pembayaran Manual:** Tagihan invoice otomatis, siswa upload struk bukti transfer/QRIS, admin memvalidasi status lunas.
- [x] **Seleksi & Ujian:** Penjadwalan tanggal/sesi/ruangan, cetak Kartu Peserta Ujian berfoto.
- [x] **Penilaian & Yudisium:** Input skor ujian terbobot (60% akademik + 40% wawancara), penetapan status Lulus / Cadangan / Tidak Lulus.
- [x] **Daftar Ulang:** Formulir konfirmasi registrasi ulang bagi siswa yang dinyatakan diterima.
- [x] **Laporan & Rekap:** Rekapitulasi per jurusan dan keuangan, print preview PDF resmi sekolah (*Kop Surat & Tanda Tangan*).
