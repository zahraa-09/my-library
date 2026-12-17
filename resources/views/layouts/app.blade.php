
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>My Library</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --maroon: #642D3D;
            --cream: #FAF6F0;
        }

        body {
            background: var(--cream);
            color: #44383A;
            font-family: Arial, sans-serif;
        }

        .sidebar {
            width: 245px;
            min-height: 100vh;
            background: var(--maroon);
            position: fixed;
            top: 0;
            left: 0;
            padding: 30px 20px;
            color: white;
        }

        .brand {
            font-size: 23px;
            font-weight: bold;
            margin-bottom: 45px;
        }

        .menu-label {
            color: #D9BFC5;
            font-size: 11px;
            letter-spacing: 2px;
            margin: 25px 12px 12px;
        }

        .sidebar a {
            display: block;
            color: #F4E9E9;
            text-decoration: none;
            padding: 12px 14px;
            border-radius: 8px;
            margin-bottom: 7px;
            font-size: 14px;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #805061;
            color: white;
        }

        .main {
            margin-left: 245px;
            padding: 38px 45px;
        }

        .logout {
            position: absolute;
            bottom: 25px;
            left: 20px;
            right: 20px;
        }

        @media (max-width: 768px) {
            .sidebar {
                position: relative;
                width: 100%;
                min-height: auto;
            }

            .logout {
                position: static;
                margin-top: 20px;
            }

            .main {
                margin-left: 0;
                padding: 25px 18px;
            }
        }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="brand">My Library.</div>

    <a href="{{ route('anggota.dashboard') }}">
        <i class="bi bi-speedometer2 me-2"></i> Dashboard
    </a>

    <a href="{{ route('anggota.buku') }}">
        <i class="bi bi-book me-2"></i> Jelajahi Buku
    </a>

    <a href="{{ route('anggota.riwayat') }}">
        <i class="bi bi-clock-history me-2"></i> Riwayat Peminjaman
    </a>

    <div class="menu-label">AKUN</div>

    <a href="{{ route('anggota.profil') }}">
        <i class="bi bi-person-circle me-2"></i> Profil Anggota
    </a>

    <div class="logout">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="btn btn-light w-100">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </form>
    </div>
</aside>

<main class="main">
    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
