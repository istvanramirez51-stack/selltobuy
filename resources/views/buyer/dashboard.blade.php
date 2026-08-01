<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Akun Saya — selltobuy</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand-dark: #0f172a;
            --brand-mid: #1e293b;
            --brand-cyan: #0ea5e9;
            --brand-blue: #2563eb;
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
            color: var(--clay-text);
            min-height: 100vh;
            margin: 0;
            padding-bottom: 90px;
        }

        /* ── NAVBAR ─────────────────────────────── */
        .site-nav {
            background-color: var(--clay-surface);
            border-bottom: 1px solid #e2e8f0;
            position: sticky; top: 0; z-index: 200;
            box-shadow: 0 4px 12px rgba(148,163,184,0.1);
        }
        .brand-logo { font-weight: 800; letter-spacing: -0.5px; font-size: 1.35rem; text-decoration: none; color: var(--clay-text); }
        .brand-logo span { color: var(--brand-cyan); }
        .nav-link-light { color: var(--clay-text-muted) !important; font-size: 0.875rem; font-weight: 600; text-decoration: none; transition: color 0.2s; }
        .nav-link-light:hover { color: var(--brand-cyan) !important; }

        /* ── CLAY CARD ──────────────────────────── */
        .clay-card {
            background: var(--clay-surface);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light);
            border: none;
        }

        .profile-avatar {
            width: 90px; height: 90px; border-radius: 50%;
            background: var(--bg-body);
            box-shadow: inset 4px 4px 8px var(--clay-shadow-dark), inset -4px -4px 8px var(--clay-shadow-light);
            display: flex; align-items: center; justify-content: center;
            color: var(--brand-cyan); font-size: 2.5rem; flex-shrink: 0;
            overflow: hidden;
        }
        .profile-avatar img {
            width: 100%; height: 100%; object-fit: cover;
        }

        .menu-item {
            display: flex; align-items: center; gap: 1rem;
            padding: 1rem 1.25rem; border-radius: 16px;
            text-decoration: none; transition: all 0.2s;
            background: var(--bg-body);
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            margin-bottom: 1rem; color: var(--clay-text);
        }
        .menu-item:hover { text-decoration: none; color: var(--brand-cyan); }
        .menu-item .icon-box {
            width: 40px; height: 40px; border-radius: 12px;
            background: var(--clay-surface);
            box-shadow: 3px 3px 6px var(--clay-shadow-dark), -3px -3px 6px var(--clay-shadow-light);
            display: flex; align-items: center; justify-content: center;
            color: var(--brand-cyan); font-size: 1.2rem;
        }

        .order-mini-card {
            background: var(--bg-body);
            border-radius: 16px;
            padding: 1rem;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            margin-bottom: 1rem;
        }

        .btn-clay-cyan {
            background: var(--brand-cyan); color: #fff;
            font-weight: 700; border: none;
            padding: 0.75rem 1.5rem; border-radius: 16px;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
            text-decoration: none; display: inline-block;
        }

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
        .bottom-nav-item {
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.2rem;
            color: var(--clay-text-muted); text-decoration: none;
            font-size: 0.65rem; font-weight: 700; flex-grow: 1; padding: 0.3rem;
            border-radius: 12px;
        }
        .bottom-nav-item i { font-size: 1.3rem; }
        .bottom-nav-item.active { color: var(--brand-cyan); background: rgba(14,165,233,0.1); }

        @media (min-width: 769px) { .mobile-bottom-nav { display: none !important; } body { padding-bottom: 0; } }
    </style>
</head>
<body>

