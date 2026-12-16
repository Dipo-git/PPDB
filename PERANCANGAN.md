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

## 8. Pemetaan Desain Figma (PPDB Pemrograman2) ke Blade Views

Desain antarmuka merujuk pada file Figma **PPDB Pemrograman2** (`1HD4L4hkw6mX6X33QuoDz0`) yang memuat **29 Screens Utama**. Seluruh frame tersebut dipetakan secara modular ke dalam arsitektur **Blade Views** dan komponen Tailwind berikut:

### 8.1 Modul Publik & Autentikasi
| No | Frame Figma | ID Frame | Blade View Path | Fitur Utama |
|---|---|---|---|---|
| 1 | **Login Calon Siswa** | `104:9206` | `resources/views/auth/login.blade.php` | Form login akun siswa (NISN/Email & Password), link register, visual card |
| 2 | **Registrasi Calon Siswa** | `104:9110` | `resources/views/auth/register.blade.php` | Form daftar akun baru calon siswa, validasi konfirmasi password |
| 3 | **Login Admin** | `104:5574` | `resources/views/auth/login-admin.blade.php` | Portal khusus login panitia administrasi PPDB |

### 8.2 Modul Portal Siswa (Calon Siswa)
| No | Frame Figma | ID Frame | Blade View Path | Fitur Utama |
|---|---|---|---|---|
| 4 | **Dashboard Calon Siswa** | `104:9729` | `resources/views/siswa/dashboard.blade.php` | Sapaan siswa, status pendaftaran card, stepper alur 6 tahap, widget jadwal ujian terdekat |
| 5 | **Data Diri Calon Siswa** | `104:6642` | `resources/views/siswa/pendaftaran/data-diri.blade.php` | Input biodata lengkap, NIK, NISN, data orang tua/wali, kontak darurat |
| 6 | **Pilihan Jurusan** | `104:6922` | `resources/views/siswa/pendaftaran/jurusan.blade.php` | Pemilihan program keahlian (jurusan) & jalur pendaftaran |
| 7 | **Ringkasan Pendaftaran Calon Siswa** | `104:7196` | `resources/views/siswa/pendaftaran/ringkasan.blade.php` | Review lengkap seluruh isian formulir sebelum submit final |
| 8 | **Berkas Calon Siswa** | `104:7470` | `resources/views/siswa/berkas/index.blade.php` | Daftar berkas wajib (KK, Akta, Ijazah, Rapor, Foto) & status verifikasi |
| 9 | **Detail Berkas Calon Siswa** | `104:8640` | `resources/views/siswa/berkas/show.blade.php` | Pratinjau dokumen terunggah, riwayat catatan perbaikan dari admin |
| 10 | **Pembayaran Calon Siswa** | `104:8380` | `resources/views/siswa/pembayaran/index.blade.php` | Rincian tagihan biaya pendaftaran, nomor rekening & instruksi transfer |
| 11 | **Konfirmasi Pembayaran Calon Siswa**| `104:8149` | `resources/views/siswa/pembayaran/konfirmasi.blade.php` | Form upload struk bukti transfer dan input data pengirim |
| 12 | **Status Pembayaran Calon Siswa** | `104:7957` | `resources/views/siswa/pembayaran/status.blade.php` | Indikator status verifikasi pembayaran (Menunggu Verifikasi / Lunas) |
| 13 | **Jadwal Seleksi Calon Siswa** | `104:7757` | `resources/views/siswa/seleksi/jadwal.blade.php` | Informasi sesi waktu ujian, nomor ruangan, dan panduan tata tertib |
| 14 | **Detail Seleksi Calon Siswa** | `104:6367` | `resources/views/siswa/seleksi/kartu.blade.php` | Kartu Tanda Peserta Ujian Seleksi resmi siap cetak (Print-friendly) |
| 15 | **Hasil Seleksi Calon Siswa** | `104:6152` | `resources/views/siswa/hasil/index.blade.php` | Pengumuman keputusan kelulusan resmi panitia (Lulus / Tidak Lulus) |
| 16 | **Daftar Ulang Calon Siswa** | `104:5849` | `resources/views/siswa/daftar-ulang/index.blade.php` | Konfirmasi registrasi ulang bagi calon siswa yang dinyatakan diterima |
| 17 | **Profil Calon Siswa** | `104:5645` | `resources/views/siswa/profil/index.blade.php` | Manajemen akun, ganti kata sandi, dan data akun siswa |

