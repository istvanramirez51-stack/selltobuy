<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Pesanan Saya — selltobuy</title>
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
            position: sticky;
            top: 0;
            z-index: 200;
            box-shadow: 0 4px 12px rgba(148,163,184,0.1);
        }
        .brand-logo { font-weight: 800; letter-spacing: -0.5px; font-size: 1.35rem; text-decoration: none; color: var(--clay-text); }
        .brand-logo span { color: var(--brand-cyan); }
        .nav-link-light { color: var(--clay-text-muted) !important; font-size: 0.875rem; font-weight: 600; text-decoration: none; transition: color 0.2s; }
        .nav-link-light:hover { color: var(--brand-cyan) !important; }

        /* ── CLAY CARD ──────────────────────────── */
        .order-card {
            background: var(--clay-surface);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light);
            margin-bottom: 1.5rem;
            border: none;
        }

        .status-badge { padding: 0.4rem 1rem; border-radius: 50rem; font-size: 0.75rem; font-weight: 700; box-shadow: inset 2px 2px 4px rgba(0,0,0,0.05); }
        .status-pending { background: #fef3c7; color: #d97706; }
        .status-paid { background: #dbeafe; color: #2563eb; }
        .status-processed { background: #dbeafe; color: #2563eb; }
        .status-shipped { background: #d1fae5; color: #059669; }
        .status-completed { background: #f3f4f6; color: #4b5563; }
        .status-cancelled { background: #fee2e2; color: #dc2626; }

        .resi-box {
            background: #f0fdf4;
            border-radius: 16px;
            padding: 1rem;
            margin-top: 1rem;
            box-shadow: inset 3px 3px 6px rgba(148,163,184,0.2), inset -3px -3px 6px var(--clay-shadow-light);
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
    <h3 class="fw-bold mb-4" style="color: var(--clay-text);">Riwayat Pesanan Saya</h3>

    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 mb-4" style="background: #d1fae5; color: #059669;">{{ session('success') }}</div>
    @endif

    @foreach($orders as $order)
    <div class="order-card">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
                <span class="text-muted small">No. Pesanan: <strong style="color: var(--clay-text);">#{{ $order->id }}</strong></span><br>
                <span class="text-muted small">{{ $order->created_at->format('d M Y, H:i') }}</span>
            </div>
            <span class="status-badge status-{{ $order->status }}">
                {{ ucfirst($order->status) }}
            </span>
        </div>

        @foreach($order->items as $item)
        <div class="d-flex align-items-center gap-3 mb-2">
            <div style="width:50px; height:50px; background:var(--bg-body); border-radius:12px; display:flex; align-items:center; justify-content:center; box-shadow: inset 2px 2px 4px var(--clay-shadow-dark);">
                <i class="bi bi-box text-muted"></i>
            </div>
            <div class="flex-grow-1">
                <div class="fw-semibold" style="color: var(--clay-text);">{{ $item->product_name }}</div>
                <small class="text-muted">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</small>
            </div>
            <div class="fw-bold" style="color: var(--clay-text);">Rp {{ number_format($item->qty * $item->price, 0, ',', '.') }}</div>
        </div>
        @endforeach

        @if($order->status == 'shipped' || $order->tracking_number)
        <div class="resi-box d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <span class="text-success fw-bold small"><i class="bi bi-truck me-1"></i> No. Resi Pengiriman:</span><br>
                <span class="fw-bold text-dark fs-5">{{ $order->tracking_number }}</span>
            </div>
            <a href="https://www.google.com/search?q={{ $order->tracking_number }}" target="_blank" class="btn btn-sm fw-semibold" style="background: var(--bg-body); color: var(--brand-blue); border-radius: 10px; box-shadow: 4px 4px 8px var(--clay-shadow-dark), -4px -4px 8px var(--clay-shadow-light);">
                Lacak Paket
            </a>
        </div>
        @elseif($order->status == 'processed')
        <div class="resi-box text-center" style="background:#eff6ff; color: #2563eb;">
            <span class="fw-semibold small"><i class="bi bi-hourglass-split me-1"></i> Pesanan sedang dikemas, menunggu nomor resi dari penjual.</span>
        </div>
        @endif

        <hr class="my-3" style="border-color: #e2e8f0;">
        <div class="d-flex justify-content-end align-items-center">
            <span class="me-2 text-muted">Total Pesanan:</span>
            <span class="fw-bold fs-5" style="color: var(--brand-cyan);">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>

        {{-- TOMBAH INI: Tombol Batalkan jika status pending/paid --}}
        @if(in_array($order->status, ['pending', 'paid']))
        <div class="mt-3 text-end">
            <form action="{{ route('buyer.cancelOrder', $order->id) }}" method="POST" onsubmit="return confirm('Yakin batalkan pesanan ini? Stok akan dikembalikan.');">
                @csrf
                <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                    <i class="bi bi-x-circle me-1"></i> Batalkan Pesanan
                </button>
            </form>
        </div>
        @endif
    </div>
    @endforeach

    @if($orders->count() == 0)
    <div class="text-center py-5 order-card" style="box-shadow: none; background: transparent;">
        <i class="bi bi-bag fs-1 text-muted"></i>
        <h5 class="mt-3" style="color: var(--clay-text);">Anda belum memiliki pesanan</h5>
        <a href="{{ route('home') }}" class="btn text-white mt-3 px-4 py-2" style="background: var(--brand-cyan); border-radius: 12px; box-shadow: 4px 4px 8px rgba(14,165,233,0.3);">Mulai Belanja</a>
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
    <a href="{{ route('chats.index') }}" class="bottom-nav-item {{ request()->routeIs('chats.index') ? 'active' : '' }}"><i class="bi bi-chat-dots-fill"></i><span>Pesan</span></a>
    @auth
    <a href="{{ route('dashboard') }}" class="bottom-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-person-fill"></i><span>Akun</span></a>
    @else
    <a href="{{ route('login') }}" class="bottom-nav-item"><i class="bi bi-box-arrow-in-right"></i><span>Masuk</span></a>
    @endauth
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>