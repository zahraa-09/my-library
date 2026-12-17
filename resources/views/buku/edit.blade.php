@extends('layouts.admin')

@section('content')
<style>
    body {
        background: #FAF6F0;
        color: #44383A;
    }

    .form-card {
        background: #FFFFFF;
        border: 1px solid #E9D8D5;
        border-radius: 14px;
        padding: 28px;
        max-width: 850px;
        margin: auto;
    }

    .btn-maroon {
        background: #642D3D;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 9px 20px;
    }

    .btn-maroon:hover {
        background: #4D2030;
        color: white;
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
    <div class="form-card">
        <h3 class="fw-bold mb-1">Edit Buku</h3>
        <p class="text-muted mb-4">Perbarui informasi buku yang dipilih.</p>

        <form action="{{ route('buku.update', $buku->id_buku) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            @include('buku.form')

            <div class="d-flex gap-2 mt-4">
                <button type="submit" class="btn btn-maroon">Simpan Perubahan</button>
                <a href="{{ route('buku.index') }}" class="btn-back">Kembali</a>
            </div>
        </form>
    </div>
</div>
@endsection
