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

<h3 class="fw-bold">Data Anggota</h3>
<p class="text-secondary mb-4">
    Daftar anggota yang terdaftar di My Library.
</p>

<div class="table-card">

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead>
                <tr>
                    <th>No.</th>
                    <th>Nama Anggota</th>
                    <th>Email</th>
                    <th>Nomor Telepon</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse ($anggotas as $anggota)
                    <tr>
                        <td>{{ $loop->iteration + ($anggotas->currentPage() - 1) * $anggotas->perPage() }}</td>
                        <td>{{ $anggota->nama_anggota }}</td>
                        <td>{{ $anggota->user->email ?? '-' }}</td>
                        <td>{{ $anggota->no_telp ?? '-' }}</td>
                        <td>{{ $anggota->alamat ?? '-' }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-3">
                                <a href="{{ route('anggota.edit', $anggota->id_anggota) }}"
                                   class="text-decoration-none fw-semibold"
                                   style="color:#642D3D">
                                    <i class="bi bi-pencil-square"></i> Edit
                                </a>

                                <form action="{{ route('anggota.destroy', $anggota->id_anggota) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="border-0 bg-transparent fw-semibold p-0"
                                            style="color:#A65D65">
                                        <i class="bi bi-trash3"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            Belum ada data anggota.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $anggotas->links('pagination::bootstrap-5') }}
</div>

@endsection