<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Library</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">

    <style>
        body {
            background: #FAF6F0;
            color: #44383A;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 250px;
            min-height: 100vh;
            background: #642D3D;
            color: white;
            position: fixed;
            padding: 30px 20px;
        }

        .sidebar h4 {
            font-weight: bold;
            margin-bottom: 40px;
        }

        .sidebar a {
            display: block;
            color: #F5E9E9;
            text-decoration: none;
            padding: 13px 15px;
            border-radius: 8px;
            margin-bottom: 8px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #4D2030;
            color: white;
        }

        .sidebar a i {
            margin-right: 10px;
        }

        .content {
            margin-left: 250px;
            padding: 35px;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 100%;
                min-height: auto;
                position: relative;
            }

            .content {
                margin-left: 0;
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <h4>My Library</h4>

    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
        <i class="bi bi-grid"></i> Dashboard
    </a>

    <a href="{{ route('buku.index') }}" class="{{ request()->routeIs('buku.*') ? 'active' : '' }}">
        <i class="bi bi-book"></i> Data Buku
    </a>

    <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
        <i class="bi bi-bookmark"></i> Kategori
    </a>

    <a href="{{ route('penerbit.index') }}" class="{{ request()->routeIs('penerbit.*') ? 'active' : '' }}">
        <i class="bi bi-building"></i> Penerbit
    </a>

    <a href="{{ route('anggota.index') }}" class="{{ request()->routeIs('anggota.*') ? 'active' : '' }}">
        <i class="bi bi-people"></i> Data Anggota
    </a>

    <a href="{{ route('peminjaman.index') }}"
   class="{{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
    <i class="bi bi-arrow-left-right"></i> Peminjaman

    @php
        $jumlahMenunggu = \App\Models\Peminjaman::where('status', 'menunggu')->count();
    @endphp

    @if ($jumlahMenunggu > 0)
        <span class="badge bg-danger ms-2">{{ $jumlahMenunggu }}</span>
    @endif
</a>

    <form action="{{ route('logout') }}" method="POST" class="mt-4">
        @csrf
        <button type="submit" class="btn btn-outline-light w-100">
            <i class="bi bi-box-arrow-right me-2"></i> Keluar
        </button>
    </form>
</aside>

<main class="content">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>