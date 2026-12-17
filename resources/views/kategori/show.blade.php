@extends('layouts.admin')

@section('content')
<style>
    body { background: #FAF6F0; color: #44383A; }
    .detail-card {
        background: white;
        border: 1px solid #E9D8D5;
        border-radius: 14px;
        padding: 28px;
        max-width: 750px;
        margin: auto;
    }
    .btn-back {
        color: #642D3D;
        border: 1px solid #642D3D;
        border-radius: 7px;
        padding: 9px 20px;
        text-decoration: none;
    }
</style>

<div class="container py-4">
    <div class="detail-card">
        <h3 class="fw-bold mb-1">Detail Kategori</h3>
        <p class="text-muted mb-4">Informasi kategori buku.</p>

        <p><strong>Nama Kategori:</strong> {{ $kategori->nama_kategori }}</p>
        <p><strong>Deskripsi:</strong> {{ $kategori->deskripsi ?? '-' }}</p>

        <p class="fw-semibold mt-4 mb-2">Daftar Buku dalam Kategori:</p>

        @forelse($kategori->bukus as $buku)
            <div class="py-2 border-bottom">
                {{ $buku->judul_buku }}
            </div>
        @empty
            <p class="text-muted">Belum ada buku dalam kategori ini.</p>
        @endforelse

        <a href="{{ route('kategori.index') }}" class="btn-back d-inline-block mt-3">Kembali</a>
    </div>
</div>
@endsection
