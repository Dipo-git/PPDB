# PERANCANGAN SISTEM PENERIMAAN PESERTA DIDIK BARU (PPDB)

## 1. Gambaran Umum

Proyek ini merupakan aplikasi web **Penerimaan Peserta Didik Baru (PPDB)** berbasis full-stack dengan dua aktor utama, yaitu **Admin (Panitia PPDB)** dan **Calon Peserta Didik (Siswa)**. Tampilan antarmuka mengadopsi estetika visual modern **Glassmorphism** dengan palet warna elegan, border semi-transparan, efek blur (*backdrop-filter*), dan kartu interaktif.

Sistem ini dirancang tidak hanya untuk memenuhi standar tugas kuliah Pemrograman 2, melainkan juga dibangun dengan arsitektur produksi standar industri menggunakan **Laravel**, **Tailwind CSS**, dan basis data relasional **MySQL**, sehingga siap untuk dideploy ke layanan web hosting publik (cPanel / VPS / Cloud Server).

### 1.1 Tech Stack (Teknologi yang Digunakan)

Sistem dibangun menggunakan ekosistem modern yang teruji:
- **Backend & Web Framework:** **Laravel 11 / 12 (PHP 8.2+)** dengan pola arsitektur **MVC (Model-View-Controller)**, Eloquent ORM, Database Migrations, dan Seeders.
- **Frontend & UI Templating:** **Laravel Blade Template Engine**, dipadukan dengan **Tailwind CSS** (via Vite) untuk utility-first styling dan custom utilities Glassmorphism.
- **Interaktivitas & Visualisasi Data:** **JavaScript (Vanilla / Alpine.js)** untuk interaktivitas DOM, modal, sidebar responsif, serta **Chart.js** untuk grafik statistik dashboard.
- **Database:** **MySQL 8.x / MariaDB (XAMPP)** dengan skema relasional terindeks (*Primary & Foreign Keys*).
- **File & Media Storage:** **Laravel Storage System (`storage/app/public`)** dengan symbolic link (`php artisan storage:link`) untuk penyimpanan berkas dokumen asli (PDF, JPG, PNG).
- **Target Deployment:** Web Hosting (cPanel / Apache / Nginx / VPS Linux / Cloud Hosting) yang mendukung PHP & MySQL.

---

### 1.2 Model Proses Alur PPDB

Alur kerja aplikasi dirancang komprehensif, mencerminkan proses pendaftaran sekolah yang sesungguhnya:

```text
Registrasi Akun Siswa
       ↓
Login ke Dashboard Siswa
       ↓
Pengisian Formulir Biodata & Jurusan
       ↓
Unggah Dokumen Berkas Persyaratan (File Storage)
       ↓
Submit Pendaftaran Final (Status: Diajukan)
       ↓
Verifikasi Berkas oleh Panitia (Admin)
       ↓
Penerbitan Tagihan Biaya Pendaftaran
       ↓
Unggah Bukti Transfer / Pembayaran oleh Siswa
       ↓
Verifikasi Pembayaran oleh Admin
       ↓
Penerbitan Jadwal & Kartu Peserta Ujian Seleksi
       ↓
Pelaksanaan Ujian & Input Nilai oleh Admin
       ↓
Penetapan & Pengumuman Hasil Seleksi (Lulus / Tidak Lulus)
       ↓
Konfirmasi Daftar Ulang bagi Siswa yang Diterima
```

---

## 2. Batasan Sistem

Agar implementasi tetap terarah, memiliki performa optimal, dan selesai sesuai tenggat waktu tugas, batasan sistem ditentukan sebagai berikut:

1. **Aktor & Otorisasi:** Sistem memiliki 2 role utama (**Admin** dan **Siswa**) yang dikontrol menggunakan sistem autentikasi session Laravel dan Role-Based Middleware.
2. **Penyimpanan Data Nyata:** Seluruh data master, transaksi pendaftaran, nilai, dan akun tersimpan di basis data **MySQL**.
3. **Penyimpanan Berkas Nyata:** Upload berkas (KK, Akta, Ijazah, Rapor, Foto, Bukti Bayar) disimpan langsung ke disk server (`storage/app/public/berkas/`) dengan validasi MIME tipe dan batas ukuran maksimal (maks 2MB per file).
4. **Mekanisme Pembayaran:** Menggunakan sistem **Konfirmasi Pembayaran Manual** (siswa mengunggah bukti struk transfer bank / QRIS statis, admin memvalidasi mutasi dan mengubah status pembayaran). Tidak menggunakan gateway otomatis berbayar (Midtrans/Xendit) untuk menjaga kemudahan setup dan hosting gratis/mandiri.
5. **Ujian & Seleksi:** Bukan *Computer-Based Test (CBT)* real-time di browser, melainkan sistem pengelolaan sesi jadwal tes, absensi kehadiran, penginputan nilai tes oleh panitia, serta kalkulasi kelulusan otomatis berdasarkan passing grade atau kuota jurusan.
6. **Notifikasi:** Status proses dipantau langsung melalui dashboard interaktif siswa dan admin (*in-app status timeline*).
7. **Laporan & Cetak:** Rekap pendaftaran dan bukti kelulusan dapat dicetak langsung menggunakan styling *Print-Friendly CSS* (Cetak PDF via browser).
8. **Kesiapan Hosting:** Proyek disiapkan dengan konfigurasi `.env`, script migrasi otomatis, dan struktur symlink public agar mudah diunggah ke cPanel / VPS.

