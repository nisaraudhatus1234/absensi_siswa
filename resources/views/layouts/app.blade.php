<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') — Akademia Presensi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --emerald-dark: #13382C;
            --emerald-mid: #1E5140;
            --gold-accent: #B68D40;
            --gold-soft: #F3EAD8;
            --bg-ivory: #FAF8F5;
            --surface-white: #FFFFFF;
            --border-classic: #E5DFD5;
            --text-ink: #1F2421;
            --text-muted: #6C7570;
        }
        body {
            background-color: var(--bg-ivory);
            color: var(--text-ink);
            font-family: 'Plus Jakarta Sans', sans-serif;
            overflow-x: hidden;
        }
        h1, h2, h3, h4, .font-serif-classic { font-family: 'Playfair Display', serif; }
        .sidebar-classic {
            background: linear-gradient(180deg, var(--emerald-dark) 0%, #0D271E 100%);
            min-height: 100vh;
            border-right: 3px solid var(--gold-accent);
            color: #F4F1EA;
        }
        .brand-crest {
            border-bottom: 1px solid rgba(182, 141, 64, 0.35);
            padding: 1.75rem 1.5rem;
        }
        .brand-crest .emblem {
            width: 42px; height: 42px;
            border: 1.5px solid var(--gold-accent);
            border-radius: 50%;
            display: inline-flex; align-items: center; justify-content: center;
            color: var(--gold-accent); font-size: 1.2rem; margin-bottom: 0.75rem;
        }
        .nav-classic .nav-label {
            font-size: 0.7rem; text-transform: uppercase; letter-spacing: 0.14em;
            color: var(--gold-accent); padding: 1.25rem 1.5rem 0.4rem; font-weight: 700;
        }
        .nav-classic a {
            display: flex; align-items: center; gap: 12px;
            padding: 0.75rem 1.5rem; color: rgba(244, 241, 234, 0.82);
            text-decoration: none; font-size: 0.92rem;
            border-left: 3px solid transparent; transition: all 0.25s ease;
        }
        .nav-classic a:hover, .nav-classic a.active {
            background: rgba(182, 141, 64, 0.14); color: #FFFFFF;
            border-left-color: var(--gold-accent);
        }
        .topbar-classic {
            background-color: var(--surface-white);
            border-bottom: 1px solid var(--border-classic);
            padding: 1rem 2rem;
        }
        .card-classic {
            background: var(--surface-white);
            border: 1px solid var(--border-classic);
            border-radius: 12px;
            box-shadow: 0 4px 20px rgba(19, 56, 44, 0.04);
        }
        .card-classic-header {
            background: transparent;
            border-bottom: 1px solid var(--border-classic);
            padding: 1.25rem 1.5rem;
        }
        .btn-emerald {
            background-color: var(--emerald-dark); color: #FFFFFF;
            border: 1px solid var(--emerald-dark); padding: 0.55rem 1.25rem;
            border-radius: 8px; font-weight: 500;
        }
        .btn-emerald:hover { background-color: var(--emerald-mid); color: #FFFFFF; }
        .btn-gold {
            background-color: var(--gold-accent); color: #FFFFFF;
            border: 1px solid var(--gold-accent); padding: 0.55rem 1.25rem;
            border-radius: 8px; font-weight: 500;
        }
        .btn-gold:hover { background-color: #9E7832; color: #FFFFFF; }
        .table-classic thead th {
            background-color: #F4F0E8; color: var(--emerald-dark);
            font-weight: 700; font-size: 0.82rem; text-transform: uppercase;
            letter-spacing: 0.06em; border-bottom: 2px solid var(--gold-accent);
            padding: 0.9rem 1rem;
        }
        .table-classic tbody td {
            padding: 0.9rem 1rem; vertical-align: middle;
            border-bottom: 1px solid var(--border-classic);
        }
        .ornament-divider {
            height: 2px; width: 60px; background: var(--gold-accent); margin-top: 0.5rem;
        }
    </style>
</head>
<body>
<div class="container-fluid p-0">
    <div class="row g-0">
        <aside class="col-lg-2 col-md-3 sidebar-classic">
            <div class="brand-crest">
                <div class="emblem"><i class="bi bi-mortarboard-fill"></i></div>
                <h5 class="font-serif-classic mb-0 text-white" style="letter-spacing: 0.03em;">Akademia Ledger</h5>
                <small style="color: #C7B99B; font-size: 0.76rem;">Sistem Presensi Siswa</small>
            </div>
            <nav class="nav-classic">
                <div class="nav-label">Menu Utama</div>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Ringkasan
                </a>
                <div class="nav-label">Master Akademik</div>
                <a href="{{ route('kelas.index') }}" class="{{ request()->routeIs('kelas.*') ? 'active' : '' }}">
                    <i class="bi bi-journal-bookmark"></i> Data Kelas
                </a>
                <a href="{{ route('siswa.index') }}" class="{{ request()->routeIs('siswa.*') ? 'active' : '' }}">
                    <i class="bi bi-people"></i> Data Siswa
                </a>
                <div class="nav-label">Presensi & Arsip</div>
                <a href="{{ route('kehadiran.index') }}" class="{{ request()->routeIs('kehadiran.index') ? 'active' : '' }}">
                    <i class="bi bi-check2-square"></i> Catat Kehadiran
                </a>
                <a href="{{ route('kehadiran.rekap') }}" class="{{ request()->routeIs('kehadiran.rekap') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-bar-graph"></i> Rekap & Laporan PDF
                </a>
            </nav>
        </aside>

        <div class="col-lg-10 col-md-9 d-flex flex-column min-vh-100">
            <header class="topbar-classic d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted small"><i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
                </div>
                <div class="d-flex align-items-center gap-3">
                    @auth
                    <div class="text-end">
                        <div class="fw-semibold small">{{ Auth::user()->name }}</div>
                        <div class="text-muted" style="font-size: 0.72rem; text-transform: uppercase; letter-spacing: 0.05em;">Guru / Administrator</div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-outline-danger btn-sm rounded-pill px-3">
                            <i class="bi bi-box-arrow-right me-1"></i> Keluar
                        </button>
                    </form>
                    @endauth
                </div>
            </header>

            <main class="p-4 p-lg-5 flex-grow-1">
                @if (session('success'))
                    <div class="alert alert-success border-0 shadow-sm alert-dismissible fade show">
                        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                @if (session('error'))
                    <div class="alert alert-danger border-0 shadow-sm alert-dismissible fade show">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="text-center py-3 border-top bg-white text-muted small">
                &copy; {{ date('Y') }} Akademia Ledger — Sistem Informasi Kehadiran Siswa
            </footer>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>