# Sistem Manajemen Karyawan

Aplikasi web fullstack untuk manajemen data karyawan yang dibangun menggunakan Laravel sebagai backend dan frontend framework. Aplikasi ini menyediakan fitur CRUD karyawan melalui RESTful API yang dilindungi oleh JWT Authentication, dilengkapi dengan trigger database untuk audit log, serta fitur export laporan ke format PDF.

## Teknologi yang Digunakan

| Teknologi | Versi / Keterangan |
|---|---|
| PHP | >= 8.3 |
| Laravel | 13.x |
| MySQL / MariaDB | 5.7+ / 10.3+ |
| Bootstrap | 5.3 |
| JavaScript | Vanilla JS (Fetch API) |
| JWT Authentication | php-open-source-saver/jwt-auth 2.x |
| PDF Export | barryvdh/laravel-dompdf 3.x |

## Fitur Utama

- Autentikasi JWT dengan token expired 1 menit
- RESTful API CRUD karyawan
- Trigger database untuk audit log otomatis (INSERT, UPDATE, DELETE)
- Antarmuka web responsif menggunakan Bootstrap 5
- Frontend mengonsumsi RESTful API
- Export laporan karyawan ke PDF
- Validasi input data karyawan

## Cara Instalasi

### 1. Clone Repository

```bash
git clone <repository-url>
cd dandisetiawan_pk
```

### 2. Install Dependencies

```bash
composer install
```

### 3. Konfigurasi Environment

```bash
cp .env.example .env
php artisan key:generate
php artisan jwt:secret
```

### 4. Setup Database

Buat database MySQL/MariaDB:

```sql
CREATE DATABASE HR;
```

Konfigurasi koneksi database di file `.env`:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=HR
DB_USERNAME=root
DB_PASSWORD=root
```

Sesuaikan `DB_USERNAME` dan `DB_PASSWORD` dengan konfigurasi MySQL Anda.

Pastikan `JWT_TTL` diatur ke `1` (1 menit):

```
JWT_TTL=1
```

### 5. Jalankan Migration dan Seeder

```bash
php artisan migrate
php artisan db:seed
```

Migration akan membuat tabel `users`, `karyawan`, `tlog`, dan trigger database secara otomatis.

Seeder akan membuat akun login administrator.

### 6. Cara Menjalankan Project

```bash
php artisan serve
```

Akses aplikasi di browser: `http://localhost:8000`

## Akun Login

| Field | Nilai |
|---|---|
| Email | admin@gmail.com |
| Password | pass123 |

Token JWT akan kedaluwarsa dalam **1 menit**. Setelah token expired, pengguna akan diarahkan kembali ke halaman login.

## Daftar Endpoint API

### Autentikasi

| Method | Endpoint | Keterangan |
|---|---|---|
| POST | `/api/login` | Login dan mendapatkan token JWT |
| POST | `/api/logout` | Logout dan invalidasi token |
| GET | `/api/me` | Mendapatkan data user yang sedang login |
| POST | `/api/refresh` | Memperbarui token JWT |

### Karyawan (Dilindungi JWT)

| Method | Endpoint | Keterangan |
|---|---|---|
| GET | `/api/karyawan` | Mendapatkan seluruh data karyawan |
| GET | `/api/karyawan/{id}` | Mendapatkan data karyawan berdasarkan ID |
| POST | `/api/karyawan` | Menambahkan data karyawan baru |
| PUT | `/api/karyawan/{id}` | Memperbarui data karyawan |
| DELETE | `/api/karyawan/{id}` | Menghapus data karyawan |

### Format Request Body (POST/PUT)

```json
{
    "Nama": "string (wajib)",
    "Tgl_Lahir": "date YYYY-MM-DD (wajib)",
    "Gaji": "numeric (wajib)"
}
```

### Format Response

```json
{
    "status": true,
    "message": "Pesan informasi",
    "data": {}
}
```

### Header Authorization

Semua endpoint karyawan memerlukan header:

```
Authorization: Bearer <access_token>
```

## Cara Export PDF

1. Login ke aplikasi
2. Klik menu **Laporan** di sidebar
3. Klik tombol **Cetak PDF**
4. File PDF akan otomatis terunduh

Atau akses langsung: `http://localhost:8000/laporan/pdf`

## Struktur Database

### Tabel KARYAWAN

| Kolom | Tipe | Keterangan |
|---|---|---|
| Id | BIGINT | Primary Key, Auto Increment |
| Nama | VARCHAR(255) | Nama karyawan |
| Tgl_Lahir | DATE | Tanggal lahir |
| Gaji | DECIMAL(15,2) | Gaji karyawan |

### Tabel TLOG

| Kolom | Tipe | Keterangan |
|---|---|---|
| Id | BIGINT | Primary Key, Auto Increment |
| Tanggal | DATE | Tanggal transaksi |
| Jam | TIME | Jam transaksi |
| Keterangan | TEXT | Deskripsi transaksi |

### Trigger Database

- `trg_karyawan_insert` - Mencatat log saat data karyawan ditambahkan
- `trg_karyawan_update` - Mencatat log saat data karyawan diubah
- `trg_karyawan_delete` - Mencatat log saat data karyawan dihapus

## Struktur Project

```
dandisetiawan_pk/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── Api/
│   │   │   │   ├── AuthController.php
│   │   │   │   └── KaryawanController.php
│   │   │   ├── LaporanController.php
│   │   │   └── WebController.php
│   │   ├── Middleware/
│   │   │   └── JwtMiddleware.php
│   │   └── Requests/
│   │       └── KaryawanRequest.php
│   └── Models/
│       ├── Karyawan.php
│       ├── Tlog.php
│       └── User.php
├── database/
│   ├── migrations/
│   │   ├── 2025_01_01_000003_create_karyawan_table.php
│   │   ├── 2025_01_01_000004_create_tlog_table.php
│   │   └── 2025_01_01_000005_create_karyawan_triggers.php
│   ├── seeders/
│   │   ├── DatabaseSeeder.php
│   │   └── UserSeeder.php
│   └── triggers.sql
├── resources/
│   └── views/
│       ├── auth/
│       │   └── login.blade.php
│       ├── karyawan/
│       │   ├── create.blade.php
│       │   ├── edit.blade.php
│       │   └── index.blade.php
│       ├── laporan/
│       │   ├── index.blade.php
│       │   └── pdf.blade.php
│       ├── layouts/
│       │   └── app.blade.php
│       └── dashboard.blade.php
├── routes/
│   ├── api.php
│   └── web.php
├── config/
│   ├── auth.php
│   └── jwt.php
└── README.md
```
