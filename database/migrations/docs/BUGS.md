
# Dokumentasi Bug My Library

## 1. Error Register
**Masalah:** Proses registrasi mengalami error karena method register() belum tersedia di AuthController.

**Perbaikan:** Menambahkan method register() untuk validasi data, membuat akun pengguna, dan menyimpan data anggota.

## 2. Error Migration Anggota
**Masalah:** Automated testing gagal karena index unik email masih terpasang ketika kolom email dihapus dari tabel anggotas.

**Perbaikan:** Menghapus index anggotas_email_unique sebelum menghapus kolom email dan password.

**Hasil:** Pengujian otomatis berhasil dengan 7 tests passed.

## 3. Error Integrasi Fetch API
**Masalah:** Pagination buku tidak tampil dengan benar karena elemen pagination belum tersedia dan pagination Blade lama masih digunakan.

**Perbaikan:** Menambahkan elemen pagination khusus untuk Fetch API dan menghapus pagination lama agar tidak muncul dua kali.
