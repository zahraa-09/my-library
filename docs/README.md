# My Library

My Library merupakan aplikasi perpustakaan berbasis web yang digunakan untuk mengelola buku, anggota, kategori, penerbit, dan peminjaman buku.

## Fitur Aplikasi
- Login dan registrasi anggota.
- Hak akses Admin dan Anggota.
- CRUD data buku, kategori, dan penerbit.
- Pengelolaan data anggota.
- Pengajuan dan persetujuan peminjaman.
- Pengembalian buku dan perhitungan denda.
- Pencarian dan pagination buku.
- REST API data buku.
- Dashboard perpustakaan.

## Teknologi
- Laravel
- PHP
- MySQL
- Bootstrap 5
- JavaScript Fetch API
- Postman

## Aturan Peminjaman
- Maksimal 3 buku aktif per anggota.
- Lama peminjaman 7 hari.
- Denda keterlambatan Rp1.000 per hari per buku.
- Stok berkurang setelah peminjaman disetujui.
- Stok bertambah setelah buku dikembalikan.

## Instalasi
1. Clone repository.
2. Jalankan `composer install`.
3. Buat database `db_perpusku`.
4. Salin `.env.example` menjadi `.env`.
5. Sesuaikan konfigurasi database.
6. Jalankan:

```bash
php artisan key:generate
php artisan migrate
php artisan serve
```

7. Buka `http://127.0.0.1:8000`.

## Dokumentasi
Dokumentasi ERD dan perbaikan bug tersedia di folder `docs`.

## Dokumentasi API

API My Library menggunakan prefix `/api/v1`.

| Method | Endpoint | Fungsi |
|---|---|---|
| GET | /api/v1/bukus | Menampilkan daftar buku |
| POST | /api/v1/bukus | Menambahkan buku |
| GET | /api/v1/bukus/{id} | Menampilkan detail buku |
| PUT | /api/v1/bukus/{id} | Mengubah data buku |
| DELETE | /api/v1/bukus/{id} | Menghapus buku |
| GET | /api/v1/ringkasan | Menampilkan ringkasan data |

Pengujian API dilakukan menggunakan Postman.