<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Admin - selltobuy</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --sidebar-width: 250px;
            --brand-dark: #0f172a;
            --brand-mid: #1e293b;
            --brand-cyan: #0ea5e9;
            --bg-body: #eef2f6;
            --clay-surface: #ffffff;
            --clay-text: #334155;
            --clay-text-muted: #94a3b8;
            --clay-shadow-light: rgba(255, 255, 255, 0.95);
            --clay-shadow-dark: rgba(148, 163, 184, 0.25);
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-body);
            min-height: 100vh;
            display: flex;
            margin: 0;
            padding-bottom: 90px;
        }

        /* ── SIDEBAR ────────────────────────────── */
        .sidebar {
            width: var(--sidebar-width);
            background-color: var(--clay-surface);
            border-right: 1px solid #e2e8f0;
            position: fixed; top: 0; bottom: 0; left: 0;
            z-index: 100;
            display: flex; flex-direction: column;
            padding: 1.5rem 1rem;
            box-shadow: 4px 0 15px rgba(0,0,0,0.05);
        }
        .brand-logo { font-weight: 800; letter-spacing: -0.5px; color: var(--clay-text); text-decoration: none; font-size: 1.35rem; }
        .brand-logo span { color: var(--brand-cyan); }
        .sidebar-menu { list-style: none; padding: 0; margin: 2rem 0 0 0; flex-grow: 1; }
        .sidebar-menu .menu-header { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.5px; margin-top: 1.25rem; margin-bottom: 0.5rem; padding-left: 0.75rem; }
        .sidebar-menu .nav-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.65rem 0.85rem; color: #475569; font-weight: 500; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s ease; }
        .sidebar-menu .nav-link:hover, .sidebar-menu .nav-link.active { background-color: #f1f5f9; color: var(--brand-cyan); font-weight: 700; }

        .main-wrapper { margin-left: var(--sidebar-width); flex-grow: 1; padding: 2rem; min-width: 0; }
        .top-navbar { display: flex; justify-content: flex-end; align-items: center; margin-bottom: 1.5rem; }
        .profile-dropdown .btn { background: var(--clay-surface); border: 1px solid #e2e8f0; border-radius: 50rem; padding: 0.4rem 1rem; box-shadow: 4px 4px 8px var(--clay-shadow-dark), -4px -4px 8px var(--clay-shadow-light); }

        /* ── CLAY CARDS ─────────────────────────── */
        .clay-card {
            background: var(--clay-surface);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light);
            border: none;
        }
        .stat-icon { width: 60px; height: 60px; border-radius: 16px; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: inset 4px 4px 8px var(--clay-shadow-dark), inset -4px -4px 8px var(--clay-shadow-light); }

        /* ── BOTTOM NAV MOBILE ──────────────────── */
        .mobile-bottom-nav {
            position: fixed; bottom: 15px; left: 50%; transform: translateX(-50%);
            width: calc(100% - 30px); max-width: 450px;
            background: var(--clay-surface);
            border-radius: 20px;
            box-shadow: 6px 6px 12px var(--clay-shadow-dark), -6px -6px 12px var(--clay-shadow-light);
            display: flex; justify-content: space-around;
            padding: 0.6rem 0.5rem; z-index: 1050;
        }
        .bottom-nav-item { display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.2rem; color: var(--clay-text-muted); text-decoration: none; font-size: 0.65rem; font-weight: 700; flex-grow: 1; padding: 0.3rem; border-radius: 12px; }
        .bottom-nav-item i { font-size: 1.3rem; }
        .bottom-nav-item.active { color: var(--brand-cyan); background: rgba(14,165,233,0.1); }

        @media (max-width: 768px) {
            .sidebar { display: none; }
            .main-wrapper { margin-left: 0; padding: 1rem; }
        }
        @media (min-width: 769px) { .mobile-bottom-nav { display: none !important; } body { padding-bottom: 0; } }
    </style>
</head>
<body>

    <!-- SIDEBAR (Desktop) -->
    <aside class="sidebar">
        <a class="navbar-brand brand-logo fs-4 px-2" href="{{ route('home') }}">
            sell<span style="color: var(--brand-cyan);">tobuy</span> <span class="badge bg-danger ms-2">Admin</span>
        </a>
        <ul class="sidebar-menu">
            <li class="menu-header">Utama</li>
            <li><a href="{{ route('admin.dashboard') }}" class="nav-link active"><i class="bi bi-grid-1x2"></i> Dashboard</a></li>
            <li><a href="{{ route('home') }}" class="nav-link"><i class="bi bi-shop"></i> Katalog Utama</a></li>

            <li class="menu-header">Manajemen</li>
            <li><a href="{{ route('admin.users.index') }}" class="nav-link"><i class="bi bi-people"></i> Kelola User</a></li>
            <li><a href="{{ route('admin.products.index') }}" class="nav-link"><i class="bi bi-box-seam"></i> Kelola Produk</a></li>
            <li>
                <a href="{{ route('admin.reports.index') }}" class="nav-link d-flex align-items-center">
                    <i class="bi bi-flag"></i> 
                    <span class="flex-grow-1">Laporan Masuk</span>
                    @if($totalReports > 0)
                    <span class="badge bg-danger rounded-pill ms-auto">{{ $totalReports }}</span>
                    @endif
                </a>
            </li>

            <li class="menu-header">Pengaturan</li>
            <li><a href="{{ route('profile.edit') }}" class="nav-link"><i class="bi bi-person-gear"></i> Pengaturan Akun</a></li>
        </ul>
        <div class="pt-3 border-top">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 rounded-pill btn-sm"><i class="bi bi-box-arrow-right me-1"></i> Keluar</button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT -->
    <div class="main-wrapper">
        <div class="top-navbar">
            <div class="dropdown profile-dropdown">
                <button class="btn dropdown-toggle d-flex align-items-center gap-2 shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle fs-5 text-secondary"></i>
                    <span class="fw-semibold text-dark small">{{ auth()->user()->name }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3">
                    <li><a class="dropdown-item small" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i> Profil Akun</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item small text-danger"><i class="bi bi-box-arrow-right me-2"></i> Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        <!-- WELCOME BANNER -->
        <div class="p-4 mb-4 text-white rounded-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); box-shadow: 8px 8px 16px var(--clay-shadow-dark);">
            <h2 class="fw-bold mb-2">Selamat Datang, Admin! 👋</h2>
            <p class="text-white-50 mb-0" style="max-width: 550px;">Pantau seluruh aktivitas platform selltobuy, kelola pengguna, dan pastikan transaksi berjalan lancar.</p>
        </div>

        <!-- STAT CARDS -->
        <h5 class="fw-bold text-dark mb-3">Ringkasan Platform</h5>
        <div class="row g-3 mb-4">
            <div class="col-6 col-xl-3">
                <div class="clay-card text-center h-100">
                    <div class="stat-icon bg-primary bg-opacity-10 text-primary mx-auto mb-3"><i class="bi bi-people-fill"></i></div>
                    <h2 class="fw-bold text-dark m-0">{{ $totalUsers }}</h2>
                    <span class="text-muted small fw-semibold">Total User</span>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="clay-card text-center h-100">
                    <div class="stat-icon bg-success bg-opacity-10 text-success mx-auto mb-3"><i class="bi bi-shop"></i></div>
                    <h2 class="fw-bold text-dark m-0">{{ $totalSellers }}</h2>
                    <span class="text-muted small fw-semibold">Total Seller</span>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="clay-card text-center h-100">
                    <div class="stat-icon bg-info bg-opacity-10 text-info mx-auto mb-3"><i class="bi bi-person-badge"></i></div>
                    <h2 class="fw-bold text-dark m-0">{{ $totalCustomers }}</h2>
                    <span class="text-muted small fw-semibold">Total Customer</span>
                </div>
            </div>
            <div class="col-6 col-xl-3">
                <div class="clay-card text-center h-100">
                    <div class="stat-icon bg-warning bg-opacity-10 text-warning mx-auto mb-3"><i class="bi bi-box-seam"></i></div>
                    <h2 class="fw-bold text-dark m-0">{{ $totalProducts }}</h2>
                    <span class="text-muted small fw-semibold">Total Produk</span>
                </div>
            </div>
        </div>

        <!-- CHARTS & ACTIONS -->
        <div class="row g-3">
            <div class="col-lg-8">
                <div class="clay-card h-100">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-graph-up me-2 text-primary"></i>Aktivitas Platform</h6>
                    <div style="height: 280px;">
                        <canvas id="adminActivityChart"></canvas>
                    </div>
                </div>
            </div>
            <div class="col-lg-4">
                <div class="clay-card h-100">
                    <h6 class="fw-bold text-dark mb-3"><i class="bi bi-exclamation-octagon me-2 text-danger"></i>Aksi Cepat</h6>
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.users.index') }}" class="btn btn-light text-start rounded-3 border-0 shadow-sm py-2"><i class="bi bi-search me-2 text-primary"></i> Cek User Nakal</a>
                        <a href="{{ route('admin.reports.index') }}" class="btn btn-light text-start rounded-3 border-0 shadow-sm py-2 d-flex align-items-center">
                            <span class="flex-grow-1"><i class="bi bi-flag me-2 text-danger"></i> Cek Laporan Produk</span>
                            @if($totalReports > 0)
                            <span class="badge bg-danger rounded-pill">{{ $totalReports }}</span>
                            @endif
                        </a>
                        <a href="{{ route('chats.index') }}" class="btn btn-light text-start rounded-3 border-0 shadow-sm py-2"><i class="bi bi-reply me-2 text-primary"></i> Balas Pesan</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- BOTTOM NAV (Mobile) -->
    <nav class="mobile-bottom-nav d-md-none">
        <a href="{{ route('admin.dashboard') }}" class="bottom-nav-item active"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
        <a href="{{ route('admin.users.index') }}" class="bottom-nav-item"><i class="bi bi-people-fill"></i><span>User</span></a>
        <a href="{{ route('admin.products.index') }}" class="bottom-nav-item"><i class="bi bi-box-seam-fill"></i><span>Produk</span></a>
        <a href="{{ route('admin.reports.index') }}" class="bottom-nav-item"><i class="bi bi-flag-fill"></i><span>Laporan</span></a>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const ctx = document.getElementById('adminActivityChart');
            if (ctx) {
                // AMBIL DATA ASLI DARI CONTROLLER
                const salesLabels = {!! json_encode($activityDays ?? []) !!};
                const salesCounts = {!! json_encode($userCounts ?? []) !!};

                new Chart(ctx.getContext('2d'), {
                    type: 'line',
                    data: {
                        labels: salesLabels,
                        datasets: [{
                            label: 'Pendaftaran User Baru',
                            data: salesCounts,
                            borderColor: '#0ea5e9',
                            backgroundColor: 'rgba(14, 165, 233, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } } }
                });
            }
        });
    </script>
</body>
</html>