---

## 3. Aktor dan Hak Akses Sistem

### 3.1 Admin (Panitia PPDB)
- Melakukan autentikasi (Login & Logout) ke portal administrasi.
- Mengakses Dashboard Statistik (Total Pendaftar, Rasio Gender, Status Verifikasi, Rekap Pembayaran, dan Grafik Jurusan via Chart.js).
- Mengelola Data Master Jurusan (CRUD: Tambah jurusan, edit kuota, deskripsi, status aktif).
- Mengelola Data Calon Siswa (CRUD & Detail Profil Lengkap).
- Memeriksa dokumen berkas siswa secara visual (preview file) dan memberikan status Validasi / Revisi beserta catatan catatan koreksi.
- Memverifikasi transaksi pembayaran dan mencocokkan bukti transfer.
- Mengatur jadwal ujian seleksi (tanggal, sesi, ruangan) dan menginput nilai ujian per peserta.
- Mengubah status kelulusan (Lulus / Cadangan / Tidak Lulus) dan mengelola proses daftar ulang.
- Menyaring data dan mencetak Laporan Rekapitulasi PPDB.

### 3.2 Siswa (Calon Peserta Didik)
- Melakukan registrasi akun baru mandiri dan login ke portal siswa.
- Mengakses Dashboard Pribadi dengan widget *Progress Bar Alur PPDB* dan kartu status terkini.
- Mengisi dan memperbarui formulir biodata pendaftaran (Data Diri, Asal Sekolah, Nilai Rapor, Pilihan Jurusan).
- Mengunggah berkas persyaratan asli (Format: PDF, JPG, PNG) dan melihat catatan perbaikan jika berkas ditolak.
- Mengunduh/melihat tagihan biaya pendaftaran serta mengunggah bukti transfer pembayaran.
- Melihat jadwal ujian seleksi dan mencetak Kartu Tanda Peserta Ujian.
- Melihat pengumuman hasil seleksi secara transparan.
- Melakukan konfirmasi daftar ulang jika dinyatakan diterima.

---

## 4. Struktur Hirarki Menu

### 4.1 Menu Admin
```text
PORTAL ADMIN PPDB
│
├── Dashboard (Statistik, Grafik Chart.js, Quick Overview)
│
├── Data Master
│   ├── Data Jurusan (CRUD + Kuota)
│   └── Data Calon Siswa (Master Record Siswa)
│
├── Transaksi & Verifikasi PPDB
│   ├── Pendaftaran Masuk (Review Biodata)
│   ├── Verifikasi Berkas (Validasi Dokumen Fisik)
│   └── Verifikasi Pembayaran (Validasi Bukti Transfer)
│
├── Seleksi & Kelulusan
│   ├── Jadwal Ujian & Ruangan
│   ├── Penilaian Seleksi (Input Skor Ujian)
│   └── Penetapan Hasil (Yudisium Kelulusan)
│
├── Daftar Ulang
│   └── Konfirmasi & Registrasi Ulang Siswa
│
├── Laporan
│   ├── Rekap Pendaftar per Jurusan
│   ├── Rekap Keuangan Pembayaran
│   └── Cetak Laporan Resmi
│
└── Profil & Pengaturan Akun
    └── Logout
```

### 4.2 Menu Siswa
```text
PORTAL SISWA
│
├── Dashboard (Timeline Progress, Pengumuman Penting, Status Card)
│
├── Formulir Pendaftaran
│   ├── Biodata Diri
│   ├── Data Orang Tua / Wali
│   ├── Nilai Rapor / Asal Sekolah
│   └── Pilihan Jurusan
│
├── Berkas Dokumen (Upload & Riwayat Status Dokumen)
│
├── Pembayaran (Detail Tagihan & Unggah Bukti Bayar)
│
├── Seleksi & Ujian (Informasi Jadwal & Cetak Kartu Peserta)
│
├── Pengumuman Hasil (Surat Keterangan Lulus / Tidak Lulus)
│
├── Daftar Ulang (Formulir Konfirmasi Siswa Diterima)
│
└── Pengaturan Akun Siswa (Ganti Password & Logout)
```

---

## 5. User Flow Diagram

