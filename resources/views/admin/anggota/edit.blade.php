@extends('layouts.admin')

@section('content')

<style>
    .form-card {
        background: white;
        border: 1px solid #F0E7E3;
        border-radius: 15px;
        padding: 30px;
        max-width: 650px;
        margin: 20px auto;
    }

    .btn-maroon {
        background: #642D3D;
        color: white;
    }

    .btn-maroon:hover {
        background: #4D2030;
        color: white;
    }
</style>

<div class="form-card">
    <h3 class="fw-bold mb-2">Edit Data Anggota</h3>
    <p class="text-secondary mb-4">Ubah informasi anggota perpustakaan.</p>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('anggota.update', $anggota->id_anggota) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Nama Anggota</label>
            <input type="text" name="nama_anggota"
                class="form-control"
                value="{{ old('nama_anggota', $anggota->nama_anggota) }}"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">Nomor Telepon</label>
            <input type="text" name="no_telp"
                class="form-control"
                value="{{ old('no_telp', $anggota->no_telp) }}"
                required>
        </div>

        <div class="mb-4">
            <label class="form-label">Alamat</label>
            <textarea name="alamat" class="form-control" rows="3" required>{{ old('alamat', $anggota->alamat) }}</textarea>
        </div>

        <div class="d-flex gap-2">
            <button type="submit" class="btn btn-maroon px-4">
                Simpan Perubahan
            </button>

            <a href="{{ route('anggota.index') }}" class="btn btn-outline-secondary px-4">
                Kembali
            </a>
        </div>
    </form>
</div>

@endsection