### 8.3 Modul Portal Admin (Panitia PPDB)
| No | Frame Figma | ID Frame | Blade View Path | Fitur Utama |
|---|---|---|---|---|
| 18 | **Dashboard Administrator** | `104:9278` | `resources/views/admin/dashboard.blade.php` | Kartu statistik pendaftar, grafik pendaftaran, monitoring kuota, quick actions |
| 19 | **Calon Peserta - Portal Admin** | `104:5196` | `resources/views/admin/siswa/index.blade.php` | Tabel master seluruh peserta, filter jurusan, search bar, status pendaftaran |
| 20 | **Detail Peserta - Portal Admin** | `104:4822` | `resources/views/admin/siswa/show.blade.php` | Profil lengkap peserta, riwayat berkas, log transaksi, catatan panitia |
| 21 | **Pendaftaran - Portal Admin** | `104:4448` | `resources/views/admin/pendaftaran/index.blade.php` | Antarmuka monitoring pendaftaran masuk dan review kelengkapan data |
| 22 | **Detail Pendaftaran - Portal Admin** | `104:531` | `resources/views/admin/pendaftaran/show.blade.php` | Pemeriksaan detail isian formulir biodata dan data wali pendaftar |
| 23 | **Berkas - Portal Admin** | `104:3828` | `resources/views/admin/verifikasi/index.blade.php` | Meja verifikasi dokumen fisik, modal preview, validasi / perbaikan berkas |
| 24 | **Pembayaran - Portal Admin** | `104:2833` | `resources/views/admin/pembayaran/index.blade.php` | Validasi mutasi struk bukti transfer pendaftaran & konfirmasi lunas |
| 25 | **Seleksi - Portal Admin** | `104:3350` | `resources/views/admin/seleksi/jadwal.blade.php` | Manajemen jadwal tes seleksi, alokasi ruang ujian dan sesi peserta |
| 26 | **Input Nilai - Portal Admin** | `104:2371` | `resources/views/admin/seleksi/nilai.blade.php` | Input nilai tes akademik, nilai wawancara, kalkulasi total otomatis |
| 27 | **Hasil Seleksi - Portal Admin** | `104:1338` | `resources/views/admin/seleksi/hasil.blade.php` | Yudisium rapat kelulusan, penentuan kuota & publikasi hasil seleksi |
| 28 | **Daftar Ulang - Portal Admin** | `104:1869` | `resources/views/admin/daftar-ulang/index.blade.php` | Monitoring konfirmasi daftar ulang dan verifikasi dokumen pelengkap |
| 29 | **Laporan - Portal Admin** | `104:893` | `resources/views/admin/laporan/index.blade.php` | Rekapitulasi pendaftaran per jurusan, statistik gender, export & print PDF |

---

## 9. Design System Glassmorphism (Sesuai Token Desain Figma)

Konsep visual diadaptasi secara akurat dari token desain frame Figma:

### 9.1 Color Palette & Typography
- **Typography:** **Plus Jakarta Sans** (`sans-serif`) via Google Fonts untuk keterbacaan modern dan elegan.
- **Canvas Base Background:** `#FAF8FF` s.d. `#F8FAFC` (Clean Light Slate) dengan aksen atmosferik lembut (`rgba(99, 102, 241, 0.08)` dan `rgba(168, 85, 247, 0.05)`).
- **Glass Panel Surface:** `rgba(255, 255, 255, 0.85)` dengan `backdrop-blur-xl`.
- **Glass Border Accent:** `rgba(226, 232, 240, 0.8)` s.d. `rgba(99, 102, 241, 0.15)`.
- **Brand Primary (Aksen Utama):** `#4F46E5` (Indigo Modern) & `#6366F1`.
- **Brand Secondary:** `#8B5CF6` (Violet Glow) & `#06B6D4` (Cyan).
- **Status Success (Valid / Lulus):** `#10B981` (Emerald), background `#ECFDF5`.
- **Status Warning (Menunggu / Review):** `#F59E0B` (Amber), background `#FFFBEB`.
- **Status Danger (Ditolak / Perbaikan):** `#EF4444` (Rose / Red), background `#FEF2F2`.
- **Text Primary:** `#0F172A` (Slate 900) dan `#1E1B4B` (Indigo Slate).
- **Text Muted / Subtitle:** `#64748B` (Slate 500) dan `#94A3B8` (Slate 400).

