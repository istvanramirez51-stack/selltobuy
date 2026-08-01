<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Keranjang Belanja — selltobuy</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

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

        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-body);
            color: var(--clay-text);
            min-height: 100vh;
            margin: 0;
            padding-bottom: 90px; /* Ruang untuk bottom nav melayang */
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

        /* ── ITEM KERANJANG ─────────────────────── */
        .cart-item-card {
            background: var(--bg-body);
            border-radius: 16px;
            padding: 1rem;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            margin-bottom: 1rem;
        }
        .product-img {
            width: 70px; height: 70px; border-radius: 12px; object-fit: cover;
            background: var(--clay-surface);
            box-shadow: 4px 4px 8px var(--clay-shadow-dark), -4px -4px 8px var(--clay-shadow-light);
            flex-shrink: 0;
        }
        .product-name { font-weight: 700; color: var(--clay-text); text-decoration: none; font-size: 0.95rem; }
        .product-name:hover { color: var(--brand-cyan); }
        .store-name { font-size: 0.75rem; color: var(--clay-text-muted); }
        
        .price-text { font-weight: 800; color: var(--clay-text); }

        .qty-input {
            width: 50px; text-align: center; border: none;
            background: var(--clay-surface);
            border-radius: 8px;
            box-shadow: inset 2px 2px 4px var(--clay-shadow-dark), inset -2px -2px 4px var(--clay-shadow-light);
            padding: 0.3rem; font-weight: 700; color: var(--clay-text);
        }
        .qty-input:focus { outline: none; }

        .btn-remove {
            color: #ef4444; background: var(--clay-surface);
            border: none; border-radius: 8px;
            box-shadow: 3px 3px 6px var(--clay-shadow-dark), -3px -3px 6px var(--clay-shadow-light);
            width: 32px; height: 32px; display: flex; align-items: center; justify-content: center;
            cursor: pointer; transition: all 0.2s;
        }
        .btn-remove:hover { color: #fff; background: #ef4444; box-shadow: none; }

        /* ── RINGKASAN BELANJA ──────────────────── */
        .summary-card {
            background: var(--clay-surface);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light);
            position: sticky; top: 100px;
        }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 0.75rem; font-size: 0.9rem; color: var(--clay-text-muted); }
        .summary-total { font-size: 1.5rem; font-weight: 800; color: var(--clay-text); border-top: 1px solid #e2e8f0; padding-top: 1rem; margin-top: 1rem; }

        .btn-clay-cyan {
            background: var(--brand-cyan); color: #fff;
            font-weight: 700; border: none;
            padding: 0.85rem; border-radius: 16px;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
            transition: all 0.2s; text-decoration: none; display: block; text-align: center;
        }
        .btn-clay-cyan:hover { background: #0284c7; color: #fff; transform: translateY(-2px); }
        
        .btn-clay-outline {
            background: var(--bg-body); color: var(--clay-text);
            font-weight: 600; text-decoration: none;
            padding: 0.75rem; border-radius: 16px; border: none;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            display: block; text-align: center;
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
    <div class="d-flex align-items-center gap-2 mb-4" data-aos="fade-up" style="border-left: 6px solid var(--brand-cyan); padding-left: 0.75rem;">
        <h3 class="fw-bold m-0" style="color: var(--clay-text);">Keranjang Belanja</h3>
        @if(count($cart) > 0)
            <span class="badge bg-info text-dark rounded-pill">{{ count($cart) }} Item</span>
        @endif
    </div>

    @if(session('success'))
    <div class="alert alert-success border-0 rounded-4 mb-4" style="background: #d1fae5; color: #059669;">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
    @endif

    @if(count($cart) > 0)
    <div class="row g-4">
        
        {{-- ── LIST KERANJANG ── --}}
        <div class="col-lg-8" data-aos="fade-up">
            <div class="clay-card">
                @foreach($cart as $id => $item)
                <div class="cart-item-card d-flex align-items-center gap-3 flex-wrap flex-md-nowrap">
                    @if(!empty($item['image']))
                        <img src="{{ asset('storage/' . $item['image']) }}" class="product-img" alt="{{ $item['name'] }}">
                    @else
                        <div class="product-img d-flex align-items-center justify-content-center text-muted">
                            <i class="bi bi-image fs-4"></i>
                        </div>
                    @endif
                    
                    <div class="flex-grow-1 order-2 order-md-1 w-100 w-md-auto">
                        <a href="#" class="product-name d-block text-truncate">{{ $item['name'] }}</a>
                        <span class="store-name"><i class="bi bi-shop"></i> {{ $item['store_name'] ?? 'Toko selltobuy' }}</span>
                        <div class="price-text mt-1 d-md-none">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</div>
                    </div>

                    <div class="d-flex align-items-center gap-2 order-3 order-md-2 ms-auto">
                        <input type="number" value="{{ $item['qty'] }}" min="1" class="form-control qty-input update-qty" data-id="{{ $id }}">
                        <span class="price-text d-none d-md-block">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                        <form action="{{ route('cart.destroy', $id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-remove" title="Hapus Barang"><i class="bi bi-trash-fill"></i></button>
                        </form>
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- ── RINGKASAN BELANJA ── --}}
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="summary-card">
                <h5 class="fw-bold mb-3" style="color: var(--clay-text);"><i class="bi bi-receipt me-2" style="color: var(--brand-cyan);"></i> Ringkasan Belanja</h5>
                
                <div class="summary-row">
                    <span>Subtotal ({{ count($cart) }} item)</span>
                    <span class="fw-bold" style="color: var(--clay-text);">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span>Biaya Pengiriman</span>
                    <span>Dihitung saat checkout</span>
                </div>
                
                <div class="summary-total d-flex justify-content-between align-items-center">
                    <span class="fs-6">Total Bayar</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <a href="{{ route('checkout.index') }}" class="btn btn-clay-cyan mt-4 mb-2">
                    <i class="bi bi-bag-check-fill me-1"></i> Checkout Sekarang
                </a>
                <a href="{{ route('home') }}" class="btn-clay-outline">
                    <i class="bi bi-arrow-left me-1"></i> Lanjutkan Belanja
                </a>
            </div>
        </div>

    </div>
    @else
        {{-- ── KERANJANG KOSONG ── --}}
        <div class="clay-card text-center py-5" data-aos="fade-up" style="box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light);">
            <i class="bi bi-cart-x" style="font-size: 4rem; color: var(--clay-text-muted);"></i>
            <h4 class="fw-bold mt-3" style="color: var(--clay-text);">Keranjang Anda Masih Kosong</h4>
            <p class="text-muted mb-4">Yuk, temukan barang menarik lainnya di katalog selltobuy!</p>
            <a href="{{ route('home') }}" class="btn btn-clay-cyan px-4 py-2 d-inline-block">
                <i class="bi bi-search me-1"></i> Mulai Belanja
            </a>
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
    <a href="{{ route('dashboard') }}" class="bottom-nav-item {{ request()->routeIs('buyer.dashboard') ? 'active' : '' }}"><i class="bi bi-person-fill"></i><span>Akun</span></a>
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        if (typeof AOS !== 'undefined') AOS.init({ once: true, duration: 500 });

        // Script AJAX untuk update qty otomatis
        document.querySelectorAll('.update-qty').forEach(input => {
            input.addEventListener('change', function() {
                let id = this.getAttribute('data-id');
                let qty = this.value;

                fetch('{{ route("cart.update") }}', {
                    method: 'PATCH',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({ id: id, qty: qty })
                })
                .then(response => response.json())
                .then(data => {
                    if(data.success) {
                        location.reload(); 
                    } else {
                        alert('Gagal memperbarui jumlah barang.');
                    }
                });
            });
        });
    });
</script>
</body>
</html>