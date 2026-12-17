@extends('layouts.admin')

@section('content')
<style>
    body {
        background: #FAF6F0;
        color: #44383A;
    }

    .detail-card {
        background: #FFFFFF;
        border: 1px solid #E9D8D5;
        border-radius: 14px;
        padding: 28px;
        max-width: 850px;
        margin: auto;
    }

    .book-cover {
        width: 150px;
        height: 210px;
        object-fit: cover;
        border-radius: 8px;
        border: 1px solid #E9D8D5;
    }

    .detail-label {
        color: #918487;
        width: 150px;
        display: inline-block;
    }

    .btn-back {
        display: inline-block;
        color: #642D3D;
        border: 1px solid #642D3D;
        border-radius: 7px;
        padding: 9px 20px;
        text-decoration: none;
    }
</style>

<div class="container py-4">
    <div class="detail-card">
        <h3 class="fw-bold mb-1">Detail Buku</h3>
        <p class="text-muted mb-4">Informasi lengkap buku dalam katalog My Library.</p>

        @if($buku->cover)
            <img src="{{ asset('storage/'.$buku->cover) }}"
                class="book-cover mb-4" alt="Cover Buku">
        @endif

        <div class="mb-3">
            <p><span class="detail-label">Judul Buku</span>: <strong>{{ $buku->judul_buku }}</strong></p>
            <p><span class="detail-label">Penulis</span>: {{ $buku->penulis }}</p>
            <p><span class="detail-label">Kategori</span>: {{ $buku->kategori->nama_kategori ?? '-' }}</p>
            <p><span class="detail-label">Penerbit</span>: {{ $buku->penerbit->nama_penerbit ?? '-' }}</p>
            <p><span class="detail-label">Tahun Terbit</span>: {{ $buku->tahun_terbit ?? '-' }}</p>
            <p><span class="detail-label">Stok</span>: {{ $buku->stok }} buku</p>
        </div>

        <a href="{{ route('buku.index') }}" class="btn-back">Kembali</a>
    </div>
</div>
@endsection
