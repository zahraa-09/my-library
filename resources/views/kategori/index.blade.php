@extends('layouts.admin')

@section('content')
<style>
    body {
        background: #FAF6F0;
        color: #44383A;
    }

    .category-card {
        background: white;
        border: 1px solid #E9D8D5;
        border-radius: 14px;
        padding: 22px;
    }

    .btn-maroon {
        background: #642D3D;
        color: white;
        border: none;
        border-radius: 7px;
        padding: 9px 16px;
        text-decoration: none;
    }

    .btn-maroon:hover {
        background: #4D2030;
        color: white;
    }

    .action-link {
        border: none;
        background: transparent;
        padding: 0;
        text-decoration: none;
        font-weight: 600;
        font-size: 13px;
    }
</style>

<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h3 class="fw-bold mb-1">Data Kategori</h3>
            <p class="text-muted mb-0">Kelola kategori buku My Library.</p>
        </div>

        <a href="{{ route('kategori.create') }}" class="btn-maroon">
            <i class="bi bi-plus-lg"></i> Tambah Kategori
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="category-card">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Nama Kategori</th>
                        <th>Deskripsi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($kategoris as $kategori)
                    <tr>
                        <td>{{ $kategoris->firstItem() + $loop->index }}</td>
                        <td class="fw-semibold">{{ $kategori->nama_kategori }}</td>
                        <td>{{ $kategori->deskripsi ?? '-' }}</td>
                <td class="text-center">
                    <a href="{{ route('kategori.show', $kategori->id_kategori) }}" style="color:#642D3D;">Detail</a> |
                    <a href="{{ route('kategori.edit', $kategori->id_kategori) }}" style="color:#642D3D;">Edit</a> |
                    <form action="{{ route('kategori.destroy', $kategori->id_kategori) }}"
                        method="POST" class="d-inline"
                        onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                style="border:0;background:none;padding:0;color:#642D3D;text-decoration:underline;">
                            Hapus
                        </button>
                    </form>
                </td>
                </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">
                            Belum ada data kategori.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{ $kategoris->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection
