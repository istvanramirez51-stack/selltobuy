<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- TAMBAHAN FAVICON SELLTOBUY --}}
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    
    <title>selltobuy — Jual Beli Mudah & Terpercaya</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    <style>
        :root {
            --brand-dark: #0f172a;
            --brand-mid: #1e293b;
            --brand-cyan: #0ea5e9;
            --brand-blue: #2563eb;
            --bg-body: #eef2f6; /* Background Clay lembut */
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
            display: flex;
            flex-direction: column;
            margin: 0;
            padding-bottom: 90px; /* Ruang lebih untuk bottom nav melayang */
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

        /* Claymorphism Search Bar */
        .search-form .form-control {
            background: var(--bg-body);
            border: 1px solid transparent;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            color: var(--clay-text);
            border-radius: 12px 0 0 12px;
            padding: 0.6rem 1.1rem;
            font-size: 0.9rem;
            height: 44px;
        }
        .search-form .form-control::placeholder { color: #94a3b8; }
        .search-form .form-control:focus { box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light); border-color: var(--brand-cyan); }
        .search-form .btn-search {
            background: var(--brand-cyan);
            border: none;
            color: #fff;
            font-weight: 700;
            border-radius: 0 12px 12px 0;
            padding: 0 1.4rem;
            height: 44px;
        }
        .search-form .btn-search:hover { background: #0284c7; }

        .nav-link-light { color: var(--clay-text-muted) !important; font-size: 0.875rem; font-weight: 600; text-decoration: none; transition: color 0.2s; }
        .nav-link-light:hover { color: var(--brand-cyan) !important; }

        /* ── HERO ────────────────────────────────── */
        .hero-section {
            background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand-mid) 55%, #1d3461 100%);
            padding: 4rem 0 3rem;
            position: relative;
            overflow: hidden;
            border-bottom-left-radius: 40px;
            border-bottom-right-radius: 40px;
        }
        .hero-badge { background: rgba(14,165,233,0.15); border: 1px solid rgba(14,165,233,0.3); color: var(--brand-cyan); font-size: 0.75rem; font-weight: 700; padding: 0.3rem 0.9rem; border-radius: 50rem; margin-bottom: 1rem; display: inline-block; }
        .hero-title { font-size: clamp(1.8rem, 4vw, 2.8rem); font-weight: 800; color: #fff; line-height: 1.2; letter-spacing: -0.5px; }
        .hero-title .highlight { color: var(--brand-cyan); }
        .hero-sub { color: #94a3b8; font-size: 1rem; max-width: 480px; }

        /* ── CLAY CARD (Kategori, Produk, dll) ──── */
        .clay-card {
            background: var(--clay-surface);
            border-radius: 24px;
            box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light);
            border: none;
        }

        .category-pill {
            display: inline-flex; align-items: center; gap: 0.4rem;
            padding: 0.6rem 1.2rem; border-radius: 50rem;
            font-size: 0.8rem; font-weight: 600;
            background: var(--clay-surface);
            box-shadow: 4px 4px 8px var(--clay-shadow-dark), -4px -4px 8px var(--clay-shadow-light);
            color: var(--clay-text-muted); text-decoration: none;
            transition: all 0.2s; border: none;
        }
        .category-pill:hover, .category-pill.active {
            background: var(--brand-cyan); color: #fff;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
        }

        /* ── PRODUCT CARD ────────────────────────── */
        .product-card {
            position: relative; 
            z-index: 1;         
            background: var(--clay-surface);
            border-radius: 20px;
            overflow: hidden;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
            box-shadow: 6px 6px 12px var(--clay-shadow-dark), -6px -6px 12px var(--clay-shadow-light);
            border: none;
            height: 100%;
        }
        
        /* Efek melayang HANYA berlaku untuk perangkat dengan mouse (Desktop) */
        @media (hover: hover) {
            .product-card:hover {
                transform: translateY(-5px);
                z-index: 10;
                box-shadow: 10px 10px 20px var(--clay-shadow-dark), -10px -10px 20px var(--clay-shadow-light);
            }
            .product-card:hover .product-img-wrap img { transform: scale(1.05); }
        }

        .product-img-wrap {
            height: 180px; background: #f1f5f9;
            display: flex; align-items: center; justify-content: center; overflow: hidden;
            position: relative; /* Tambahkan relative agar tombol wishlist bisa absolute */
        }
        .product-img-wrap img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s ease; }

        .product-category { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px; color: var(--brand-cyan); }
        .product-price { font-size: 1.1rem; font-weight: 800; color: var(--clay-text); }

        /* Tombol Wishlist */
        .btn-wishlist-position {
            position: absolute;
            top: 10px;
            right: 10px;
            background: rgba(255, 255, 255, 0.9);
            border: none;
            border-radius: 50%;
            width: 36px;
            height: 36px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ef4444;
            cursor: pointer;
            box-shadow: 0 2px 6px rgba(0,0,0,0.1);
            transition: all 0.2s;
            z-index: 10;
            touch-action: manipulation;
        }
        .btn-wishlist-position:hover {
            background: #fff;
            transform: scale(1.1);
        }
        .btn-wishlist-position.saved {
            background: #ef4444;
            color: #fff;
        }
        .btn-wishlist-position.saved i::before {
            content: "\F417"; /* Kode untuk heart-fill */
        }

        /* Bungkus Tombol agar tidak tertekan di HP */
        .product-actions {
            position: relative;
            z-index: 5;
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
        }

        /* Claymorphism Buttons */
        .btn-clay-outline {
            position: relative;
            z-index: 2;
            background: var(--bg-body);
            color: var(--clay-text);
            font-size: 0.8rem; font-weight: 600;
            padding: 0.5rem 1rem; border-radius: 12px;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            border: none; text-decoration: none;
            transition: all 0.2s; display: inline-flex; align-items: center; gap: 0.3rem;
            touch-action: manipulation; /* Hilangkan delay 300ms di HP */
        }
        .btn-clay-outline:hover { color: var(--brand-cyan); }

        .btn-clay-cyan {
            position: relative;
            z-index: 2;
            background: var(--brand-cyan); color: #fff;
            font-size: 0.8rem; font-weight: 600;
            padding: 0.5rem 1rem; border-radius: 12px;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
            border: none; transition: all 0.2s;
            display: inline-flex; align-items: center; justify-content: center; gap: 0.3rem;
            touch-action: manipulation; /* Hilangkan delay 300ms di HP */
        }
        .btn-clay-cyan:hover { background: #0284c7; color: #fff; transform: translateY(-1px); }

        /* ── SECTION LABEL ───────────────────────── */
        .section-label { display: flex; align-items: center; gap: 0.6rem; font-size: 1.2rem; font-weight: 800; color: var(--clay-text); }
        .section-label::before { content: ''; display: block; width: 6px; height: 1.2em; background: var(--brand-cyan); border-radius: 3px; }

        /* ── BOTTOM NAV MOBILE (Floating Clay) ──── */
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

        /* ── TOAST NOTIF ─────────────────────────── */
        .toast-notif {
            position: fixed; bottom: 90px; left: 50%; transform: translateX(-50%);
            background: var(--clay-surface); color: var(--clay-text);
            padding: 0.75rem 1.5rem; border-radius: 50rem;
            font-size: 0.85rem; font-weight: 600;
            box-shadow: 6px 6px 12px var(--clay-shadow-dark), -6px -6px 12px var(--clay-shadow-light);
            z-index: 9999; opacity: 0; transition: opacity 0.3s, bottom 0.3s; pointer-events: none;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .toast-notif.show { opacity: 1; bottom: 100px; }

        @media (min-width: 769px) { .mobile-bottom-nav { display: none !important; } body { padding-bottom: 0; } }
    </style>
</head>
<body>

{{-- ═══════════════ NAVBAR ═══════════════ --}}
<nav class="site-nav py-2">
    <div class="container-fluid px-4">
        <div class="d-none d-md-flex align-items-center gap-4">
            <a class="brand-logo flex-shrink-0" href="{{ route('home') }}">sell<span>tobuy</span></a>
            <form action="{{ route('home') }}" method="GET" class="search-form d-flex flex-grow-1">
                <input type="text" name="search" class="form-control" placeholder="Cari produk, kategori, seller..." value="{{ request('search') }}">
                <button class="btn btn-search" type="submit"><i class="bi bi-search me-1"></i> Cari</button>
            </form>
            <div class="d-flex align-items-center gap-3 flex-shrink-0">
                <a href="{{ route('home') }}" class="nav-link-light">Katalog</a>
                @auth
                    <a href="{{ route('cart.index') }}" class="nav-link-light position-relative">
                        <i class="bi bi-cart3 fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count-badge" style="font-size: 0.6rem;">{{ count(session()->get('cart', [])) }}</span>
                    </a>
                    <a href="{{ route('chats.index') }}" class="nav-link-light"><i class="bi bi-chat-dots me-1"></i>Pesan</a>
                    <a href="{{ route('dashboard') }}" class="btn btn-clay-cyan"><i class="bi bi-speedometer2 me-1"></i>Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="nav-link-light">Masuk</a>
                    <a href="{{ route('register') }}" class="btn btn-clay-cyan">Daftar</a>
                @endauth
            </div>
        </div>

        <div class="d-flex d-md-none align-items-center justify-content-between gap-2">
            <a class="brand-logo" href="{{ route('home') }}">sell<span>tobuy</span></a>
            <button class="btn btn-clay-outline" type="button" data-bs-toggle="collapse" data-bs-target="#mobileSearch"><i class="bi bi-search"></i></button>
        </div>

        <div class="collapse mt-2 d-md-none" id="mobileSearch">
            <form action="{{ route('home') }}" method="GET" class="search-form d-flex">
                <input type="text" name="search" class="form-control" placeholder="Cari produk..." value="{{ request('search') }}">
                <button class="btn btn-search" type="submit"><i class="bi bi-search"></i></button>
            </form>
        </div>
    </div>
</nav>

{{-- ═══════════════ HERO ═══════════════ --}}
<section class="hero-section">
    <div class="container position-relative" style="z-index:1;">
        <div class="row align-items-center g-4">
            <div class="col-lg-6" data-aos="fade-right" data-aos-duration="600">
                <div class="hero-badge">Platform Jual Beli Kampus</div>
                <h1 class="hero-title mb-3">Jual & Beli<br>Lebih <span class="highlight">Mudah</span>,<br>Lebih Cepat.</h1>
                <p class="hero-sub mb-4">Temukan produk favoritmu atau mulai berjualan di <strong class="text-white">selltobuy</strong> — marketplace mahasiswa yang terpercaya.</p>
                @guest
                <div class="d-flex gap-2 flex-wrap">
                    <a href="{{ route('register') }}" class="btn btn-clay-cyan" style="padding: 0.75rem 1.5rem; font-size: 1rem;">Mulai Berjualan</a>
                    <a href="#katalog" class="btn btn-outline-light rounded-pill px-4 py-2 fw-semibold">Lihat Katalog</a>
                </div>
                @endguest
            </div>
        </div>
    </div>
</section>

{{-- ═══════════════ MAIN CONTENT ═══════════════ --}}
<main class="container py-5 flex-grow-1">

    @if(isset($categories) && $categories->count() > 0)
    <div class="mb-4" data-aos="fade-up">
        <div class="d-flex gap-2 flex-wrap align-items-center">
            <a href="{{ route('home', array_filter(['search' => request('search')])) }}" class="category-pill {{ !request('category') ? 'active' : '' }}"><i class="bi bi-grid-3x3-gap"></i> Semua</a>
            @foreach($categories as $cat)
            <a href="{{ route('home', array_filter(['category' => $cat->slug, 'search' => request('search')])) }}" class="category-pill {{ request('category') == $cat->slug ? 'active' : '' }}">{{ $cat->name }}</a>
            @endforeach
        </div>
    </div>
    @endif

    <section id="katalog">
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-2" data-aos="fade-up">
            <div class="section-label">Katalog Produk</div>
            
            <div class="d-flex align-items-center gap-2">
                {{-- Dropdown Sortir --}}
                <form action="{{ route('home') }}" method="GET" id="sortForm" class="d-flex align-items-center gap-2">
                    @if(request('search')) <input type="hidden" name="search" value="{{ request('search') }}"> @endif
                    @if(request('category')) <input type="hidden" name="category" value="{{ request('category') }}"> @endif
                    
                    <select name="sort" onchange="this.form.submit()" class="form-select form-select-sm" style="width: auto; background: var(--bg-body); border: 1px solid transparent; box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light); border-radius: 12px; padding: 0.5rem 1rem; font-weight: 600; color: var(--clay-text);">
                        <option value="newest" {{ request('sort') == 'newest' ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Harga Termurah</option>
                        <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Harga Termahal</option>
                    </select>
                </form>

                @if(request('search') || request('category') || request('sort'))
                <a href="{{ route('home') }}" class="btn btn-clay-outline"><i class="bi bi-x me-1"></i> Reset</a>
                @endif
            </div>
        </div>

        <div class="row g-3 g-md-4">
            @forelse($products as $product)
            <div class="col-6 col-md-4 col-lg-3" data-aos="fade-up" data-aos-duration="400" data-aos-delay="{{ ($loop->index % 4) * 60 }}">
                <div class="product-card">
                    <div class="product-img-wrap">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name ?? $product->title }}">
                        @else
                            <div class="text-center text-muted"><i class="bi bi-image fs-2 d-block mb-1"></i><span style="font-size:0.75rem;">Tidak Ada Gambar</span></div>
                        @endif

                        {{-- TOMBOL WISHLIST --}}
                        @auth
                        <button type="button" 
                                class="btn-wishlist-position btn-add-wishlist" 
                                data-id="{{ $product->id }}">
                            <i class="bi bi-heart"></i>
                        </button>
                        @endauth
                    </div>
                    <div class="p-3 d-flex flex-column">
                        <div class="product-category mb-1">
                            @if(is_object($product->category)) {{ $product->category->name ?? 'Umum' }} @elseif(is_string($product->category)) {{ $product->category }} @else Umum @endif
                        </div>
                        <h6 class="fw-bold text-dark text-truncate mb-1" style="font-size:0.95rem;">{{ $product->name ?? $product->title }}</h6>
                        <div class="product-price mb-3">Rp {{ number_format($product->price, 0, ',', '.') }}</div>
                        
                        <div class="product-actions mt-auto">
                            <a href="{{ route('products.show', $product->slug) }}" class="btn-clay-outline flex-grow-1 text-center" style="min-width: 0;">
                                <i class="bi bi-eye me-1"></i> Detail
                            </a>
                            @auth
                            <button type="button" class="btn-clay-cyan btn-add-cart flex-shrink-0" data-id="{{ $product->id }}">
                                <i class="bi bi-cart-plus"></i>
                            </button>
                            @else
                            <a href="{{ route('login') }}" class="btn-clay-cyan flex-shrink-0">
                                <i class="bi bi-box-arrow-in-right"></i>
                            </a>
                            @endauth
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="col-12 py-5 text-center text-muted" data-aos="fade-up">
                <i class="bi bi-inbox fs-1 d-block mb-3 opacity-40"></i>
                <h6 class="fw-bold">Produk tidak ditemukan</h6>
            </div>
            @endforelse
        </div>

        @if(isset($products) && $products instanceof \Illuminate\Pagination\LengthAwarePaginator && $products->hasPages())
        <div class="d-flex justify-content-center mt-5" data-aos="fade-up">
            {{ $products->appends(request()->query())->links('pagination::bootstrap-5') }}
        </div>
        @endif
    </section>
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

<div class="toast-notif" id="cartToast"><i class="bi bi-check-circle-fill text-success"></i> <span class="toast-msg">Berhasil ditambahkan</span></div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        if (typeof AOS !== 'undefined') AOS.init({ once: true, duration: 500 });
        const toast = document.getElementById('cartToast');
        
        // Script Keranjang
        document.querySelectorAll('.btn-add-cart').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-id');
                fetch('{{ route("cart.store") }}', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'), 'X-Requested-With': 'XMLHttpRequest' },
                    body: JSON.stringify({ id: productId, qty: 1 })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        toast.querySelector('.toast-msg').innerText = data.success;
                        toast.classList.add('show');
                        setTimeout(() => { toast.classList.remove('show'); }, 2000);
                        document.querySelectorAll('.cart-count-badge').forEach(badge => { badge.innerText = data.cartCount; });
                    }
                });
            });
        });

        // Script Wishlist
        document.querySelectorAll('.btn-add-wishlist').forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const productId = this.getAttribute('data-id');
                
                fetch('{{ route("wishlist.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ product_id: productId })
                })
                .then(res => res.json())
                .then(data => {
                    if(data.success) {
                        this.classList.toggle('saved');
                        toast.querySelector('.toast-msg').innerText = data.success;
                        toast.classList.add('show');
                        setTimeout(() => { toast.classList.remove('show'); }, 2000);
                    }
                });
            });
        });
    });
</script>
</body>
</html>