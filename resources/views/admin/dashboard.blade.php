@extends('layouts.admin')

@section('content')

<style>
    .welcome {
        background: linear-gradient(120deg, #642D3D, #875364);
        border-radius: 15px;
        padding: 30px;
        color: white;
    }

    .stat-card {
        background: white;
        border: 1px solid #F0E7E3;
        border-radius: 13px;
        padding: 23px;
        height: 100%;
        box-shadow: 0 3px 12px rgba(0,0,0,.03);
    }

    .stat-icon {
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 10px;
        background: #F5EBE9;
        color: #642D3D;
        font-size: 21px;
        margin-bottom: 15px;
    }

    .stat-card h3 {
        font-weight: bold;
        color: #642D3D;
        margin-bottom: 0;
    }

    .section-card {
        background: white;
        border-radius: 13px;
        padding: 25px;
        border: 1px solid #F0E7E3;
    }

    .menu-box {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 17px;
        border: 1px solid #F0E7E3;
        border-radius: 10px;
        color: #44383A;
        text-decoration: none;
        transition: .2s;
    }

    .menu-box:hover {
        border-color: #642D3D;
        background: #FAF6F0;
        color: #642D3D;
    }

    .menu-box i {
        font-size: 25px;
        color: #642D3D;
    }
</style>

<h3 class="fw-bold mb-1">Dashboard Admin</h3>
<p class="text-secondary mb-4">Ringkasan pengelolaan perpustakaan.</p>

<div class="welcome mb-4">
    <h2 class="fw-bold">Selamat Datang, {{ auth()->user()->name }}!</h2>
    <p class="mb-0">Kelola koleksi buku, anggota, dan aktivitas peminjaman My Library.</p>
</div>


@php
    $pengajuanMenunggu = \App\Models\Peminjaman::with(['anggota', 'detailPeminjamans.buku'])
        ->where('status', 'menunggu')
        ->latest()
        ->get();
@endphp

@if ($pengajuanMenunggu->count() > 0)
    <div class="section-card mb-4" style="border-left: 5px solid #dc3545;">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
                <h5 class="fw-bold mb-1">
                    <i class="bi bi-bell-fill text-danger me-2"></i>
                    Notifikasi Pengajuan Peminjaman
                </h5>
                <p class="text-secondary mb-0">
                    Ada {{ $pengajuanMenunggu->count() }} pengajuan yang menunggu persetujuan.
                </p>
            </div>

            <a href="{{ route('peminjaman.index') }}"
               class="btn btn-sm text-white"
               style="background:#642D3D">
                Lihat Semua
            </a>
        </div>

        @foreach ($pengajuanMenunggu->take(3) as $pengajuan)
            <div class="d-flex justify-content-between align-items-center py-2 border-top">
                <div>
                    <strong>{{ $pengajuan->anggota->nama_anggota ?? 'Anggota' }}</strong>
                    <div class="small text-secondary">
                        Mengajukan:
                        @foreach ($pengajuan->detailPeminjamans as $detail)
                            {{ $detail->buku->judul_buku ?? '-' }} ({{ $detail->jumlah }})
                        @endforeach
                    </div>
                </div>

                <span class="badge bg-danger">Menunggu</span>
            </div>
        @endforeach
    </div>
@endif

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-book"></i></div>
            <p class="text-secondary mb-2">Total Buku</p>
            <h3>{{ \App\Models\Buku::count() }}</h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-people"></i></div>
            <p class="text-secondary mb-2">Total Anggota</p>
            <h3>{{ \App\Models\Anggota::count() }}</h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-journal-arrow-up"></i></div>
            <p class="text-secondary mb-2">Peminjaman Aktif</p>
            <h3>{{ \App\Models\Peminjaman::where('status', 'dipinjam')->count() }}</h3>
        </div>
    </div>

    <div class="col-md-6 col-xl-3">
        <div class="stat-card">
            <div class="stat-icon"><i class="bi bi-journal-check"></i></div>
            <p class="text-secondary mb-2">Pengembalian</p>
            <h3>{{ \App\Models\Peminjaman::where('status', 'dikembalikan')->count() }}</h3>
        </div>
    </div>
</div>

<div class="section-card">
    <h5 class="fw-bold mb-3">Menu Pengelolaan</h5>
    <p class="text-secondary small mb-4">Pilih menu untuk mengelola data perpustakaan.</p>

    <div class="row g-3">
        <div class="col-md-6 col-lg-4">
            <a href="{{ route('buku.index') }}" class="menu-box">
                <i class="bi bi-book"></i>
                <div><strong>Data Buku</strong><div class="small text-secondary">Kelola koleksi buku</div></div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('kategori.index') }}" class="menu-box">
                <i class="bi bi-bookmark"></i>
                <div><strong>Kategori</strong><div class="small text-secondary">Kelola kategori buku</div></div>
            </a>
        </div>

        <div class="col-md-6 col-lg-4">
            <a href="{{ route('penerbit.index') }}" class="menu-box">
                <i class="bi bi-building"></i>
                <div><strong>Penerbit</strong><div class="small text-secondary">Kelola data penerbit</div></div>
            </a>
        </div>
    </div>
</div>

@endsection