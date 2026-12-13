<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrasi Guru — Akademia Presensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600&display=swap" rel="stylesheet">
    <style>
        body {
            background: radial-gradient(circle at top right, #1E5140, #0D271E);
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh; display: flex; align-items: center; padding: 2rem 0;
        }
        .login-card { background: #FAF8F5; border: 2px solid #B68D40; border-radius: 16px; }
        .font-serif-classic { font-family: 'Playfair Display', serif; color: #13382C; }
        .btn-emerald { background: #13382C; color: #fff; border: none; padding: 0.7rem; }
        .btn-emerald:hover { background: #1E5140; color: #fff; }
    </style>
</head>
<body>
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-6 col-lg-5">
            <div class="card login-card p-4">
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h3 class="font-serif-classic fw-bold mb-1">Pendaftaran Akun Guru</h3>
                        <p class="text-muted small">Lengkapi identitas untuk mengelola presensi siswa</p>
                    </div>

                    @if ($errors->any())
                        <div class="alert alert-danger small">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('register.process') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Nama Lengkap & Gelar</label>
                            <input type="text" name="name" class="form-control" value="{{ old('name') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Username</label>
                            <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small fw-semibold">Alamat Email</label>
                            <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                        </div>
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label class="form-label small fw-semibold">Kata Sandi</label>
                                <input type="password" name="password" class="form-control" required>
                            </div>
                            <div class="col-md-6 mb-4">
                                <label class="form-label small fw-semibold">Konfirmasi Sandi</label>
                                <input type="password" name="password_confirmation" class="form-control" required>
                            </div>
                        </div>
                        <button type="submit" class="btn btn-emerald w-100 rounded-3 fw-semibold">Daftarkan Akun</button>
                    </form>

                    <div class="text-center mt-3 small">
                        Sudah punya akun? <a href="{{ route('login') }}" class="fw-semibold text-decoration-none" style="color:#B68D40;">Masuk di sini</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>