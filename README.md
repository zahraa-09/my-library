# My Library

My Library adalah aplikasi perpustakaan berbasis web yang dibuat menggunakan Laravel untuk membantu pengelolaan data buku dan proses peminjaman.

## Fitur Aplikasi
- Login dan registrasi anggota.
- Hak akses Admin dan Anggota.
- Pengelolaan data buku, kategori, dan penerbit.
- Pengelolaan data anggota.
- Pengajuan dan persetujuan peminjaman buku.
- Pengembalian buku dan perhitungan denda.
- Pencarian dan pagination buku.
- REST API untuk data buku.
- Dashboard Admin dan Anggota.

## Teknologi yang Digunakan
- Laravel
- PHP
- MySQL
- Bootstrap 5
- JavaScript Fetch API
- Postman

## Aturan Peminjaman
- Maksimal 3 buku aktif untuk setiap anggota.
- Lama peminjaman 7 hari.
- Denda keterlambatan Rp1.000 per hari per buku.
- Stok berkurang setelah peminjaman disetujui.
- Stok bertambah setelah buku dikembalikan.

## Cara Menjalankan Aplikasi

1. Clone repository.
2. Jalankan perintah:

```bash
composer install
```

3. Buat database dengan nama `db_perpusku`.
4. Salin `.env.example` menjadi `.env`.
5. Sesuaikan konfigurasi database.
6. Jalankan:

```bash
php artisan key:generate
php artisan migrate
php artisan serve
```

7. Buka `http://127.0.0.1:8000` di browser.

## Dokumentasi

Dokumentasi ERD dan perbaikan bug tersedia di folder `docs`.