{{-- ═══ NAVBAR ═══ --}}
<nav class="site-nav py-3">
    <div class="container d-flex align-items-center justify-content-between gap-3">
        <a class="brand-logo" href="{{ route('home') }}">sell<span>tobuy</span></a>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('home') }}" class="nav-link-light">
                <i class="bi bi-arrow-left me-1"></i>
                <span class="d-none d-sm-inline">Kembali ke Katalog</span>
            </a>
            @auth
                <a href="{{ route('cart.index') }}" class="nav-link-light position-relative">
                    <i class="bi bi-cart3 fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count-badge" style="font-size: 0.6rem;">
                        {{ count(session()->get('cart', [])) }}
                    </span>
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-sm fw-semibold px-3" style="background: var(--brand-cyan); color: #fff; border-radius: 12px; box-shadow: 4px 4px 8px rgba(14,165,233,0.3);">
                    <i class="bi bi-speedometer2 me-1"></i><span class="d-none d-sm-inline">Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">Masuk</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container mt-4 mt-md-5">
    
    {{-- Header Profil --}}
    <div class="clay-card mb-4 d-flex align-items-center gap-3 flex-wrap">
        <div class="profile-avatar">
            @if(auth()->user()->avatar)
                <img src="{{ asset('storage/' . auth()->user()->avatar) }}" alt="Avatar">
            @else
                <i class="bi bi-person-fill"></i>
            @endif
        </div>
        <div class="flex-grow-1">
            <h3 class="fw-bold m-0" style="color: var(--clay-text);">{{ auth()->user()->name }}</h3>
            <p class="text-muted m-0 small">{{ auth()->user()->email }}</p>
            <p class="text-muted m-0 small"><i class="bi bi-whatsapp me-1"></i> {{ auth()->user()->phone ?? 'Belum ada nomor' }}</p>
        </div>
        <a href="{{ route('profile.edit') }}" class="btn btn-sm btn-clay-cyan">
            <i class="bi bi-pencil-square me-1"></i> Edit Profil
        </a>
    </div>

    <div class="row g-4">
        
        {{-- Menu Samping --}}
        <div class="col-lg-4">
            <h5 class="fw-bold mb-3" style="color: var(--clay-text);">Menu Akun</h5>
            
            <a href="{{ route('buyer.orders') }}" class="menu-item">
                <div class="icon-box"><i class="bi bi-bag-check-fill"></i></div>
                <div class="flex-grow-1">
                    <div class="fw-bold">Pesanan Saya</div>
                    <small class="text-muted">Lihat status & riwayat pesanan</small>
                </div>
                {{-- BADGE NOTIFIKASI PESANAN AKTIF --}}
                @if($activeOrdersCount > 0)
                <span class="badge bg-danger rounded-pill">{{ $activeOrdersCount }}</span>
                @else
                <i class="bi bi-chevron-right text-muted"></i>
                @endif
            </a>

            <a href="{{ route('wishlist.index') }}" class="menu-item">
                <div class="icon-box"><i class="bi bi-heart-fill"></i></div>
                <div class="flex-grow-1">
                    <div class="fw-bold">Wishlist Saya</div>
                    <small class="text-muted">Barang favorit yang disimpan</small>
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
            </a>

            <a href="{{ route('chats.index') }}" class="menu-item">
                <div class="icon-box"><i class="bi bi-chat-dots-fill"></i></div>
                <div class="flex-grow-1">
                    <div class="fw-bold">Pesan Direct</div>
                    <small class="text-muted">Chat dengan penjual</small>
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
            </a>

            <a href="{{ route('profile.edit') }}" class="menu-item">
                <div class="icon-box"><i class="bi bi-gear-fill"></i></div>
                <div class="flex-grow-1">
                    <div class="fw-bold">Pengaturan Akun</div>
                    <small class="text-muted">Ubah profil & password</small>
                </div>
                <i class="bi bi-chevron-right text-muted"></i>
            </a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="menu-item w-100 text-start border-0" style="color: #ef4444;">
                    <div class="icon-box" style="color: #ef4444;"><i class="bi bi-box-arrow-right"></i></div>
                    <div class="flex-grow-1">
                        <div class="fw-bold">Keluar</div>
                        <small class="text-muted">Logout dari akun ini</small>
                    </div>
                </button>
            </form>
        </div>

        {{-- Pesanan Terakhir --}}
        <div class="col-lg-8">
            <div class="d-flex align-items-center justify-content-between mb-3">
                <h5 class="fw-bold m-0" style="color: var(--clay-text);">Pesanan Terakhir</h5>
                <a href="{{ route('buyer.orders') }}" class="small text-decoration-none fw-bold" style="color: var(--brand-cyan);">Lihat Semua</a>
            </div>

            @forelse($orders as $order)
            <div class="order-mini-card">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="text-muted small">Pesanan #{{ $order->id }}</span>
                    <span class="badge bg-info text-dark">{{ ucfirst($order->status) }}</span>
                </div>
                @foreach($order->items as $item)
                <div class="d-flex align-items-center gap-2 mb-1">
                    <i class="bi bi-box text-muted"></i>
                    <span class="small">{{ $item->product_name }} ({{ $item->qty }}x)</span>
                </div>
                @endforeach
                <hr class="my-2">
                <div class="text-end fw-bold" style="color: var(--clay-text);">Rp {{ number_format($order->total_price, 0, ',', '.') }}</div>
            </div>
            @empty
            <div class="clay-card text-center py-5">
                <i class="bi bi-bag fs-1 text-muted opacity-50"></i>
                <h6 class="mt-3" style="color: var(--clay-text);">Belum ada pesanan</h6>
                <a href="{{ route('home') }}" class="btn btn-clay-cyan mt-3">Mulai Belanja</a>
            </div>
            @endforelse
        </div>

    </div>
</div>

{{-- ═══ BOTTOM NAVIGATION MOBILE ═══ --}}
<nav class="mobile-bottom-nav d-md-none">
    <a href="{{ route('home') }}" class="bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}"><i class="bi bi-house-fill"></i><span>Beranda</span></a>
    <a href="{{ route('cart.index') }}" class="bottom-nav-item {{ request()->routeIs('cart.index') ? 'active' : '' }} position-relative">
        <i class="bi bi-cart-fill"></i><span>Keranjang</span>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count-badge" style="font-size: 0.6rem;">{{ count(session()->get('cart', [])) }}</span>
    </a>
    <a href="{{ route('chats.index') }}" class="bottom-nav-item {{ request()->routeIs('chats.*') ? 'active' : '' }}"><i class="bi bi-chat-dots-fill"></i><span>Pesan</span></a>
    <a href="{{ route('dashboard') }}" class="bottom-nav-item {{ request()->routeIs('buyer.dashboard') ? 'active' : '' }}"><i class="bi bi-person-fill"></i><span>Akun</span></a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>