@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm p-4" style="max-width:750px;margin:auto">
        <h3 class="fw-bold" style="color:#642D3D">Tambah Penerbit</h3>
        <p class="text-muted">Masukkan informasi penerbit baru.</p>

        <form action="{{ route('penerbit.store') }}" method="POST">
            @csrf
            @include('penerbit.form')

            <button class="btn text-white mt-3" style="background:#642D3D">Simpan Penerbit</button>
            <a href="{{ route('penerbit.index') }}" class="btn btn-outline-secondary mt-3">Kembali</a>
        </form>
    </div>
</div>
@endsection