### 5.1 User Flow Siswa
```mermaid
flowchart TD
    A[Halaman Utama / Landing Page] --> B{Sudah punya akun?}
    B -- Belum --> C[Halaman Registrasi Siswa]
    C --> D[Simpan Akun ke Database MySQL]
    D --> E[Login Siswa]
    B -- Sudah --> E
    E --> F[Dashboard Siswa]
    F --> G[Isi Formulir Lengkap PPDB]
    G --> H[Upload File Berkas Persyaratan]
    H --> I[Submit Final Pendaftaran]
    I --> J{Admin Verifikasi Berkas}
    J -- Perlu Perbaikan --> K[Notifikasi Revisi & Upload Ulang Berkas]
    K --> J
    J -- Berkas Valid --> L[Tampil Tagihan Biaya Pendaftaran]
    L --> M[Siswa Transfer & Upload Bukti Pembayaran]
    M --> N{Admin Verifikasi Pembayaran}
    N -- Ditolak --> M
    N -- Diterima / Lunas --> O[Terbit Jadwal Ujian & Cetak Kartu Peserta]
    O --> P[Ujian Dilaksanakan & Admin Input Nilai]
    P --> Q[Buka Pengumuman Hasil Seleksi]
    Q --> R{Status Kelulusan}
    R -- Diterima --> S[Siswa Mengisi Konfirmasi Daftar Ulang]
    S --> T[Resmi Menjadi Peserta Didik Baru (Selesai)]
    R -- Tidak Diterima --> U[Surat Terima Kasih & Penutupan (Selesai)]
```

### 5.2 User Flow Admin
```mermaid
flowchart TD
    A[Halaman Login Admin] --> B{Autentikasi Middleware Admin}
    B -- Gagal --> A
    B -- Berhasil --> C[Dashboard Admin]
    
    C --> D[Kelola Data Master Jurusan]
    C --> E[Verifikasi Pendaftaran & Berkas]
    C --> F[Verifikasi Pembayaran Siswa]
    C --> G[Manajemen Ujian & Input Nilai]
    C --> H[Rapat Kelulusan & Publikasi Hasil]
    C --> I[Validasi Daftar Ulang]
    C --> J[Export / Cetak Laporan Rekapitulasi]

    E --> E1[Lihat Preview Dokumen]
    E1 --> E2{Dokumen Sah?}
    E2 -- Tidak --> E3[Tandai Revisi + Beri Catatan]
    E2 -- Ya --> E4[Tandai Terverifikasi]

    F --> F1[Lihat Gambar Bukti Transfer]
    F1 --> F2{Dana Masuk?}
    F2 -- Valid --> F3[Ubah Status: Lunas]
    F2 -- Palsu / Kurang --> F4[Tolak Pembayaran + Catatan]

    G --> G1[Atur Tanggal, Sesi & Ruang Ujian]
    G1 --> G2[Input Nilai Siswa]
    G2 --> H
```

---

## 6. Entity Relationship Diagram (ERD) MySQL

Rancangan database relasional berikut diimplementasikan via **Laravel Eloquent Migrations**:

```mermaid
erDiagram
    USERS {
        bigint id PK
        string name
        string email UK
        string username UK
        string password
        enum role "admin, siswa"
        string phone
        string avatar
        datetime email_verified_at
        datetime created_at
        datetime updated_at
    }

    JURUSAN {
        bigint id PK
        string kode UK
        string nama
        text deskripsi
        int kuota
        boolean is_active
        datetime created_at
        datetime updated_at
    }

    PENDAFTARAN {
        bigint id PK
        bigint user_id FK
        bigint jurusan_id FK
        string no_pendaftaran UK
        enum jalur "reguler, prestasi, zonasi, afirmasi"
        string nik
        string nisn
        string tempat_lahir
        date tanggal_lahir
        enum jenis_kelamin "L, P"
        string asal_sekolah
        decimal nilai_rata_rapor
        text alamat
        string nama_wali
        string no_wali
        date tanggal_daftar
        enum status_pendaftaran "draft, diajukan, terverifikasi, ditolak, selesai"
        text catatan_admin
        datetime created_at
        datetime updated_at
    }

    BERKAS {
        bigint id PK
        bigint pendaftaran_id FK
        enum jenis_berkas "kk, akta, ijazah, rapor, pas_foto"
        string file_path
        string original_name
        string mime_type
        int file_size
        enum status_verifikasi "menunggu, valid, perbaikan"
        text catatan
        datetime created_at
        datetime updated_at
    }

    PEMBAYARAN {
        bigint id PK
        bigint pendaftaran_id FK
        string invoice_number UK
        decimal nominal
        enum metode_pembayaran "transfer_bank, qris_manual, tunai"
        string bukti_transfer_path
        date tanggal_bayar
        enum status "belum_bayar, menunggu_verifikasi, terverifikasi, ditolak"
        text catatan_admin
        datetime created_at
        datetime updated_at
    }

    SELEKSI {
        bigint id PK
        bigint pendaftaran_id FK
        datetime jadwal_ujian
        string ruangan
        string sesi
        enum status_kehadiran "terjadwal, hadir, tidak_hadir"
        decimal nilai_akademik
        decimal nilai_wawancara
        decimal nilai_akhir
        enum hasil "menunggu, lulus, tidak_lulus, cadangan"
        text catatan
        datetime created_at
        datetime updated_at
    }

    DAFTAR_ULANG {
        bigint id PK
        bigint pendaftaran_id FK
        date tanggal_daftar_ulang
        enum status "belum, diproses, selesai"
        text berkas_tambahan_path
        text catatan
        datetime created_at
        datetime updated_at
    }

    USERS ||--o| PENDAFTARAN : "memiliki"
    JURUSAN ||--o{ PENDAFTARAN : "dipilih oleh"
    PENDAFTARAN ||--o{ BERKAS : "menyertakan"
    PENDAFTARAN ||--o| PEMBAYARAN : "memiliki tagihan"
    PENDAFTARAN ||--o| SELEKSI : "mengikuti tes"
    PENDAFTARAN ||--o| DAFTAR_ULANG : "melakukan"
```

