# My Library

My Library adalah aplikasi perpustakaan berbasis web untuk mengelola data buku, anggota, kategori, penerbit, dan peminjaman buku.

## Fitur
- Login dan registrasi anggota.
- Hak akses Admin dan Anggota.
- Pengelolaan data buku, kategori, dan penerbit.
- Pengelolaan data anggota.
- Pengajuan, persetujuan, dan pengembalian buku.
- Pencarian dan pagination buku.
- REST API untuk data buku.
- Ringkasan data perpustakaan.

## Teknologi
- Laravel
- PHP
- MySQL
- Bootstrap 5
- JavaScript Fetch API
- Postman

## Instalasi
1. Clone atau salin project ke folder Laragon.
2. Jalankan Composer install.
3. Buat database dengan nama `db_perpusku`.
4. Salin `.env.example` menjadi `.env`.
5. Sesuaikan konfigurasi database di file `.env`.
6. Jalankan perintah berikut:

```bash
php artisan key:generate
php artisan migrate
php artisan serve
```

7. Buka `http://127.0.0.1:8000` di browser.

## Aturan Peminjaman
- Maksimal 3 buku aktif untuk setiap anggota.
- Lama peminjaman 7 hari.
- Denda keterlambatan Rp1.000 per hari untuk setiap buku.
- Stok berkurang setelah pengajuan disetujui.
- Stok bertambah setelah buku dikembalikan.

## Dokumentasi
Dokumentasi ERD dan perbaikan bug tersedia di folder `docs`.