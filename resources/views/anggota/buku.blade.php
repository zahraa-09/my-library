
@extends('layouts.app')

@section('content')

<style>
    .book-card {
        background: white;
        border: none;
        border-radius: 12px;
        overflow: hidden;
        height: 100%;
        box-shadow: 0 3px 12px rgba(0,0,0,.05);
    }

    .book-cover {
        height: 210px;
        background: #E9D8D5;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #642D3D;
        overflow: hidden;
    }

    .book-cover img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .book-info {
        padding: 18px;
    }

    .btn-pinjam {
        background: #642D3D;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 8px 14px;
    }

    .btn-pinjam:hover {
        background: #4D2030;
        color: white;
    }
</style>

<h2 class="fw-bold mb-2">Jelajahi Buku</h2>
<p class="text-secondary mb-4">
    Temukan dan jelajahi koleksi buku di My Library.
</p>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="row g-4" id="daftarBuku">
    <div class="col-12 text-center py-5">
        Memuat koleksi buku...
    </div>
</div>

<div id="paginationBuku" class="mt-4"></div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const daftarBuku = document.getElementById('daftarBuku');
    const paginationBuku = document.getElementById('paginationBuku');

    function escapeHTML(value) {
        return String(value ?? '').replace(/[&<>"']/g, function (char) {
            return {
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            }[char];
        });
    }

    function tampilkanBuku(url = '/api/v1/bukus') {
        daftarBuku.innerHTML = `
            <div class="col-12 text-center py-5">
                Memuat koleksi buku...
            </div>`;

        fetch(url)
            .then(response => {
                if (!response.ok) {
                    throw new Error('Gagal mengambil data buku');
                }
                return response.json();
            })
            .then(result => {
                const halaman = result.data;
                const bukus = halaman.data;

                if (bukus.length === 0) {
                    daftarBuku.innerHTML = `
                        <div class="col-12 text-center py-5">
                            Belum ada buku.
                        </div>`;
                    paginationBuku.innerHTML = '';
                    return;
                }

                daftarBuku.innerHTML = bukus.map(buku => {
                    const cover = buku.cover
                        ? `<img src="/storage/${encodeURIComponent(buku.cover)}"
                            alt="${escapeHTML(buku.judul_buku)}">`
                        : '<span>Belum ada cover</span>';

                    const tombol = buku.stok > 0
                        ? `
                            <form action="{{ route('anggota.peminjaman.store') }}"
                                  method="POST">
                                @csrf
                                <input type="hidden" name="id_buku"
                                       value="${Number(buku.id_buku)}">

                                <label class="small mb-1">Jumlah buku</label>
                                <input type="number" name="jumlah"
                                       class="form-control mb-2"
                                       min="1" max="3" value="1" required>

                                <button type="submit"
                                        class="btn btn-pinjam w-100">
                                    Pinjam Buku
                                </button>
                            </form>`
                        : `<button class="btn btn-secondary w-100" disabled>
                               Stok Habis
                           </button>`;

                    return `
                        <div class="col-md-4 col-lg-3">
                            <div class="book-card">
                                <div class="book-cover">${cover}</div>

                                <div class="book-info">
                                    <h5 class="fw-bold">
                                        ${escapeHTML(buku.judul_buku)}
                                    </h5>

                                    <p class="text-secondary mb-1">
                                        ${escapeHTML(buku.penulis)}
                                    </p>

                                    <p class="small mb-2">
                                        Kategori: ${escapeHTML(
                                            buku.kategori?.nama_kategori ?? '-'
                                        )}
                                    </p>

                                    <p class="small mb-3">
                                        Stok tersedia: ${Number(buku.stok)}
                                    </p>

                                    <span class="badge ${
                                        buku.stok > 0 ? 'bg-success' : 'bg-danger'
                                    } mb-3">
                                        ${buku.stok > 0 ? 'Tersedia' : 'Stok Habis'}
                                    </span>

                                    ${tombol}
                                </div>
                            </div>
                        </div>`;
                }).join('');

                let tombolHalaman = `
                    <nav>
                        <ul class="pagination justify-content-end">
                `;

                halaman.links.forEach(link => {
                    const aktif = link.active ? 'active' : '';
                    const nonaktif = !link.url ? 'disabled' : '';
                    const label = link.label
                        .replace('&laquo;', '‹')
                        .replace('&raquo;', '›');

                    tombolHalaman += `
                        <li class="page-item ${aktif} ${nonaktif}">
                            <button class="page-link"
                                    data-url="${link.url ?? ''}"
                                    ${!link.url ? 'disabled' : ''}>
                                ${label}
                            </button>
                        </li>`;
                });

                tombolHalaman += `
                        </ul>
                    </nav>

                    <small class="text-secondary">
                        Showing ${halaman.from ?? 0} to
                        ${halaman.to ?? 0} of ${halaman.total} results
                    </small>
                `;

                paginationBuku.innerHTML = tombolHalaman;

                paginationBuku.querySelectorAll('[data-url]').forEach(button => {
                    button.addEventListener('click', function () {
                        if (this.dataset.url) {
                            tampilkanBuku(this.dataset.url);
                        }
                    });
                });
            })
            .catch(error => {
                daftarBuku.innerHTML = `
                    <div class="col-12">
                        <div class="alert alert-danger">
                            Gagal memuat buku. Silakan muat ulang halaman.
                        </div>
                    </div>`;

                paginationBuku.innerHTML = '';
                console.error(error);
            });
    }

    tampilkanBuku();
});
</script>

@endsection