---

## 7. Skema Kamus Data Database MySQL

### 7.1 Tabel `users`
| Field | Tipe Data | Keterangan |
|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key |
| `name` | `VARCHAR(255)` | Nama lengkap |
| `username` | `VARCHAR(100) UNIQUE` | Username login unik |
| `email` | `VARCHAR(255) UNIQUE` | Alamat email unik |
| `password` | `VARCHAR(255)` | Bcrypt hash password |
| `role` | `ENUM('admin', 'siswa')` | Peran hak akses |
| `phone` | `VARCHAR(20) NULL` | Nomor WhatsApp / HP |
| `created_at` / `updated_at` | `TIMESTAMP` | Timestamp bawaan Laravel |

### 7.2 Tabel `jurusan`
| Field | Tipe Data | Keterangan |
|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key |
| `kode` | `VARCHAR(10) UNIQUE` | Contoh: `RPL`, `TKJ`, `DKV` |
| `nama` | `VARCHAR(150)` | Nama lengkap program keahlian |
| `deskripsi` | `TEXT NULL` | Gambaran umum jurusan |
| `kuota` | `INT` | Daya tampung penerimaan |
| `is_active` | `BOOLEAN DEFAULT TRUE` | Status aktif pendaftaran |

### 7.3 Tabel `pendaftaran`
| Field | Tipe Data | Keterangan |
|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key |
| `user_id` | `BIGINT UNSIGNED (FK)` | Relasi ke `users.id` |
| `jurusan_id` | `BIGINT UNSIGNED (FK)` | Relasi ke `jurusan.id` |
| `no_pendaftaran` | `VARCHAR(50) UNIQUE` | Format otomatis: `PPDB-2026-XXXX` |
| `jalur` | `ENUM('reguler','prestasi','zonasi','afirmasi')` | Jalur masuk seleksi |
| `nik` | `VARCHAR(16)` | Nomor Induk Kependudukan |
| `nisn` | `VARCHAR(10)` | Nomor Induk Siswa Nasional |
| `tempat_lahir` | `VARCHAR(100)` | Kota kelahiran |
| `tanggal_lahir` | `DATE` | Tanggal lahir |
| `jenis_kelamin` | `ENUM('L','P')` | Laki-laki / Perempuan |
| `asal_sekolah` | `VARCHAR(150)` | SMP / MTs asal |
| `nilai_rata_rapor` | `DECIMAL(5,2) NULL` | Rata-rata nilai rapor semester 1-5 |
| `alamat` | `TEXT` | Alamat tempat tinggal |
| `nama_wali` | `VARCHAR(150)` | Nama Orang Tua / Wali |
| `no_wali` | `VARCHAR(20)` | No Kontak Orang Tua / Wali |
| `tanggal_daftar` | `DATE` | Waktu submit pendaftaran |
| `status_pendaftaran` | `ENUM('draft','diajukan','terverifikasi','ditolak','selesai')` | State pendaftaran |
| `catatan_admin` | `TEXT NULL` | Catatan catatan verifikator |

### 7.4 Tabel `berkas`
| Field | Tipe Data | Keterangan |
|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key |
| `pendaftaran_id` | `BIGINT UNSIGNED (FK)` | Relasi ke `pendaftaran.id` |
| `jenis_berkas` | `ENUM('kk','akta','ijazah','rapor','pas_foto')` | Jenis dokumen |
| `file_path` | `VARCHAR(255)` | Path file di disk `storage/app/public/...` |
| `original_name` | `VARCHAR(255)` | Nama asli berkas saat diupload |
| `mime_type` | `VARCHAR(50)` | MIME type (image/png, application/pdf) |
| `file_size` | `INT` | Ukuran file dalam Bytes |
| `status_verifikasi` | `ENUM('menunggu','valid','perbaikan')` | Status cek admin |
| `catatan` | `TEXT NULL` | Alasan jika perlu revisi |

