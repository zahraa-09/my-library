@extends('layouts.admin')

@section('content')
<div class="container py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 style="color:#642D3D">Data Penerbit</h3>
            <p class="text-muted">Kelola data penerbit buku.</p>
        </div>
        <a href="{{ route('penerbit.create') }}" class="btn text-white" style="background:#642D3D">
            + Tambah Penerbit
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead style="background:#FAF6F0">
                    <tr>
                        <th>No</th>
                        <th>Nama Penerbit</th>
                        <th>Alamat</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penerbits as $penerbit)
                    <tr>
                        <td>{{ $loop->iteration + ($penerbits->currentPage()-1)*$penerbits->perPage() }}</td>
                        <td>{{ $penerbit->nama_penerbit }}</td>
                        <td>{{ $penerbit->alamat ?? '-' }}</td>
                        <td>
                            <a href="{{ route('penerbit.show',$penerbit->id_penerbit) }}" style="color:#642D3D">Detail</a> |
                            <a href="{{ route('penerbit.edit',$penerbit->id_penerbit) }}" style="color:#642D3D">Edit</a> |
                            <form action="{{ route('penerbit.destroy',$penerbit->id_penerbit) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-link p-0" style="color:#a33" onclick="return confirm('Yakin ingin menghapus penerbit ini?')">Hapus</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr><td colspan="4" class="text-center py-4">Belum ada data penerbit.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="mt-3">{{ $penerbits->links() }}</div>
</div>
@endsection
