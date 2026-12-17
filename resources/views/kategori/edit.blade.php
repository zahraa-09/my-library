@extends('layouts.admin')

@section('content')
<style>
    body { background: #FAF6F0; color: #44383A; }
    .form-card {
        background: white;
        border: 1px solid #E9D8D5;
        border-radius: 14px;
        padding: 28px;
        max-width: 750px;
        margin: auto;
    }
    .btn-maroon {
        background: #642D3D;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 9px 20px;
    }
    .btn-maroon:hover { background: #4D2030; color: white; }
    .btn-back {
        color: #642D3D;
        border: 1px solid #642D3D;
        border-radius: 7px;
        padding: 9px 20px;
        text-decoration: none;
    }
</style>

<div class="container py-4">
    <div class="form-card">
        <h3 class="fw-bold mb-1">Edit Kategori</h3>
        <p class="text-muted mb-4">Perbarui informasi kategori buku.</p>

        <form action="{{ route('kategori.update', $kategori->id_kategori) }}" method="POST">
            @csrf
            @method('PUT')

            @include('kategori.form')

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-maroon">Simpan Perubahan</button>
                <a href="{{ route('kategori.index') }}" class="btn-back">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
