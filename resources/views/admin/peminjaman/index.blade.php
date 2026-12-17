@extends('layouts.admin')

@section('content')

<style>
    .table-card {
        background: white;
        border-radius: 13px;
        padding: 25px;
        box-shadow: 0 3px 12px rgba(0,0,0,.03);
    }

    .table thead th {
        background: #642D3D;
        color: white;
        white-space: nowrap;
    }
</style>

<h3 class="fw-bold">Data Peminjaman</h3>
<p class="text-secondary mb-4">
    Daftar aktivitas peminjaman buku anggota My Library.
</p>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="table-card">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <h5 class="fw-bold mb-0">Daftar Peminjaman</h5>

        <a href="{{ route('peminjaman.create') }}"
           class="btn text-white"
           style="background:#642D3D">
            + Tambah Peminjaman
        </a>
    </div>

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Anggota</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tanggal Kembali</th>
                    <th>Buku</th>
                    <th>Status</th>
                    <th>Denda</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($peminjamans as $peminjaman)
                    <tr>
                        <td>
                            {{ $loop->iteration + ($peminjamans->currentPage() - 1) * $peminjamans->perPage() }}
                        </td>

                        <td>{{ $peminjaman->anggota->nama_anggota ?? '-' }}</td>
                        <td>{{ $peminjaman->tanggal_pinjam }}</td>
                        <td>{{ $peminjaman->tanggal_jatuh_tempo }}</td>
                        <td>{{ $peminjaman->tanggal_kembali ?? '-' }}</td>

                        <td>
                            @forelse ($peminjaman->detailPeminjamans as $detail)
                                <div>
                                    {{ $detail->buku->judul_buku ?? '-' }}
                                    ({{ $detail->jumlah }})
                                </div>
                            @empty
                                -
                            @endforelse
                        </td>

                        <td>
                            @if ($peminjaman->status == 'menunggu')
                                <span class="badge bg-info text-dark">Menunggu</span>
                            @elseif ($peminjaman->status == 'dipinjam')
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @elseif ($peminjaman->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @else
                                <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                        <td>
                            Rp{{ number_format($peminjaman->detailPeminjamans->sum('denda'), 0, ',', '.') }}
                        </td>

                        <td>
                        <div class="d-flex gap-1 flex-wrap">

                            <a href="{{ route('peminjaman.show', $peminjaman->id_peminjaman) }}"
                            class="btn btn-sm btn-outline-secondary">
                                Detail
                            </a>

                            @if ($peminjaman->status == 'menunggu')

                                <form action="{{ route('peminjaman.approve', $peminjaman->id_peminjaman) }}"
                                    method="POST"
                                    onsubmit="return confirm('Setujui pengajuan peminjaman ini?')">
                                    @csrf
                                    <button class="btn btn-sm text-white" style="background:#642D3D">
                                        Setujui
                                    </button>
                                </form>

                                <form action="{{ route('peminjaman.reject', $peminjaman->id_peminjaman) }}"
                                    method="POST"
                                    onsubmit="return confirm('Tolak pengajuan ini?')">
                                    @csrf
                                    <button class="btn btn-sm btn-outline-danger">
                                        Tolak
                                    </button>
                                </form>

                                    @elseif ($peminjaman->status == 'dipinjam')

                                <form action="{{ route('peminjaman.update', $peminjaman->id_peminjaman) }}"
                                    method="POST"
                                    onsubmit="return confirm('Proses pengembalian buku?')">
                                    @csrf
                                    @method('PUT')
                                    <button class="btn btn-sm text-white" style="background:#642D3D">
                                        Kembalikan
                                    </button>
                                </form>

                                    @elseif ($peminjaman->status == 'dikembalikan' || $peminjaman->status == 'ditolak')

                                <form action="{{ route('peminjaman.destroy', $peminjaman->id_peminjaman) }}"
                                    method="POST"
                                    onsubmit="return confirm('Hapus data peminjaman ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-sm btn-outline-danger">
                                        Hapus
                                    </button>
                                </form>
                            @endif
                        </div>
                    </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-4 text-secondary">
                            Belum ada data peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-3">
        {{ $peminjamans->links('pagination::bootstrap-5') }}
    </div>

</div>

@endsection