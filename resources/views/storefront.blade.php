<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    <title>Toko {{ $seller->name }} — selltobuy</title>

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

        .store-header {
            display: flex; align-items: center; gap: 1.5rem; flex-wrap: wrap;
        }
        .store-avatar {
            width: 90px; height: 90px; border-radius: 50%;
            background: var(--bg-body);
            box-shadow: inset 4px 4px 8px var(--clay-shadow-dark), inset -4px -4px 8px var(--clay-shadow-light);
            display: flex; align-items: center; justify-content: center;
            color: var(--brand-cyan); font-size: 2.5rem; flex-shrink: 0;
            overflow: hidden;
        }
        .store-avatar img { width: 100%; height: 100%; object-fit: cover; }

        .btn-clay-cyan {
            background: var(--brand-cyan); color: #fff;
            font-weight: 700; border: none;
            padding: 0.75rem 1.5rem; border-radius: 16px;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
            text-decoration: none; display: inline-flex; align-items: center; gap: 0.5rem;
            touch-action: manipulation;
        }
        .btn-clay-cyan:hover { background: #0284c7; color: #fff; }

        /* ── PRODUCT CARD ────────────────────────── */
        .product-card {
            position: relative; z-index: 1;
            background: var(--clay-surface);
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 6px 6px 12px var(--clay-shadow-dark), -6px -6px 12px var(--clay-shadow-light);
            border: none; height: 100%;
            text-decoration: none; color: inherit;
        }
        .product-img-wrap { height: 180px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .product-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .product-category { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--brand-cyan); }
        .product-price { font-size: 1.1rem; font-weight: 800; color: var(--clay-text); }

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
            @endauth
        </div>
    </div>
</nav>

<div class="container mt-4 mt-md-5">
    
    {{-- Header Toko --}}
    <div class="clay-card mb-5 store-header">
        <div class="store-avatar">
            @if($seller->avatar)
                <img src="{{ asset('storage/' . $seller->avatar) }}" alt="Avatar">
            @else
                <i class="bi bi-shop"></i>
            @endif
        </div>
        <div class="flex-grow-1">
            <h3 class="fw-bold m-0" style="color: var(--clay-text);">{{ $seller->name }}</h3>
            <p class="text-muted m-0 small"><i class="bi bi-whatsapp me-1"></i> {{ $seller->phone ?? 'Belum ada nomor' }}</p>
            <p class="text-muted m-0 small"><i class="bi bi-geo-alt me-1"></i> {{ $seller->address ?? 'Alamat tidak diketahui' }}</p>
        </div>
        @auth
        @if($seller->id != auth()->id())
        <a href="{{ route('chats.show', $seller->id) }}" class="btn btn-clay-cyan">
            <i class="bi bi-chat-dots-fill"></i> Chat Penjual
        </a>
        @endif
        @endauth
    </div>

    {{-- Produk Toko --}}
    <h5 class="fw-bold mb-3" style="color: var(--clay-text);">Produk di Toko Ini ({{ $products->count() }})</h5>

    @if($products->count() > 0)
    <div class="row g-3 g-md-4">
        @foreach($products as $product)
        <div class="col-6 col-md-4 col-lg-3">
            <a href="{{ route('products.show', $product->slug) }}" class="product-card">
                <div class="product-img-wrap">
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name ?? $product->title }}">
                    @else
                        <div class="text-center text-muted"><i class="bi bi-image fs-2"></i></div>
                    @endif
                </div>
                <div class="p-3">
                    <div class="product-category mb-1">
                        @if(is_object($product->category)) {{ $product->category->name ?? 'Umum' }} @else Umum @endif
                    </div>
                    <h6 class="fw-bold text-dark text-truncate mb-1">{{ $product->name ?? $product->title }}</h6>
                    <div class="product-price">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                </div>
            </a>
        </div>
        @endforeach
    </div>
    @else
    <div class="clay-card text-center py-5">
        <i class="bi bi-inbox fs-1 text-muted opacity-50"></i>
        <h6 class="mt-3" style="color: var(--clay-text);">Toko ini belum memiliki produk</h6>
    </div>
    @endif
</div>

{{-- ═══ BOTTOM NAVIGATION MOBILE ═══ --}}
<nav class="mobile-bottom-nav d-md-none">
    <a href="{{ route('home') }}" class="bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}"><i class="bi bi-house-fill"></i><span>Beranda</span></a>
    <a href="{{ route('cart.index') }}" class="bottom-nav-item {{ request()->routeIs('cart.index') ? 'active' : '' }} position-relative">
        <i class="bi bi-cart-fill"></i><span>Keranjang</span>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count-badge" style="font-size: 0.6rem;">{{ count(session()->get('cart', [])) }}</span>
    </a>
    <a href="{{ route('chats.index') }}" class="bottom-nav-item {{ request()->routeIs('chats.*') ? 'active' : '' }}"><i class="bi bi-chat-dots-fill"></i><span>Pesan</span></a>
    <a href="{{ route('dashboard') }}" class="bottom-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-person-fill"></i><span>Akun</span></a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>