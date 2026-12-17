@extends('layouts.admin')

@section('content')
<style>
    body {
        background: #FAF6F0;
        color: #44383A;
    }

    .book-card {
        background: white;
        border: 1px solid #F0E7E3;
        border-radius: 14px;
        padding: 25px;
    }

    .btn-maroon {
        background: #642D3D;
        color: white;
        border: none;
    }

    .btn-maroon:hover {
        background: #4D2030;
        color: white;
    }

    .action-link {
        background: none;
        border: none;
        padding: 0;
        text-decoration: none;
        font-weight: 600;
    }

    .action-detail { color: #78616A; }
    .action-edit { color: #642D3D; }
    .action-delete { color: #A65D65; }
</style>

<div class="container py-4">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold">Data Buku</h3>
            <p class="text-secondary mb-0">Kelola koleksi buku My Library.</p>
        </div>

        <a href="{{ route('buku.create') }}" class="btn btn-maroon px-3">
            <i class="bi bi-plus-lg"></i> Tambah Buku
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="book-card">

        <form method="GET" class="mb-4">
            <div class="input-group">
                <input type="text" name="search" class="form-control"
                    placeholder="Cari judul buku..."
                    value="{{ request('search') }}">
                <button class="btn btn-maroon">Cari</button>
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Cover</th>
                        <th>Judul Buku</th>
                        <th>Penulis</th>
                        <th>Kategori</th>
                        <th>Penerbit</th>
                        <th>Stok</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($bukus as $buku)
                    <tr>
                        <td>{{ $bukus->firstItem() + $loop->index }}</td>

                        <td>
                            @if($buku->cover)
                                <img src="{{ asset('storage/'.$buku->cover) }}"
                                    width="45" height="60"
                                    style="object-fit: cover; border-radius: 5px;">
                            @else
                                -
                            @endif
                        </td>

                        <td>{{ $buku->judul_buku }}</td>
                        <td>{{ $buku->penulis }}</td>
                        <td>{{ $buku->kategori->nama_kategori ?? '-' }}</td>
                        <td>{{ $buku->penerbit->nama_penerbit ?? '-' }}</td>
                        <td>{{ $buku->stok }}</td>

                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <a href="{{ route('buku.show', $buku->id_buku) }}"
                                   class="action-link action-detail">
                                    Detail
                                </a>

                                <a href="{{ route('buku.edit', $buku->id_buku) }}"
                                   class="action-link action-edit">
                                    Edit
                                </a>

                                <form action="{{ route('buku.destroy', $buku->id_buku) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="action-link action-delete">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center py-4">
                            Belum ada data buku.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $bukus->links('pagination::bootstrap-5') }}

    </div>
</div>
@endsection