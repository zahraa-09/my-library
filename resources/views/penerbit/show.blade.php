@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="card border-0 shadow-sm p-4">
        <h3 class="fw-bold" style="color:#642D3D">Detail Penerbit</h3>

        <p><b>Nama Penerbit:</b> {{ $penerbit->nama_penerbit }}</p>
        <p><b>Alamat:</b> {{ $penerbit->alamat ?? '-' }}</p>

        <hr>
        <h5>Buku yang Diterbitkan</h5>

        @forelse($penerbit->bukus as $buku)
            <p>{{ $buku->judul_buku }}</p>
        @empty
            <p class="text-muted">Belum ada buku dari penerbit ini.</p>
        @endforelse

        <a href="{{ route('penerbit.index') }}" class="btn btn-light mt-3">Kembali</a>
    </div>
</div>
@endsection
