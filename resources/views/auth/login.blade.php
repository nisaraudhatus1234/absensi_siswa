<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk — Akademia Presensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top right, #1E5140, #0D271E);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh; display: flex; align-items: center;
        }
        .login-card {
            background: #FAF8F5; border: 2px solid #B68D40;
            border-radius: 16px; box-shadow: 0 20px 50px rgba(0,0,0,0.35);
        }
        .font-serif-classic { font-family: 'Playfair Display', serif; color: #13382C; }
        .btn-emerald { background: #13382C; color: #fff; border: none; padding: 0.7rem; }
        .btn-emerald:hover { background: #1E5140; color: #fff; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-5 col-lg-4">
            <div class="card login-card p-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <span class="badge rounded-pill px-3 py-2 mb-2" style="background:#F3EAD8; color:#B68D40; letter-spacing:0.1em;">PORTAL GURU</span>
                        <h3 class="font-serif-classic fw-bold mb-1">Akademia Ledger</h3>
                        <p class="text-muted small">Sistem Informasi Kehadiran Siswa</p>
                    </div>

                    @if (session('success'))
                        <div class="alert alert-success small">{{ session('success') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="alert alert-danger small">{{ $errors->first() }}</div>
                    @endif

                    <form method="POST" action="{{ route('login.process') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}" placeholder="Masukkan username" required autofocus>
                        </div>
                        <div class="mb-4">
                            <label class="form-label small fw-semibold">Kata Sandi</label>
                            <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="btn btn-emerald w-100 rounded-3 fw-semibold">Masuk ke Sistem</button>
                    </form>

                    <div class="text-center mt-4 small">
                        <span class="text-muted">Belum memiliki akun guru?</span>
                        <a href="{{ route('register') }}" class="fw-semibold text-decoration-none" style="color:#B68D40;">Daftar di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>