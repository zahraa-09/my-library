
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - My Library</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            min-height: 100vh;
            background: #FAF6F0;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
            color: #44383A;
            padding: 30px 15px;
        }
        .auth-card {
            width: 100%;
            max-width: 480px;
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 8px 30px rgba(75, 32, 48, .10);
        }
        .auth-header {
            background: #642D3D;
            color: white;
            text-align: center;
            padding: 25px 20px;
        }
        .logo {
            width: 50px;
            height: 50px;
            background: #F0DFDC;
            color: #642D3D;
            border-radius: 14px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 25px;
            margin: 0 auto 10px;
        }
        .auth-body {
            padding: 28px 32px;
        }
        .form-label {
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 6px;
        }
        .form-control {
            padding: 10px 12px;
            border: 1px solid #E5DAD7;
            border-radius: 8px;
        }
        .form-control:focus {
            border-color: #642D3D;
            box-shadow: 0 0 0 3px rgba(100, 45, 61, .10);
        }
        .btn-maroon {
            background: #642D3D;
            color: white;
            padding: 11px;
            border: none;
            border-radius: 8px;
        }
        .btn-maroon:hover {
            background: #4D2030;
            color: white;
        }
        a {
            color: #642D3D;
            font-weight: 600;
            text-decoration: none;
        }
        a:hover {
            color: #4D2030;
        }
    </style>
</head>
<body>

<div class="auth-card">
    <div class="auth-header">
        <div class="logo">📖</div>
        <h4 class="fw-bold mb-1">My Library</h4>
        <small>Digital Library Management System</small>
    </div>

    <div class="auth-body">
        <h5 class="fw-bold mb-1">Buat Akun Anggota</h5>
        <p class="text-secondary small mb-4">
            Lengkapi data diri untuk bergabung dengan My Library.
        </p>

        @if ($errors->any())
            <div class="alert alert-danger small">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('register') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control"
                    value="{{ old('name') }}" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                    value="{{ old('email') }}" placeholder="Masukkan email aktif" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nomor Telepon</label>
                <input type="tel" name="no_telp" class="form-control"
                    value="{{ old('no_telp') }}" placeholder="Masukkan nomor telepon" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control" rows="2"
                    placeholder="Masukkan alamat lengkap" required>{{ old('alamat') }}</textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control"
                    placeholder="Minimal 8 karakter" required>
            </div>

            <div class="mb-4">
                <label class="form-label">Konfirmasi Password</label>
                <input type="password" name="password_confirmation" class="form-control"
                    placeholder="Ulangi password" required>
            </div>

            <button type="submit" class="btn btn-maroon w-100">
                Daftar Sekarang
            </button>
        </form>

        <p class="text-center text-secondary small mt-4 mb-0">
            Sudah punya akun?
            <a href="{{ route('login') }}">Login</a>
        </p>
    </div>
</div>

</body>
</html>