### 7.5 Tabel `pembayaran`
| Field | Tipe Data | Keterangan |
|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key |
| `pendaftaran_id` | `BIGINT UNSIGNED (FK)` | Relasi ke `pendaftaran.id` |
| `invoice_number` | `VARCHAR(50) UNIQUE` | Contoh: `INV-PPDB-2026-XXXX` |
| `nominal` | `DECIMAL(12,2)` | Biaya pendaftaran (misal: Rp 150.000) |
| `metode_pembayaran` | `ENUM('transfer_bank','qris_manual','tunai')` | Metode pembayaran |
| `bukti_transfer_path` | `VARCHAR(255) NULL` | File path gambar struk bukti transfer |
| `tanggal_bayar` | `DATE NULL` | Tanggal transfer dilakukan |
| `status` | `ENUM('belum_bayar','menunggu_verifikasi','terverifikasi','ditolak')` | Status keuangan |
| `catatan_admin` | `TEXT NULL` | Catatan validasi panitia kasir |

### 7.6 Tabel `seleksi`
| Field | Tipe Data | Keterangan |
|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key |
| `pendaftaran_id` | `BIGINT UNSIGNED (FK)` | Relasi ke `pendaftaran.id` |
| `jadwal_ujian` | `DATETIME NULL` | Waktu sesi tes seleksi |
| `ruangan` | `VARCHAR(50) NULL` | Nomor ruangan / Lab komputer |
| `sesi` | `VARCHAR(50) NULL` | Sesi 1 / Sesi 2 |
| `status_kehadiran` | `ENUM('terjadwal','hadir','tidak_hadir')` | Presensi peserta tes |
| `nilai_akademik` | `DECIMAL(5,2) DEFAULT 0` | Nilai tes potensi akademik |
| `nilai_wawancara` | `DECIMAL(5,2) DEFAULT 0` | Nilai tes wawancara / minat bakat |
| `nilai_akhir` | `DECIMAL(5,2) DEFAULT 0` | Nilai akumulasi terbobot |
| `hasil` | `ENUM('menunggu','lulus','tidak_lulus','cadangan')` | Keputusan akhir panitia |
| `catatan` | `TEXT NULL` | Keterangan tambahan hasil |

### 7.7 Tabel `daftar_ulang`
| Field | Tipe Data | Keterangan |
|---|---|---|
| `id` | `BIGINT UNSIGNED AUTO_INCREMENT` | Primary Key |
| `pendaftaran_id` | `BIGINT UNSIGNED (FK)` | Relasi ke `pendaftaran.id` |
| `tanggal_daftar_ulang`| `DATE NULL` | Tanggal konfirmasi daftar ulang |
| `status` | `ENUM('belum','diproses','selesai')` | Status registrasi ulang |
| `berkas_tambahan_path`| `VARCHAR(255) NULL` | Surat pernyataan/kesanggupan (opsional) |
| `catatan` | `TEXT NULL` | Catatan akhir panitia penerimaan |

---

## 8. Pemetaan Desain Google Stitch Project 1 ke Blade Views

Project 1 di Google Stitch (`TUGAS PEMROGRAMAN2 PPDB` - ID: `projects/11981319866892360402`) memuat **30 Screens**. Seluruh screen tersebut dipetakan secara modular ke dalam arsitektur **Blade Views** dan komponen Tailwind berikut:

