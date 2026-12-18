# TugasKu - Sistem To-Do List

Proyek **TugasKu** dikembangkan sebagai bagian dari mata kuliah Pemrograman Web (**Capstone Project 1 & Capstone Project 2 – Pertemuan 8**) oleh **Marchel Yohannes Sihombing (NRP 251111014)**.

## Deskripsi Aplikasi

**TugasKu** adalah aplikasi manajemen daftar tugas (*To-Do List*) berbasis web yang dibangun menggunakan Laravel 12 dan MySQL/MariaDB. Aplikasi ini dirancang dengan antarmuka berbahasa Indonesia yang bersih, responsif, dan menggunakan CSS murni (`public/css/app.css`) tanpa ketergantungan CDN maupun framework CSS eksternal.

## Tujuan Pembuatan Aplikasi

1. Menyediakan sistem pencatatan dan pengelolaan tugas harian maupun tugas perkuliahan secara terstruktur dalam satu tempat.
2. Membantu pengguna menentukan skala prioritas pekerjaan (`rendah`, `sedang`, `tinggi`), memantau tenggat waktu, serta menandai progres penyelesaian tugas.
3. Menerapkan konsep autentikasi pengguna, otorisasi berbasis peran (*role-based access control*) untuk **Admin** dan **User**, validasi input server-side, serta proteksi CSRF menggunakan framework Laravel 12.

## Fitur Utama

- **Autentikasi Pengguna**:
  - Registrasi akun baru (`role` otomatis diisi `user` secara eksplisit oleh server).
  - Login menggunakan email dan password dengan opsi *Ingat saya* (*remember me*) serta fitur tampil/sembunyi password.
  - Logout aman dengan invalidasi sesi dan regenerasi token CSRF (`SESSION_DRIVER=database`).
- **Manajemen Tugas (CRUD & Status)**:
  - Menambah, melihat, mengubah, dan menghapus tugas dengan pesan validasi kustom berbahasa Indonesia.
  - Pengaturan tingkat prioritas (`rendah`, `sedang`, `tinggi`) dan tenggat waktu (otomatis ditandai merah apabila melewati hari ini dan belum selesai).
  - Perubahan status penyelesaian tugas (`Selesai` / `Belum`) melalui tombol aksi `PATCH`.
  - Kartu ringkasan jumlah **Total Tugas**, **Belum Selesai**, dan **Selesai**.
  - Filter tugas berdasarkan status (`Semua`, `Belum Selesai`, `Selesai`) serta pagination 8 data per halaman.
- **Manajemen Pengguna (Khusus Admin)**:
  - Melihat daftar seluruh pengguna beserta role, jumlah tugas, dan tanggal pendaftaran.
  - Menghapus akun pengguna lain (Admin tidak dapat menghapus akunnya sendiri).
- **Pembatasan Hak Akses (`CheckRole` Middleware & Kepemilikan Data)**:
  - Pembatasan rute berdasarkan role (`admin` dan `user`) serta validasi kepemilikan tugas agar pengguna biasa tidak dapat mengakses atau mengubah tugas milik orang lain (`403 Forbidden`).

## Tabel Hak Akses (Admin vs User)

| Fitur / Akses | Admin (`admin`) | User (`user`) |
| --- | --- | --- |
| Login, Register, Logout | Ya | Ya |
| Melihat daftar tugas | Semua tugas seluruh pengguna + kolom Pemilik | Hanya tugas miliknya sendiri |
| Tambah tugas (`/tugas/create`) | Ya | Ya |
| Edit, Hapus, Toggle Selesai tugas | Semua tugas | Hanya tugas miliknya (`403` jika milik orang lain) |
| Filter & Pagination tugas | Ya | Ya |
| Kelola Pengguna (`/admin/pengguna`) | Ya (lihat & hapus pengguna lain) | Ditolak (`403 Forbidden`) |

## Teknologi yang Digunakan

- **Backend**: PHP 8.2+, Laravel 12
- **Database**: MySQL / MariaDB
- **Frontend**: Laravel Blade Templates, Vanilla CSS ([public/css/app.css](public/css/app.css)), Vanilla JavaScript ringan (toggle visibilitas password)
- **Keamanan & Sesi**: Laravel Auth (`SESSION_DRIVER=database`), proteksi CSRF (`@csrf`), hashing password (`Hash::make`), dan Middleware `CheckRole`

## Persyaratan Sistem

Pastikan perangkat lokal telah memenuhi prasyarat berikut sebelum menjalankan aplikasi:

