@extends('layouts.admin')

@section('content')

<div class="card border-0 shadow-sm p-4">
    <h3 class="fw-bold" style="color:#642D3D">Tambah Peminjaman</h3>
    <p class="text-secondary">Masukkan data peminjaman buku anggota.</p>

    <form action="{{ route('peminjaman.store') }}" method="POST">
        @csrf

        @include('peminjaman.form')

        <button class="btn text-white mt-3" style="background:#642D3D">
            Simpan Peminjaman
        </button>

        <a href="{{ route('peminjaman.index') }}" class="btn btn-light mt-3">
            Kembali
        </a>
    </form>
</div>

@endsection