| No | Modul / Halaman | Blade View Path | Fitur Utama Berdasarkan Desain Stitch |
|---|---|---|---|
| 1 | **Landing Page** | `resources/views/landing.blade.php` | Hero section, Informasi kuota jurusan, Alur pendaftaran, FAQ, CTA Daftar/Masuk |
| 2 | **Auth Login** | `resources/views/auth/login.blade.php` | Glass card form login multi-role (Admin/Siswa), validasi inline error |
| 3 | **Auth Register** | `resources/views/auth/register.blade.php` | Form pendaftaran akun siswa dengan validasi keamanan password |
| 4 | **Admin Dashboard** | `resources/views/admin/dashboard.blade.php` | Statistik cards, Grafik pendaftar (Chart.js), Tabel 5 pendaftar terbaru |
| 5 | **Admin Master Jurusan** | `resources/views/admin/jurusan/index.blade.php` | Tabel data kuota, modal tambah & edit jurusan berbasis Tailwind |
| 6 | **Admin Data Siswa** | `resources/views/admin/siswa/index.blade.php` | Data table lengkap, search real-time, filter jurusan, tombol detail & aksi CRUD |
| 7 | **Admin Detail Siswa** | `resources/views/admin/siswa/show.blade.php` | Profil lengkap calon siswa, timeline status, dan ringkasan berkas |
| 8 | **Admin Verifikasi Berkas** | `resources/views/admin/verifikasi/index.blade.php` | Antarmuka review dokumen, modal preview gambar/PDF, aksi Validasi/Tolak |
| 9 | **Admin Pembayaran** | `resources/views/admin/pembayaran/index.blade.php` | Tabel konfirmasi transfer masuk, modal zoom struk bukti transfer, verifikasi lunas |
| 10 | **Admin Jadwal Ujian** | `resources/views/admin/seleksi/jadwal.blade.php` | Penjadwalan tanggal, alokasi ruang ujian & sesi peserta |
| 11 | **Admin Input Nilai** | `resources/views/admin/seleksi/nilai.blade.php` | Form input skor tes akademik & wawancara dengan kalkulasi skor otomatis |
| 12 | **Admin Yudisium Hasil** | `resources/views/admin/seleksi/hasil.blade.php` | Filter ranking nilai, toggle status Lulus / Tidak Lulus / Cadangan |
| 13 | **Admin Daftar Ulang** | `resources/views/admin/daftar-ulang/index.blade.php` | Verifikasi penyelesaian administrasi daftar ulang bagi peserta yang lulus |
| 14 | **Admin Laporan Rekap** | `resources/views/admin/laporan/index.blade.php` | Filter tanggal & jurusan, rekapitulasi data, layout Print-Friendly (PDF) |
| 15 | **Siswa Dashboard** | `resources/views/siswa/dashboard.blade.php` | Stepper Progress Bar PPDB, kartu status pendaftaran, alert instruksi tahap berikutnya |
| 16 | **Siswa Form Pendaftaran** | `resources/views/siswa/pendaftaran/form.blade.php` | Formulir multi-section (Data Pribadi, Asal Sekolah, Nilai Rapor, Pilihan Jurusan) |
| 17 | **Siswa Upload Berkas** | `resources/views/siswa/berkas/index.blade.php` | Dropzone file upload (KK, Akta, Ijazah, Foto) dengan indikator status badge |
| 18 | **Siswa Pembayaran** | `resources/views/siswa/pembayaran/index.blade.php` | Rincian invoice, nomor rekening tujuan/QRIS, form upload bukti transfer |
| 19 | **Siswa Jadwal & Kartu Ujian**| `resources/views/siswa/seleksi/kartu.blade.php` | Tampilan kartu peserta ujian berfoto dengan barcode/QR simulasi untuk dicetak |
| 20 | **Siswa Hasil Seleksi** | `resources/views/siswa/hasil/index.blade.php` | Tampilan status kelulusan resmi dengan amplop/modal interaktif |
| 21 | **Siswa Konfirmasi Daftar Ulang**| `resources/views/siswa/daftar-ulang/index.blade.php` | Form pernyataan kesediaan dan pengesahan daftar ulang |

---

## 9. Design System Glassmorphism (Tailwind CSS Tokens)

Konsep visual diadaptasi dari token desain yang diekstrak dari Google Stitch canvas:

### 9.1 Color Palette
- **Canvas Base Background:** `#0B0F19` s.d. `#111827` (Deep Dark Slate)
- **Glass Panel Surface:** `rgba(255, 255, 255, 0.05)` dengan `backdrop-blur-md`
- **Glass Panel Hover/Active:** `rgba(255, 255, 255, 0.08)`
- **Glass Border Accent:** `rgba(255, 255, 255, 0.12)` s.d. `rgba(255, 255, 255, 0.2)`
- **Brand Primary (Aksen Utama):** `#4F46E5` (Indigo Modern) atau `#6366F1`
- **Brand Secondary (Aksen Segar):** `#06B6D4` (Cyan Glow)
- **Status Success (Valid / Lulus):** `#10B981` (Emerald)
- **Status Warning (Menunggu / Review):** `#F59E0B` (Amber)
- **Status Danger (Ditolak / Batal):** `#EF4444` (Rose / Red)
- **Typography:** Google Fonts **Inter** (`sans-serif`) dengan kontras teks putih jernih (`text-slate-100`) dan teks sekunder muted (`text-slate-400`).

### 9.2 Tailwind Glassmorphism Utilities
Dalam file `resources/css/app.css`, dikonfigurasi utility class reusable:
```css
@layer utilities {
  .glass-card {
    background: rgba(255, 255, 255, 0.05);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(255, 255, 255, 0.12);
    box-shadow: 0 8px 32px 0 rgba(0, 0, 0, 0.37);
  }
  .glass-card-hover {
    transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .glass-card-hover:hover {
    background: rgba(255, 255, 255, 0.08);
    border-color: rgba(99, 102, 241, 0.4);
    transform: translateY(-2px);
  }
  .glass-input {
    background: rgba(15, 23, 42, 0.6);
    border: 1px solid rgba(255, 255, 255, 0.15);
    color: #F8FAFC;
  }
  .glass-input:focus {
    border-color: #6366F1;
    box-shadow: 0 0 0 2px rgba(99, 102, 241, 0.25);
  }
}
```

