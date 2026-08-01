<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Laporan Masuk - selltobuy</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --sidebar-width: 250px; --brand-dark: #0f172a; --brand-cyan: #0ea5e9; --bg-body: #eef2f6; --clay-surface: #ffffff; --clay-text: #334155; --clay-text-muted: #94a3b8; --clay-shadow-light: rgba(255, 255, 255, 0.95); --clay-shadow-dark: rgba(148, 163, 184, 0.25); }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg-body); min-height: 100vh; display: flex; margin: 0; padding-bottom: 90px; }
        .sidebar { width: var(--sidebar-width); background-color: var(--clay-surface); border-right: 1px solid #e2e8f0; position: fixed; top: 0; bottom: 0; left: 0; z-index: 100; display: flex; flex-direction: column; padding: 1.5rem 1rem; box-shadow: 4px 0 15px rgba(0,0,0,0.05); }
        .brand-logo { font-weight: 800; color: var(--clay-text); text-decoration: none; font-size: 1.35rem; }
        .brand-logo span { color: var(--brand-cyan); }
        .sidebar-menu { list-style: none; padding: 0; margin: 2rem 0 0 0; flex-grow: 1; }
        .sidebar-menu .menu-header { font-size: 0.75rem; font-weight: 700; text-transform: uppercase; color: #94a3b8; letter-spacing: 0.5px; margin-top: 1.25rem; margin-bottom: 0.5rem; padding-left: 0.75rem; }
        .sidebar-menu .nav-link { display: flex; align-items: center; gap: 0.75rem; padding: 0.65rem 0.85rem; color: #475569; font-weight: 500; border-radius: 0.5rem; text-decoration: none; transition: all 0.2s; }
        .sidebar-menu .nav-link:hover, .sidebar-menu .nav-link.active { background-color: #f1f5f9; color: var(--brand-cyan); font-weight: 700; }
        .main-wrapper { margin-left: var(--sidebar-width); flex-grow: 1; padding: 2rem; min-width: 0; }
        .clay-card { background: var(--clay-surface); border-radius: 24px; padding: 1.5rem; box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light); border: none; }
        .mobile-bottom-nav { position: fixed; bottom: 15px; left: 50%; transform: translateX(-50%); width: calc(100% - 30px); max-width: 450px; background: var(--clay-surface); border-radius: 20px; box-shadow: 6px 6px 12px var(--clay-shadow-dark); display: flex; justify-content: space-around; padding: 0.6rem 0.5rem; z-index: 1050; }
        .bottom-nav-item { display: flex; flex-direction: column; align-items: center; gap: 0.2rem; color: var(--clay-text-muted); text-decoration: none; font-size: 0.65rem; font-weight: 700; flex-grow: 1; padding: 0.3rem; border-radius: 12px; }
        .bottom-nav-item i { font-size: 1.3rem; }
        .bottom-nav-item.active { color: var(--brand-cyan); background: rgba(14,165,233,0.1); }
        @media (max-width: 768px) { .sidebar { display: none; } .main-wrapper { margin-left: 0; padding: 1rem; } }
        @media (min-width: 769px) { .mobile-bottom-nav { display: none !important; } body { padding-bottom: 0; } }
    </style>
</head>
<body>
    <aside class="sidebar">
        <a class="brand-logo px-2" href="{{ route('home') }}">sell<span>tobuy</span> <span class="badge bg-danger ms-2">Admin</span></a>
        <ul class="sidebar-menu">
            <li class="menu-header">Utama</li>
            <li><a href="{{ route('admin.dashboard') }}" class="nav-link"><i class="bi bi-grid-1x2"></i> Dashboard</a></li>
            <li class="menu-header">Manajemen</li>
            <li><a href="{{ route('admin.users.index') }}" class="nav-link"><i class="bi bi-people"></i> Kelola User</a></li>
            <li><a href="{{ route('admin.products.index') }}" class="nav-link"><i class="bi bi-box-seam"></i> Kelola Produk</a></li>
            <li><a href="{{ route('admin.reports.index') }}" class="nav-link active"><i class="bi bi-flag"></i> Laporan Masuk</a></li>
            <li class="menu-header">Pengaturan</li>
            <li><a href="{{ route('profile.edit') }}" class="nav-link"><i class="bi bi-person-gear"></i> Akun</a></li>
        </ul>
    </aside>

    <div class="main-wrapper">
        <h3 class="fw-bold mb-4" style="color: var(--clay-text);">Daftar Laporan Produk</h3>

        @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 mb-4">{{ session('success') }}</div>
        @endif

        <div class="clay-card">
            @forelse($reports as $report)
            <div class="d-flex justify-content-between align-items-center mb-3 pb-3 border-bottom">
                <div>
                    <h6 class="fw-bold m-0">{{ $report->product->name ?? $report->product->title }}</h6>
                    <small class="text-muted">Dilaporkan oleh: <strong>{{ $report->user->name }}</strong></small><br>
                    <span class="badge bg-danger mt-1">{{ $report->reason }}</span>
                </div>
                <div class="d-flex gap-2">
                    <a href="{{ route('admin.products.destroy', $report->product_id) }}" class="btn btn-sm btn-danger" onclick="return confirm('Hapus produk ini?')">
                        <i class="bi bi-trash"></i> Hapus Produk
                    </a>
                    <form action="{{ route('admin.reports.resolve', $report->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-check2"></i> Selesai</button>
                    </form>
                </div>
            </div>
            @empty
            <div class="text-center py-5">
                <i class="bi bi-check-circle-fill text-success fs-1"></i>
                <h5 class="mt-3">Tidak ada laporan masuk</h5>
            </div>
            @endforelse
        </div>
    </div>

    <nav class="mobile-bottom-nav d-md-none">
        <a href="{{ route('admin.dashboard') }}" class="bottom-nav-item"><i class="bi bi-grid-1x2-fill"></i><span>Dashboard</span></a>
        <a href="{{ route('admin.users.index') }}" class="bottom-nav-item"><i class="bi bi-people-fill"></i><span>User</span></a>
        <a href="{{ route('admin.products.index') }}" class="bottom-nav-item"><i class="bi bi-box-seam-fill"></i><span>Produk</span></a>
        <a href="{{ route('admin.reports.index') }}" class="bottom-nav-item active"><i class="bi bi-flag-fill"></i><span>Laporan</span></a>
    </nav>
</body>
</html>