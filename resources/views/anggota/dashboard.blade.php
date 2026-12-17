
@extends('layouts.app')

@section('content')

<style>
    :root {
        --maroon: #642D3D;
        --maroon-dark: #4D2030;
        --rose: #E9D8D5;
    }

    .topbar {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 30px;
    }

    .welcome {
        background: var(--maroon);
        color: white;
        padding: 30px;
        border-radius: 13px;
        margin-bottom: 25px;
    }

    .welcome p {
        color: #E9D8D5;
        margin-bottom: 0;
    }

    .stat-card, .content-card {
        background: white;
        border: 1px solid #EEE5E0;
        border-radius: 12px;
        padding: 22px;
        height: 100%;
    }

    .stat-number {
        color: var(--maroon);
        font-size: 27px;
        font-weight: bold;
    }

    .section-title {
        font-size: 19px;
        font-weight: bold;
        color: var(--maroon);
    }

    .book-cover {
        height: 145px;
        width: 100%;
        object-fit: cover;
        border-radius: 8px;
        background: var(--rose);
    }

    .book-placeholder {
        height: 145px;
        background: var(--rose);
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--maroon);
        font-size: 35px;
    }

    .table th {
        color: var(--maroon);
        font-size: 13px;
    }
</style>

<div class="topbar">
    <div>
        <h4 class="fw-bold mb-1">Dashboard</h4>
        <small class="text-secondary">Ringkasan aktivitas perpustakaan</small>
    </div>
    <span class="text-secondary small">Anggota</span>
</div>

<section class="welcome">
    <h3 class="fw-bold">Selamat datang, {{ auth()->user()->name }}.</h3>
    <p>Temukan bacaan baru dan nikmati koleksi buku My Library.</p>
</section>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <small class="text-secondary">Total Koleksi Buku</small>
            <div class="stat-number">{{ $totalBuku }}</div>
            <small class="text-secondary">Buku tersedia di perpustakaan</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <small class="text-secondary">Buku Dipinjam</small>
            <div class="stat-number">{{ $bukuDipinjam }}</div>
            <small class="text-secondary">Jumlah buku yang sedang dipinjam</small>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-card">
            <small class="text-secondary">Peminjaman Aktif</small>
            <div class="stat-number">{{ $peminjamanAktif }}</div>
            <small class="text-secondary">Transaksi yang masih berlangsung</small>
        </div>
    </div>
</div>

<section class="content-card mb-4">
    <div class="mb-3">
        <h5 class="section-title mb-1">Rekomendasi Buku</h5>
        <small class="text-secondary">Pilihan koleksi dari My Library</small>
    </div>

    <div class="row g-3">
        @forelse ($rekomendasi as $buku)
            <div class="col-6 col-md-3">
                @if ($buku->cover)
                    <img src="{{ asset('storage/' . $buku->cover) }}"
                         class="book-cover mb-2" alt="Cover buku">
                @else
                    <div class="book-placeholder mb-2">▤</div>
                @endif

                <div class="fw-semibold">{{ $buku->judul_buku }}</div>
                <small class="text-secondary">{{ $buku->penulis }}</small>
                <div class="small mt-1">Stok: {{ $buku->stok }}</div>
            </div>
        @empty
            <div class="col-12 text-center text-secondary py-4">
                Belum ada koleksi buku.
            </div>
        @endforelse
    </div>
</section>

<section class="content-card mb-4">
    <h5 class="section-title mb-3">Riwayat Peminjaman</h5>

    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $pinjam)
                    <tr>
                        <td>
                            {{ $pinjam->detailPeminjamans->first()?->buku?->judul_buku ?? 'Data buku tidak tersedia' }}
                        </td>
                        <td>{{ $pinjam->tanggal_pinjam }}</td>
                        <td>{{ ucfirst($pinjam->status) }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="3" class="text-center text-secondary py-3">
                            Belum ada riwayat peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</section>

@endsection
