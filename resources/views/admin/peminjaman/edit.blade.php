@extends('layouts.admin')

@section('content')

<div class="card border-0 shadow-sm p-4">
    <h3 class="fw-bold" style="color:#642D3D">Edit Peminjaman</h3>

    <p class="text-secondary">
        Pengembalian buku diproses melalui tombol Kembalikan di halaman daftar peminjaman.
    </p>

    <a href="{{ route('peminjaman.index') }}" class="btn btn-light">
        Kembali
    </a>
</div>

@endsection