### 9.2 Tailwind Glassmorphism Utilities
Dalam file `resources/css/app.css`:
```css
@layer utilities {
  .glass-card {
    background: rgba(255, 255, 255, 0.85);
    backdrop-filter: blur(16px);
    -webkit-backdrop-filter: blur(16px);
    border: 1px solid rgba(226, 232, 240, 0.8);
    box-shadow: 0 4px 20px -2px rgba(79, 70, 229, 0.05);
  }
  .glass-card-hover {
    transition: all 0.25s cubic-bezier(0.4, 0, 0.2, 1);
  }
  .glass-card-hover:hover {
    background: rgba(255, 255, 255, 0.95);
    border-color: rgba(99, 102, 241, 0.3);
    box-shadow: 0 10px 25px -3px rgba(79, 70, 229, 0.1);
    transform: translateY(-2px);
  }
  .glass-input {
    background: rgba(255, 255, 255, 0.9);
    border: 1px solid rgba(203, 213, 225, 0.8);
    color: #0F172A;
  }
  .glass-input:focus {
    background: #FFFFFF;
    border-color: #4F46E5;
    box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    outline: none;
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
│   │   │   ├── Admin/
│   │   │   └── Siswa/
│   │   └── Middleware/
│   └── Models/
│
├── database/
│   ├── migrations/
│   └── seeders/
│
├── resources/
│   ├── css/app.css
│   ├── js/app.js
│   └── views/
│       ├── layouts/
│       │   ├── app.blade.php
│       │   ├── admin.blade.php
│       │   └── siswa.blade.php
│       ├── components/
│       ├── auth/
│       ├── admin/
│       └── siswa/
│
└── routes/web.php
```

---

## 11. Roadmap Eksekusi Bertahap (6 Fase)

Sesuai kesepakatan, implementasi dijalankan secara bertahap dan teruji:

### 🧩 Tahap 1: Design System & Shared Layouts (Figma-Aligned)
- Sinkronisasi token warna, typography **Plus Jakarta Sans**, dan utilities Glassmorphism Light di `app.css`.
- Update `layouts/app.blade.php`, `layouts/siswa.blade.php`, dan `layouts/admin.blade.php`.
- Sinkronisasi struktur Sidebar & Topbar persis frame Figma (`104:9729` & `104:9278`).

### 🔐 Tahap 2: Autentikasi (Sesuai Frame Figma)
- Form Login Calon Siswa *(Frame `104:9206`)*.
- Form Registrasi Calon Siswa *(Frame `104:9110`)*.
- Form Login Admin *(Frame `104:5574`)*.

### 🎓 Tahap 3: Portal Siswa — Pendaftaran & Berkas
- Dashboard Calon Siswa *(Frame `104:9729`)* dengan stepper 6 tahapan & widget seleksi.
- Form Data Diri Siswa *(Frame `104:6642`)*.
- Form Pilihan Jurusan *(Frame `104:6922`)*.
- Form Ringkasan Pendaftaran *(Frame `104:7196`)*.
- Upload Berkas & Detail Berkas *(Frame `104:7470` & `104:8640`)*.

### 💳 Tahap 4: Portal Siswa — Pembayaran, Seleksi & Pengumuman
- Rincian Tagihan & Rekening Pembayaran *(Frame `104:8380`)*.
- Form Konfirmasi Bukti Transfer & Status *(Frame `104:8149` & `104:7957`)*.
- Informasi Jadwal & Cetak Kartu Seleksi *(Frame `104:7757` & `104:6367`)*.
- Pengumuman Kelulusan & Konfirmasi Daftar Ulang *(Frame `104:6152` & `104:5849`)*.
- Profil Calon Siswa *(Frame `104:5645`)*.