---

## 10. Struktur Folder Arsitektur Laravel

Proyek disusun dengan struktur standar Laravel yang rapi, modular, dan bersih:

```text
c:\xampp\htdocs\PPDB/
│
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Auth/
│   │   │   │   ├── LoginController.php
│   │   │   │   └── RegisterController.php
│   │   │   ├── Admin/
│   │   │   │   ├── DashboardController.php
│   │   │   │   ├── JurusanController.php
│   │   │   │   ├── CalonSiswaController.php
│   │   │   │   ├── VerifikasiBerkasController.php
│   │   │   │   ├── VerifikasiPembayaranController.php
│   │   │   │   ├── SeleksiController.php
│   │   │   │   ├── DaftarUlangController.php
│   │   │   │   └── LaporanController.php
│   │   │   └── Siswa/
│   │   │       ├── DashboardController.php
│   │   │       ├── PendaftaranController.php
│   │   │       ├── BerkasController.php
│   │   │       ├── PembayaranController.php
│   │   │       ├── SeleksiController.php
│   │   │       └── DaftarUlangController.php
│   │   └── Middleware/
│   │       ├── EnsureRoleIsAdmin.php
│   │       └── EnsureRoleIsSiswa.php
│   │
│   └── Models/
│       ├── User.php
│       ├── Jurusan.php
│       ├── Pendaftaran.php
│       ├── Berkas.php
│       ├── Pembayaran.php
│       ├── Seleksi.php
│       └── DaftarUlang.php
│
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2026_01_01_000001_create_jurusan_table.php
│   │   ├── 2026_01_01_000002_create_pendaftaran_table.php
│   │   ├── 2026_01_01_000003_create_berkas_table.php
│   │   ├── 2026_01_01_000004_create_pembayaran_table.php
│   │   ├── 2026_01_01_000005_create_seleksi_table.php
│   │   └── 2026_01_01_000006_create_daftar_ulang_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── UserSeeder.php
│       └── JurusanSeeder.php
│
├── public/
│   ├── build/            (Vite compiled Tailwind assets)
│   ├── storage/          (Symlink ke storage/app/public)
│   └── index.php
│
├── resources/
│   ├── css/
│   │   └── app.css       (Tailwind + Glassmorphism components)
│   ├── js/
│   │   └── app.js        (Chart.js, DOM interaction, modals)
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   ├── admin.blade.php
│       │   └── siswa.blade.php
│       ├── components/
│       │   ├── sidebar-admin.blade.php
│       │   ├── sidebar-siswa.blade.php
│       │   ├── navbar.blade.php
│       │   ├── glass-card.blade.php
│       │   └── badge-status.blade.php
│       ├── auth/
│       ├── admin/
│       ├── siswa/
│       └── landing.blade.php
│
├── routes/
│   └── web.php
│
├── storage/
│   └── app/
│       └── public/
│           ├── berkas/
│           └── bukti_transfer/
│
├── .env.example
├── composer.json
├── package.json
├── tailwind.config.js
└── vite.config.js
```

---

## 11. Milestone Mapping & Alur Kerja

### Milestone 1 — Fondasi Proyek, Basis Data & UI System
- Setup instalasi **Laravel 11** dan integrasi **Tailwind CSS + Vite**.
- Pembuatan migrasi relasional database MySQL (`users`, `jurusan`, `pendaftaran`, `berkas`, `pembayaran`, `seleksi`, `daftar_ulang`).
- Pembuatan Model Eloquent dan relasinya (`hasOne`, `belongsTo`, `hasMany`).
- Database Seeder untuk akun Admin default (`admin@ppdb.test` / `admin123`) dan jurusan keahlian.
- Konfigurasi Design System Glassmorphism (font Inter, palet warna, dan utility class `glass-card`).

### Milestone 2 — Slicing Blade Templates & Responsive Layout
- Ekstraksi kode dan token dari **Google Stitch Project 1** ke komponen Blade yang dapat digunakan kembali (*reusable*).
- Implementasi layout bersama: `layouts/admin.blade.php` dan `layouts/siswa.blade.php`.
- Navigasi sidebar responsif (desktop fixed + mobile drawer slide-in).
- Slicing halaman Landing Page, Halaman Login, dan Halaman Registrasi.
- Responsive QA pada resolusi desktop (1440px), tablet (768px), dan smartphone (390px).

