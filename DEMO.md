# Skenario Demo - Perpustakaan Digital Kampus

Dokumen ini berisi urutan langkah demo aplikasi untuk UAS.

## Persiapan sebelum demo

1. MySQL (XAMPP) sudah menyala.
2. Database sudah dimigrasi dan di-seed: `php artisan migrate:fresh --seed`
3. Dua server berjalan di dua terminal terpisah:
   - Terminal 1: `php artisan serve --port=8000`
   - Terminal 2: `php artisan serve --port=8011`
4. Postman terbuka dengan koleksi request API (header `Accept: application/json`).
5. Browser dibuka di `http://127.0.0.1:8000/login`.

Akun demo: `admin@pens.ac.id` / password: `ISI_PASSWORD_AKUN_ADMIN`

---

## Urutan demo

### 1. Login
- Buka `/login`, masukkan email dan password admin.
- Tunjukkan bahwa setelah login diarahkan ke daftar buku, dan navbar menampilkan nama serta role user.
- (Opsional) Tunjukkan login gagal dengan password salah: muncul pesan "Email atau password salah."

### 2. Tampilkan dashboard
- Buka menu Dashboard.
- Jelaskan ringkasan yang tampil (jumlah buku, anggota, peminjaman aktif, dan sebagainya).
- Catatan: dashboard mengambil data dari API internal di port 8011, jadi server kedua harus menyala.

### 3. Tambah kategori
- Buka menu Kategori, klik tambah.
- Isi nama kategori (contoh: `Teknologi Informasi`) dan deskripsi, lalu simpan.
- Tunjukkan pesan sukses dan kategori baru di daftar.
- (Opsional) Kirim form kosong untuk menunjukkan validasi.

### 4. Tambah buku
- Buka menu Buku, klik tambah.
- Isi judul, penulis, penerbit, tahun terbit, ISBN, stok, dan pilih kategori yang baru dibuat.
- Simpan, lalu tunjukkan buku muncul di daftar dengan kategori yang benar.

### 5. Tambah anggota
- Buka menu Anggota, klik tambah.
- Isi nama, NIM, email, nomor telepon, alamat, dan status `aktif`.
- Simpan, lalu tunjukkan anggota di daftar.
- (Opsional) Daftarkan NIM yang sama untuk menunjukkan pesan "NIM sudah terdaftar."

### 6. Buat peminjaman
- Buka menu Peminjaman, klik tambah.
- Pilih anggota, isi tanggal pinjam dan tanggal kembali, pilih satu atau lebih buku.
- Simpan, lalu tunjukkan transaksi baru dengan status `dipinjam` (badge kuning).

### 7. Lihat daftar peminjaman aktif
- Di daftar peminjaman, tunjukkan transaksi berstatus `dipinjam`.
- Buka halaman detail (show) untuk memperlihatkan buku yang dipinjam.

### 8. Proses pengembalian
- Klik tombol **Kembalikan** pada transaksi yang aktif.
- Tunjukkan pesan sukses, status berubah menjadi `dikembalikan` (badge hijau), tombol Kembalikan hilang, dan tanggal dikembalikan terisi hari ini.

### 9. Tampilkan laporan
- Buka menu Laporan.
- Jelaskan isi laporan dan tunjukkan bahwa transaksi yang baru dikembalikan ikut tercermin.
- Catatan: laporan juga memakai API internal (port 8011).

### 10. Demo API di Postman
Tunjukkan beberapa endpoint, masing-masing dengan skenario sukses dan gagal:

| Skenario | Request | Hasil yang diharapkan |
|----------|---------|-----------------------|
| Daftar buku | `GET /api/books` | `200` + JSON daftar buku |
| Detail tidak ada | `GET /api/books/9999` | `404` |
| Tambah buku valid | `POST /api/books` | `201` |
| Tambah buku tidak valid | `POST /api/books` (body kosong) | `422` + daftar error |
| Daftar anggota | `GET /api/members` | `200` |
| Daftar peminjaman | `GET /api/loans` | `200` |
| Statistik | `GET /api/stats` | `200` + ringkasan |

---

## Jika ada kendala saat demo

| Masalah | Penyebab umum | Solusi cepat |
|---------|---------------|--------------|
| Dashboard atau Laporan error | Server port 8011 belum jalan | Jalankan `php artisan serve --port=8011` |
| Halaman 403 | Belum login atau bukan admin | Login ulang sebagai admin |
| Error koneksi database | MySQL XAMPP mati | Start MySQL di XAMPP |
| Perubahan `.env` tidak terbaca | Config ter-cache | `php artisan config:clear` |