@extends('layouts.admin')

@section('content')

<div class="card border-0 shadow-sm p-4">
    <h3 class="fw-bold mb-4" style="color:#642D3D">Detail Peminjaman</h3>

    <p><b>Anggota:</b> {{ $peminjaman->anggota->nama_anggota ?? '-' }}</p>
    <p><b>Tanggal Pinjam:</b> {{ $peminjaman->tanggal_pinjam }}</p>
    <p><b>Jatuh Tempo:</b> {{ $peminjaman->tanggal_jatuh_tempo }}</p>
    <p><b>Tanggal Kembali:</b> {{ $peminjaman->tanggal_kembali ?? 'Belum dikembalikan' }}</p>
    <p><b>Status:</b> {{ ucfirst($peminjaman->status) }}</p>

    <hr>

    <h5 class="fw-bold">Daftar Buku</h5>

    @foreach($peminjaman->detailPeminjamans as $detail)
        <p>{{ $detail->buku->judul_buku ?? '-' }} — Jumlah: {{ $detail->jumlah }}</p>
        <p>Denda: Rp{{ number_format($detail->denda, 0, ',', '.') }}</p>
    @endforeach

    <a href="{{ route('peminjaman.index') }}" class="btn btn-light mt-3">
        Kembali
    </a>
</div>

@endsection