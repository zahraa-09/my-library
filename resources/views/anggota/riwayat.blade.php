
@extends('layouts.app')

@section('content')

<style>
    .table-box {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,.05);
    }

    .table thead th {
        background: #642D3D;
        color: white;
        padding: 14px;
        white-space: nowrap;
    }

    .table td {
        padding: 14px;
        vertical-align: middle;
    }
</style>

<h2 class="fw-bold mb-2">Riwayat Peminjaman</h2>
<p class="text-secondary mb-4">Lihat daftar pengajuan dan peminjaman buku kamu.</p>

<div class="table-box">
    <div class="table-responsive">
        <table class="table table-hover mb-0">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Buku</th>
                    <th>Tanggal Pinjam</th>
                    <th>Jatuh Tempo</th>
                    <th>Tanggal Kembali</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayat as $item)
                    <tr>
                        <td>{{ $loop->iteration + ($riwayat->currentPage() - 1) * $riwayat->perPage() }}</td>

                        <td>
                            @forelse ($item->detailPeminjamans as $detail)
                                <div>
                                    {{ $detail->buku->judul_buku ?? '-' }}
                                    ({{ $detail->jumlah }})
                                </div>
                            @empty
                                -
                            @endforelse
                        </td>

                        <td>{{ $item->tanggal_pinjam ?? '-' }}</td>
                        <td>{{ $item->tanggal_jatuh_tempo ?? '-' }}</td>
                        <td>{{ $item->tanggal_kembali ?? '-' }}</td>

                        <td>
                            @if ($item->status == 'menunggu')
                                <span class="badge bg-info text-dark">Menunggu Persetujuan</span>
                            @elseif ($item->status == 'dipinjam')
                                <span class="badge bg-warning text-dark">Dipinjam</span>
                            @elseif ($item->status == 'ditolak')
                                <span class="badge bg-danger">Ditolak</span>
                            @elseif ($item->status == 'dikembalikan')
                                <span class="badge bg-success">Dikembalikan</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-secondary">
                            Belum ada riwayat peminjaman.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $riwayat->links('pagination::bootstrap-5') }}
    </div>
</div>

@endsection
