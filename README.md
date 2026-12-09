# Perpustakaan Digital Kampus

Aplikasi web manajemen perpustakaan kampus berbasis **Laravel 12**: kelola kategori, buku, anggota, dan peminjaman, lengkap dengan dashboard, laporan, dan REST API.

## Fitur

- Autentikasi (login/logout) dan halaman profil dengan ganti password
- CRUD kategori, buku, anggota, dan peminjaman
- Pengembalian buku dengan status berwarna (dipinjam, dikembalikan, terlambat)
- Dashboard dan laporan peminjaman (mengambil data dari API internal)
- REST API untuk `books`, `members`, `loans`, dan `stats`

## Kebutuhan sistem

- PHP 8.2 atau lebih baru
- Composer
- MySQL (misalnya lewat XAMPP)
- Postman (opsional, untuk menguji API)

## Instalasi

### 1. Clone repository
```bash
git clone https://github.com/<username>/app-perpustakaan.git
cd app-perpustakaan
```

### 2. Install dependency
```bash
composer install
```

### 3. Siapkan file `.env`
```bash
copy .env.example .env      # Windows (PowerShell/CMD)
# cp .env.example .env      # macOS/Linux
php artisan key:generate
```

Buka `.env`, lalu sesuaikan koneksi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_perpustakaan
DB_USERNAME=root
DB_PASSWORD=
```

Pastikan variabel API internal ada (port harus **berbeda** dari server utama):
```env
INTERNAL_API_URL=http://127.0.0.1:8011
```
Variabel ini dibaca lewat `config('services.internal_api.base_url')` di `config/services.php`.

### 4. Buat database
Nyalakan MySQL, lalu buat database kosong bernama `db_perpustakaan` (lewat phpMyAdmin di `http://localhost/phpmyadmin`, atau):
```bash
mysql -u root -e "CREATE DATABASE db_perpustakaan"
```

### 5. Migrate dan seed database
```bash
php artisan migrate --seed
```
Untuk mengulang dari awal (menghapus semua data):
```bash
php artisan migrate:fresh --seed
```

## Menjalankan aplikasi

Aplikasi membutuhkan **dua server** yang berjalan bersamaan, di dua terminal terpisah. Server kedua dipakai untuk panggilan API internal oleh Dashboard dan Laporan. Tanpa server ini, kedua halaman itu tidak berfungsi.

**Terminal 1: server utama**
```bash
php artisan serve --port=8000
```

**Terminal 2: server API internal**
```bash
php artisan serve --port=8011
```

Buka aplikasi di `http://127.0.0.1:8000`.

## Akun demo

| Email | Role | Password |
|-------|------|----------|
| `admin@pens.ac.id` | admin | `ISI_PASSWORD_DARI_SEEDER` |

## Endpoint API

Semua endpoint diawali `/api` dan perlu header `Accept: application/json`. Daftar lengkap bisa dilihat dengan:
```bash
php artisan route:list --path=api
```

## Pengujian

```bash
php artisan test
```

## Troubleshooting

| Masalah | Solusi |
|---------|--------|
| MySQL XAMPP berhenti sendiri | Cek port 3306 dipakai program lain, atau data rusak; lihat log MySQL di XAMPP |
| Dashboard/Laporan error | Pastikan server port 8011 berjalan dan `INTERNAL_API_URL` benar |
| Perubahan `.env` tidak terbaca | `php artisan config:clear` |
| Halaman 403 | Login sebagai user berole admin |

## Dokumentasi lain

- [`DEMO.md`](DEMO.md): skenario demo untuk UAS