### 🛠️ Tahap 5: Portal Admin — Monitoring & Verifikasi
- Dashboard Administrator *(Frame `104:9278`)* metrik & Chart.js.
- Calon Peserta & Detail Peserta *(Frame `104:5196` & `104:4822`)*.
- Verifikasi Pendaftaran & Verifikasi Berkas *(Frame `104:4448`, `104:531`, `104:3828`)*.
- Verifikasi Pembayaran *(Frame `104:2833`)*.
- Penjadwalan Seleksi & Input Nilai *(Frame `104:3350` & `104:2371`)*.
- Yudisium Hasil Seleksi & Daftar Ulang *(Frame `104:1338` & `104:1869`)*.
- Cetak Laporan Rekapitulasi *(Frame `104:893`)*.

### 🚀 Tahap 6: Pengujian Alur End-to-End & Polish
- Pengujian siklus pendaftaran lengkap siswa baru sampai kelulusan admin.
- Kompilasi aset `npm run build` dan storage link siap hosting.

---

## 12. Checklist Eksekusi Bertahap

### [x] Tahap 1: Design System & Shared Layouts
- [x] Konfigurasi font Plus Jakarta Sans dan token Glassmorphism di `app.css`.
- [x] Shared layout `layouts/app.blade.php` dengan atmosferik glow background.
- [x] Shared layout `layouts/siswa.blade.php` (Sidebar 9 item menu & Topbar).
- [x] Shared layout `layouts/admin.blade.php` (Sidebar 10 item menu & Topbar).
- [x] Komponen status badge `x-badge-status` sesuai palet status Figma.

### [x] Tahap 2: Autentikasi
- [x] Login Siswa (`auth/login.blade.php`).
- [x] Registrasi Siswa (`auth/register.blade.php`).
- [x] Login Admin (`auth/login-admin.blade.php`).

### [x] Tahap 3: Portal Siswa (Pendaftaran & Berkas)
- [x] Dashboard Siswa (`siswa/dashboard.blade.php`).
- [x] Data Diri & Pilihan Jurusan (`siswa/pendaftaran/form.blade.php`).
- [x] Upload Berkas & Detail Berkas (`siswa/berkas/index.blade.php`).

### [x] Tahap 4: Portal Siswa (Pembayaran, Seleksi, Daftar Ulang)
- [x] Tagihan & Bukti Pembayaran (`siswa/pembayaran/index.blade.php`).
- [x] Jadwal & Kartu Seleksi Ujian Cetak (`siswa/seleksi/kartu.blade.php`).
- [x] Pengumuman Hasil Kelulusan (`siswa/hasil/index.blade.php`).
- [x] Konfirmasi Daftar Ulang (`siswa/daftar-ulang/index.blade.php`).

### [x] Tahap 5: Portal Admin
- [x] Dashboard Admin (`admin/dashboard.blade.php`).
- [x] Calon Peserta & Detail (`admin/siswa/index.blade.php`, `show.blade.php`).
- [x] Data Master Jurusan (`admin/jurusan/index.blade.php`).
- [x] Verifikasi Berkas Dokumen (`admin/verifikasi/index.blade.php`).
- [x] Verifikasi Pembayaran Transaksi (`admin/pembayaran/index.blade.php`).
- [x] Jadwal Seleksi & Input Nilai (`admin/seleksi/jadwal.blade.php`, `nilai.blade.php`).
- [x] Hasil Seleksi & Validasi Daftar Ulang (`admin/seleksi/hasil.blade.php`, `admin/daftar-ulang/index.blade.php`).
- [x] Laporan & Cetak Rekapitulasi Data (`admin/laporan/index.blade.php`).

### [x] Tahap 6: Pengujian Alur End-to-End & Polish
- [x] Landing Page terintegrasi Light Glassmorphism (`landing.blade.php`).
- [x] End-to-end user flow & routes registration check (45 routes verified).
- [x] Build assets production (`npx.cmd vite build` / `npm run build` sukses).


