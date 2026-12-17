<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard - My Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<nav class="navbar navbar-dark bg-primary px-4">
    <span class="navbar-brand">My Library</span>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button class="btn btn-light btn-sm">Logout</button>
    </form>
</nav>

<div class="container mt-5">
    <div class="card shadow-sm p-4">
        <h3>Selamat Datang, {{ auth()->user()->name }}!</h3>
        <p>Anda login sebagai: <strong>{{ auth()->user()->role }}</strong></p>
        <p>Selamat menggunakan Sistem Perpustakaan Digital My Library.</p>
    </div>
</div>
</body>
</html>