- **PHP** versi **8.2 atau lebih baru** dengan ekstensi aktif: `pdo_mysql`, `mysqli`, `mbstring`, `openssl`, `tokenizer`, `xml`, `ctype`, `json`, `fileinfo`
- **Composer** (disarankan versi 2.x)
- **MySQL** atau **MariaDB** (misalnya melalui XAMPP)
- **Git** (untuk kloning repository)
- Web browser modern (Chrome, Edge, Firefox, atau Safari)

## Langkah Instalasi

1. **Clone repository** ke komputer lokal dan masuk ke folder proyek:
   ```bash
   git clone <url-repository-github>
   cd TodoListApp
   ```
2. **Instal dependensi PHP** menggunakan Composer:
   ```bash
   composer install
   ```
3. **Salin file `.env.example` menjadi `.env`**:
   - Windows (Command Prompt / PowerShell):
     ```powershell
     copy .env.example .env
     ```
   - Linux / macOS / Git Bash:
     ```bash
     cp .env.example .env
     ```
4. **Generate application key** Laravel:
   ```bash
   php artisan key:generate
   ```

## Konfigurasi Database

1. Jalankan layanan **MySQL/MariaDB** (misalnya melalui XAMPP Control Panel).
2. Buat database baru bernama `todolist_capstone` di MySQL/MariaDB (melalui phpMyAdmin atau CLI MySQL).
3. Sesuaikan pengaturan koneksi pada file `.env` (tanpa mencantumkan kredensial sensitif di repository):
   ```env
   APP_NAME="TugasKu"
   APP_LOCALE=en

   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=todolist_capstone
   DB_USERNAME=root
   DB_PASSWORD=

   SESSION_DRIVER=database
   ```
   *(Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan konfigurasi MySQL lokal masing-masing.)*

## Perintah Migration dan Seeder

Jalankan perintah berikut untuk membuat seluruh tabel (`users`, `password_reset_tokens`, `sessions`, `cache`, `jobs`, `tasks`) dan mengisi data awal (2 akun uji serta 11 contoh tugas):

```bash
php artisan migrate --seed
```

*(Jika migrasi sudah dijalankan sebelumnya dan hanya ingin mengisi ulang data awal yang bersifat idempoten tanpa menghapus data, jalankan `php artisan db:seed`.)*

## Perintah Menjalankan Aplikasi

1. Jalankan server pengembangan Laravel pada port `8001`:
   ```bash
   php artisan serve --port=8001
   ```
   *(Catatan untuk pengguna XAMPP di Windows apabila terdapat lebih dari satu instalasi PHP: gunakan binary PHP yang sudah mengaktifkan ekstensi `pdo_mysql`, misalnya `D:\xampp_baru\php\php.exe artisan serve --port=8001`.)*
2. Buka browser dan akses alamat berikut:
   ```text
   http://127.0.0.1:8001
   ```

## Akun Demo (Hasil Seeder)

Setelah menjalankan `php artisan migrate --seed` (atau `php artisan db:seed`), akun berikut dapat langsung digunakan untuk pengujian:

| Role | Nama | Email | Password |
| --- | --- | --- | --- |
| Admin | Administrator | `admin@mail.com` | `password123` |
| User | Marchel Yohannes | `user@mail.com` | `password123` |

## Struktur Singkat Proyek

```text
TodoListApp/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── AuthController.php
│   │   │   ├── PenggunaController.php
│   │   │   └── TaskController.php
│   │   └── Middleware/
│   │       └── CheckRole.php
│   ├── Models/
│   │   ├── Task.php
│   │   └── User.php
│   └── Providers/
│       └── AppServiceProvider.php
├── bootstrap/
│   └── app.php
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 0001_01_01_000001_create_cache_table.php
│   │   ├── 0001_01_01_000002_create_jobs_table.php
│   │   └── 2026_12_07_102622_create_tasks_table.php
│   └── seeders/
│       ├── DatabaseSeeder.php
│       ├── TaskSeeder.php
│       └── UserSeeder.php
├── public/
│   └── css/
│       └── app.css
├── resources/
│   └── views/
│       ├── admin/
│       │   └── pengguna/
│       │       └── index.blade.php
│       ├── auth/
│       │   ├── login.blade.php
│       │   └── register.blade.php
│       ├── layouts/
│       │   ├── app.blade.php
│       │   └── guest.blade.php
│       └── tugas/
│           ├── _form.blade.php
│           ├── create.blade.php
│           ├── edit.blade.php
│           └── index.blade.php
├── routes/
│   └── web.php
├── .env.example
├── .gitignore
├── composer.json
└── README.md
```