### Milestone 3 — Fitur Backend Lengkap & Interaktivitas
- **Autentikasi & Middleware:** Proteksi route admin dan route siswa secara ketat.
- **Modul Siswa:**
  - Pengisian biodata pendaftaran dan kalkulasi kelengkapan formulir.
  - Upload file berkas fisik ke `storage/app/public/berkas/` dengan validasi tipe dokumen.
  - Simulasi upload bukti transfer pembayaran dan invoice dinamis.
  - Halaman Cetak Kartu Peserta Ujian dan Surat Pengumuman Kelulusan.
  - Form konfirmasi daftar ulang.
- **Modul Admin:**
  - Dashboard statistik analitik dengan Chart.js (Grafik Pendaftaran & Keuangan).
  - CRUD Data Master Jurusan dan Calon Peserta Didik.
  - Antarmuka Verifikasi Berkas (modal preview dokumen dan tombol Validasi / Revisi).
  - Antarmuka Verifikasi Bukti Pembayaran.
  - Pengaturan jadwal ujian, input nilai tes, dan penentuan kelulusan massal (*Yudisium*).
  - Fitur cetak rekapitulasi data pendaftar (Print Preview PDF).

### Milestone 4 — Optimasi Kesiapan Hosting (Deployment Ready)
- Pembuatan symbolic link storage (`php artisan storage:link`).
- Kompilasi aset frontend untuk produksi (`npm run build`).
- Optimasi cache konfigurasi dan route (`php artisan config:cache`, `php artisan route:cache`, `php artisan view:cache`).
- Penyesuaian konfigurasi environment `.env` untuk hosting publik (cPanel / Apache / Nginx / VPS).
- Dokumentasi panduan deploy langkah-demi-langkah ke hosting.

---

## 12. Checklist Eksekusi Milestone

### ✅ Checklist Milestone 1: Fondasi & Basis Data
- [x] Dokumen `PERANCANGAN (1).md` disetujui & final.
- [x] Inisialisasi proyek Laravel di direktori `c:\xampp\htdocs\PPDB`.
- [x] Konfigurasi Tailwind CSS via Vite & Google Fonts Inter.
- [x] Konfigurasi koneksi MySQL di `.env`.
- [x] Seluruh migrasi database MySQL dibuat dan sukses di-migrate.
- [x] Database Seeder untuk Admin default & data jurusan awal.
- [x] Setup `php artisan storage:link` untuk penyimpanan file.

### ✅ Checklist Milestone 2: Slicing UI & Layouting Glassmorphism
- [x] Slicing Landing Page responsif (`landing.blade.php`).
- [x] Slicing Halaman Login multi-role (`auth/login.blade.php`).
- [x] Slicing Halaman Registrasi Siswa (`auth/register.blade.php`).
- [x] Shared layout Admin dengan Sidebar, Header, Profil, & Footer.
- [x] Shared layout Siswa dengan Stepper Timeline Progress & Mobile Nav.
- [x] Komponen Glassmorphism (`glass-card`, `glass-input`, `badge-status`).
- [x] Uji responsivitas di Mobile, Tablet, dan Desktop.

### ✅ Checklist Milestone 3: Fitur Backend, Validasi & Data Real
- [x] Autentikasi session Laravel & Middleware Role (Admin / Siswa).
- [x] Siswa: Pengisian & penyimpanan formulir biodata ke MySQL.
- [x] Siswa: Upload dokumen berkas fisik (PDF/JPG/PNG) & status real-time.
- [x] Siswa: Invoice tagihan & form upload bukti transfer pembayaran.
- [x] Siswa: Kartu Peserta Ujian (Print-friendly).
- [x] Siswa: Pengumuman hasil kelulusan & konfirmasi daftar ulang.
- [x] Admin: Dashboard interaktif dengan widget metrik & Chart.js.
- [x] Admin: CRUD Data Master Jurusan (tambah/edit kuota).
- [x] Admin: Verifikasi berkas (preview dokumen modal & status revisi).
- [x] Admin: Verifikasi pembayaran (preview struk transfer & validasi).
- [x] Admin: Manajemen jadwal tes, input nilai ujian, & penentuan kelulusan.
- [x] Admin: Laporan rekapitulasi PPDB siap cetak.

### ✅ Checklist Milestone 4: Hosting & Finalisasi
- [x] Asset compilation via `npm run build`.
- [x] File `.env.example` terdokumentasi lengkap untuk hosting.
- [x] Database backup / dump file `.sql` disiapkan untuk impor ke phpMyAdmin hosting (`database/ppdb_db.sql`).
- [x] Panduan upload ke web hosting (cPanel / VPS) lengkap di file `DEPLOYMENT.md`.
- [x] Pengujian menyeluruh (*End-to-End User Testing*).
- [x] Aplikasi siap dijalankan di hosting publik cPanel / VPS.
