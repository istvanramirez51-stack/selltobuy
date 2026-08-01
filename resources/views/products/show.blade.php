<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $product->name ?? $product->title }} — selltobuy</title>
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
            padding-bottom: 130px;
        }

        /* ── NAVBAR ─────────────────────────────── */
        .site-nav {
            background-color: var(--clay-surface);
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 100;
            box-shadow: 0 4px 12px rgba(148,163,184,0.1);
            /* FIX NAVBAR: Buat stacking context sendiri */
            isolation: isolate;
        }

        .site-nav .container {
            position: relative;
            z-index: 101;
        }

        .brand-logo {
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 1.35rem;
            text-decoration: none;
            color: var(--clay-text);
            position: relative;
            z-index: 102;
            /* FIX: Pastikan bisa diklik */
            pointer-events: auto;
        }

        .brand-logo span { color: var(--brand-cyan); }

        /* FIX CART: Paling penting - nav-link-light untuk icon keranjang */
        .nav-link-light {
            color: var(--clay-text-muted) !important;
            font-size: 0.875rem;
            font-weight: 600;
            text-decoration: none;
            transition: color 0.2s;
            position: relative;
            z-index: 102;
            /* FIX: Pointer events HARUS auto */
            pointer-events: auto !important;
            /* FIX: Display block untuk area klik lebih besar */
            display: inline-flex;
            align-items: center;
            justify-content: center;
            min-width: 44px;
            min-height: 44px;
            border-radius: 8px;
            /* FIX: Tap highlight untuk mobile */
            -webkit-tap-highlight-color: rgba(14, 165, 233, 0.1);
            /* FIX: Kursor pointer */
            cursor: pointer;
        }

        .nav-link-light:hover {
            color: var(--brand-cyan) !important;
            background-color: rgba(14, 165, 233, 0.05);
        }

        .nav-link-light:active {
            transform: scale(0.95);
        }

        /* FIX BADGE: Jangan biarkan badge blok klik ke link parent */
        .cart-count-badge {
            pointer-events: none !important;
            /* FIX: Badge tetap di atas icon tapi tidak blok event */
            z-index: 103;
        }

        /* ── BREADCRUMB ──────────────────────────── */
        .breadcrumb-area { background: var(--bg-body); padding: 1rem 0; }
        .breadcrumb { margin: 0; font-size: 0.8rem; }
        .breadcrumb-item a { color: var(--brand-cyan); text-decoration: none; }
        .breadcrumb-item.active { color: var(--clay-text-muted); }

        /* ── CLAY CARD ──────────────────────────── */
        .clay-card {
            position: relative;
            z-index: 10;
            background: var(--clay-surface);
            border-radius: 24px;
            padding: 1.5rem;
            box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light);
            border: none;
        }

        .img-panel {
            background: var(--clay-surface);
            border-radius: 24px;
            overflow: hidden;
            position: relative;
            z-index: 1;
            box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light);
        }
        .img-main { width: 100%; aspect-ratio: 4/3; object-fit: cover; display: block; }
        .img-placeholder { width: 100%; aspect-ratio: 4/3; background: var(--bg-body); display: flex; flex-direction: column; align-items: center; justify-content: center; color: var(--clay-text-muted); }

        .category-tag {
            display: inline-block; background: rgba(14,165,233,0.1); color: var(--brand-cyan);
            font-size: 0.72rem; font-weight: 700; text-transform: uppercase; letter-spacing: 0.5px;
            padding: 0.3rem 0.85rem; border-radius: 50rem; margin-bottom: 0.75rem;
        }

        .product-title { font-size: clamp(1.4rem, 3vw, 2rem); font-weight: 800; color: var(--clay-text); line-height: 1.25; letter-spacing: -0.3px; }
        .product-price { font-size: 1.75rem; font-weight: 800; color: var(--clay-text); letter-spacing: -0.5px; }

        .seller-card {
            background: var(--bg-body);
            border-radius: 16px;
            padding: 1rem 1.25rem;
            display: flex; align-items: center; gap: 0.85rem;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
        }
        .seller-avatar {
            width: 44px; height: 44px; border-radius: 50%;
            background: var(--clay-surface);
            box-shadow: 4px 4px 8px var(--clay-shadow-dark), -4px -4px 8px var(--clay-shadow-light);
            display: flex; align-items: center; justify-content: center;
            color: var(--brand-cyan); font-size: 1.1rem; flex-shrink: 0;
        }

        .stock-badge { display: inline-flex; align-items: center; gap: 0.35rem; font-size: 0.8rem; font-weight: 600; padding: 0.3rem 0.85rem; border-radius: 50rem; }
        .stock-badge.available { background: #d1fae5; color: #059669; }
        .stock-badge.empty { background: #fee2e2; color: #dc2626; }

        /* ── INPUT & BUTTONS ────────────────────── */
        .qty-input {
            width: 60px; text-align: center; border: none;
            background: var(--bg-body);
            border-radius: 12px;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            padding: 0.6rem; font-weight: 700; color: var(--clay-text);
            position: relative; z-index: 50;
        }
        .qty-input:focus { outline: none; }

        .btn-clay-cyan {
            position: relative; z-index: 50;
            background: var(--brand-cyan); color: #fff;
            font-weight: 700; border: none;
            padding: 0.85rem 1.5rem; border-radius: 16px;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            touch-action: manipulation;
            cursor: pointer;
            pointer-events: auto;
            -webkit-tap-highlight-color: rgba(14, 165, 233, 0.2);
        }
        .btn-clay-cyan:hover, .btn-clay-cyan:active { background: #0284c7; color: #fff; transform: translateY(-2px); }

        .btn-clay-dark {
            position: relative; z-index: 50;
            background: var(--clay-text); color: #fff;
            font-weight: 700; border: none;
            padding: 0.85rem 1.5rem; border-radius: 16px;
            box-shadow: 4px 4px 8px rgba(51, 65, 85, 0.3);
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            touch-action: manipulation;
            cursor: pointer;
            pointer-events: auto;
            -webkit-tap-highlight-color: rgba(51, 65, 85, 0.2);
        }
        .btn-clay-dark:hover, .btn-clay-dark:active { background: #1e293b; color: #fff; transform: translateY(-2px); }

        .btn-clay-wa {
            position: relative; z-index: 50;
            background: #16a34a; color: #fff;
            font-weight: 700; border: none;
            padding: 0.85rem 1.5rem; border-radius: 16px;
            box-shadow: 4px 4px 8px rgba(22, 163, 74, 0.3);
            transition: all 0.2s;
            text-decoration: none;
            display: inline-flex; align-items: center; justify-content: center; gap: 0.5rem;
            touch-action: manipulation;
            cursor: pointer;
            pointer-events: auto;
            -webkit-tap-highlight-color: rgba(22, 163, 74, 0.2);
        }
        .btn-clay-wa:hover, .btn-clay-wa:active { background: #15803d; color: #fff; transform: translateY(-2px); }

        .btn-clay-outline {
            position: relative; z-index: 50;
            background: var(--bg-body); color: var(--clay-text);
            font-weight: 600; text-decoration: none;
            padding: 0.5rem 1rem; border-radius: 12px; border: none;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            display: inline-flex; align-items: center; gap: 0.3rem;
            touch-action: manipulation;
            cursor: pointer;
            pointer-events: auto;
            -webkit-tap-highlight-color: rgba(148, 163, 184, 0.2);
        }

        .cta-wrapper {
            position: relative;
            z-index: 50;
            isolation: isolate;
        }

        .desc-box {
            background: var(--bg-body);
            border-radius: 16px;
            padding: 1.25rem 1.5rem;
            white-space: pre-line;
            font-size: 0.9rem; color: #475569; line-height: 1.7;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
        }

        .star-filled { color: #f59e0b; }
        .star-empty  { color: #cbd5e1; }

        /* ── BOTTOM NAV MOBILE ──────────────────── */
        .mobile-bottom-nav {
            position: fixed;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
            width: calc(100% - 30px);
            max-width: 450px;
            background: var(--clay-surface);
            border-radius: 20px;
            box-shadow: 6px 6px 12px var(--clay-shadow-dark), -6px -6px 12px var(--clay-shadow-light);
            display: flex;
            justify-content: space-around;
            padding: 0.6rem 0.5rem;
            z-index: 40;
        }
        .bottom-nav-item {
            display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 0.2rem;
            color: var(--clay-text-muted); text-decoration: none;
            font-size: 0.65rem; font-weight: 700; flex-grow: 1; padding: 0.3rem;
            border-radius: 12px;
            position: relative; z-index: 40;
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
            z-index: 9999;
            opacity: 0; transition: opacity 0.3s, bottom 0.3s; pointer-events: none;
            display: flex; align-items: center; gap: 0.5rem;
        }
        .toast-notif.show { opacity: 1; bottom: 100px; }

        @media (min-width: 769px) {
            .mobile-bottom-nav { display: none !important; }
            body { padding-bottom: 0; }
        }

        @media (max-width: 768px) {
            .btn-clay-cyan,
            .btn-clay-dark,
            .btn-clay-wa,
            .btn-clay-outline {
                min-height: 52px;
                padding: 0.9rem 1.5rem;
            }

            .clay-card {
                overflow: visible;
            }

            .col-lg-7 {
                padding-bottom: 1rem;
            }
        }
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
                {{-- FIX CART: Wrapper div dengan z-index tinggi --}}
                <div style="position: relative; z-index: 102;">
                    <a href="{{ route('cart.index') }}" class="nav-link-light">
                        <i class="bi bi-cart3 fs-5"></i>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count-badge" style="font-size: 0.6rem; pointer-events: none;">
                            {{ count(session()->get('cart', [])) }}
                        </span>
                    </a>
                </div>
                <a href="{{ route('dashboard') }}" class="btn btn-sm fw-semibold px-3" style="background: var(--brand-cyan); color: #fff; border-radius: 12px; box-shadow: 4px 4px 8px rgba(14,165,233,0.3); position: relative; z-index: 102;">
                    <i class="bi bi-speedometer2 me-1"></i><span class="d-none d-sm-inline">Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">Masuk</a>
            @endauth
        </div>
    </div>
</nav>

{{-- ═══ BREADCRUMB ═══ --}}
<div class="breadcrumb-area">
    <div class="container">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ route('home') }}">Beranda</a></li>
                <li class="breadcrumb-item">
                    <a href="{{ route('home') }}">
                        {{ is_object($product->category) ? ($product->category->name ?? 'Produk') : ($product->category ?? 'Produk') }}
                    </a>
                </li>
                <li class="breadcrumb-item active text-truncate" style="max-width:200px;">
                    {{ $product->name ?? $product->title }}
                </li>
            </ol>
        </nav>
    </div>
</div>

{{-- ═══ MAIN ═══ --}}
<main class="container py-4 py-md-5 flex-grow-1">
    <div class="row g-4 align-items-start">

        {{-- ── IMAGE COL ── --}}
        <div class="col-lg-5" data-aos="fade-right" data-aos-duration="500">
            <div class="img-panel">
                @if(!empty($product->image))
                    <img src="{{ asset('storage/' . $product->image) }}" class="img-main" alt="{{ $product->name ?? $product->title }}">
                @else
                    <div class="img-placeholder">
                        <i class="bi bi-image fs-1 mb-2 opacity-30"></i>
                        <span style="font-size:0.8rem;">Tidak Ada Gambar</span>
                    </div>
                @endif
            </div>

            <div class="seller-card mt-3 d-lg-none">
                <div class="seller-avatar"><i class="bi bi-shop"></i></div>
                <div>
                    <div class="fw-bold" style="font-size: 0.9rem; color: var(--clay-text);">{{ $product->user->name ?? $product->seller->name ?? 'Penjual' }}</div>
                    <div style="font-size: 0.75rem; color: var(--clay-text-muted);">Seller selltobuy</div>
                </div>
            </div>
        </div>

        {{-- ── INFO COL ── --}}
        <div class="col-lg-7" data-aos="fade-left" data-aos-duration="500" data-aos-delay="80">
            <div class="clay-card">

                <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                    <span class="category-tag">
                        {{ is_object($product->category) ? ($product->category->name ?? 'Umum') : ($product->category ?? 'Umum') }}
                    </span>
                    @if(isset($product->stock))
                        @if($product->stock > 0)
                            <span class="stock-badge available"><i class="bi bi-check-circle-fill"></i> Stok {{ $product->stock }} tersedia</span>
                        @else
                            <span class="stock-badge empty"><i class="bi bi-x-circle-fill"></i> Habis</span>
                        @endif
                    @endif
                </div>

                <h1 class="product-title mb-3">{{ $product->name ?? $product->title }}</h1>

                <div class="product-price mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</div>

                @if(isset($avgRating) && $avgRating > 0)
                <div class="d-flex align-items-center gap-2 mb-3">
                    <div>
                        @for($i = 1; $i <= 5; $i++)
                            <i class="bi bi-star-fill {{ $i <= round($avgRating) ? 'star-filled' : 'star-empty' }}" style="font-size:0.85rem;"></i>
                        @endfor
                    </div>
                    <span class="fw-bold text-dark" style="font-size:0.875rem;">{{ number_format($avgRating, 1) }}</span>
                    <span class="text-muted" style="font-size:0.8rem;">({{ $product->reviews->count() ?? 0 }} ulasan)</span>
                </div>
                @endif

                <hr class="my-3" style="border-color: #e2e8f0;">

                <div class="seller-card mb-4 d-none d-lg-flex">
                    <div class="seller-avatar"><i class="bi bi-shop"></i></div>
                    <div>
                        <div class="fw-bold" style="font-size: 0.9rem; color: var(--clay-text);">{{ $product->user->name ?? $product->seller->name ?? 'Penjual' }}</div>
                        <div style="font-size: 0.75rem; color: var(--clay-text-muted);">
                            <i class="bi bi-patch-check-fill me-1" style="color:var(--brand-cyan);"></i> Seller Terverifikasi selltobuy
                        </div>
                    </div>
                </div>

                <div class="mb-4">
                    <div class="fw-bold mb-2" style="font-size:0.9rem; color: var(--clay-text);">
                        <i class="bi bi-card-text me-2" style="color: var(--brand-cyan);"></i>Deskripsi Produk
                    </div>
                    <div class="desc-box">{{ $product->description ?? 'Tidak ada deskripsi.' }}</div>
                </div>

                <hr class="my-3" style="border-color: #e2e8f0;">

                <div class="cta-wrapper">
                    <div class="fw-semibold mb-3" style="font-size:0.8rem; text-transform:uppercase; letter-spacing:0.5px; color: var(--clay-text-muted);">
                        Hubungi Penjual & Beli
                    </div>

                    @php
                        $productTitle   = $product->name ?? $product->title;
                        $priceFormatted = number_format($product->price, 0, ',', '.');
                        $rawPhone       = $product->user->phone
                                        ?? $product->user->whatsapp_number
                                        ?? $product->phone
                                        ?? $product->whatsapp_number
                                        ?? '';
                        $phone = preg_replace('/^0/', '62', preg_replace('/[^0-9]/', '', $rawPhone));
                        $waText = urlencode("Halo, saya tertarik dengan produk *{$productTitle}* seharga Rp {$priceFormatted} di selltobuy. Apakah masih tersedia?");
                    @endphp

                    @auth
                    <div class="d-flex flex-wrap gap-2 mb-3 align-items-center">
                        <input type="number" id="qty-input-detail" value="1" min="1" class="qty-input">
                        <button type="button" class="btn-clay-dark flex-grow-1 btn-add-cart-detail" data-id="{{ $product->id }}">
                            <i class="bi bi-cart-plus"></i> Tambah ke Keranjang
                        </button>
                    </div>
                    @endauth

                    <div class="d-flex flex-wrap gap-2">
                        @if(!empty($phone))
                            <a href="https://wa.me/{{ $phone }}?text={{ $waText }}" target="_blank" class="btn-clay-wa flex-grow-1">
                                <i class="bi bi-whatsapp"></i> Beli via WhatsApp
                            </a>
                        @else
                            <button class="btn-clay-wa flex-grow-1" style="opacity:0.45; cursor:not-allowed;" disabled>
                                <i class="bi bi-whatsapp"></i> WA Tidak Tersedia
                            </button>
                        @endif

                        @if(isset($product->user_id) && auth()->check() && $product->user_id != auth()->id())
                            <a href="{{ route('chats.show', $product->user_id) }}" class="btn-clay-cyan flex-grow-1">
                                <i class="bi bi-chat-dots-fill"></i> Chat Penjual
                            </a>
                        @elseif(!auth()->check())
                            <a href="{{ route('login') }}" class="btn-clay-outline flex-grow-1 text-center py-3">
                                <i class="bi bi-box-arrow-in-right"></i> Login untuk Chat
                            </a>
                        @endif
                    </div>

                    @auth
                    <div class="d-flex flex-wrap gap-2 mt-3">
                        <button type="button" class="btn-clay-outline flex-grow-1 text-danger" data-bs-toggle="modal" data-bs-target="#reportModal" style="padding: 0.75rem 1.5rem;">
                            <i class="bi bi-flag"></i> Laporkan Produk
                        </button>
                    </div>
                    @endauth

                </div>

            </div>
        </div>
    </div>

    @if(isset($product->reviews) && $product->reviews->count() > 0)
    <section class="mt-5" data-aos="fade-up">
        <div class="d-flex align-items-center gap-2 mb-4" style="border-left: 6px solid var(--brand-cyan); padding-left: 0.75rem;">
            <h5 class="fw-bold m-0" style="color: var(--clay-text);">Ulasan Pembeli</h5>
            <span class="badge rounded-pill" style="background: rgba(14,165,233,0.15); color: var(--brand-cyan) !important;">{{ $product->reviews->count() }}</span>
        </div>

        <div class="row g-3">
            @foreach($product->reviews->take(6) as $review)
            <div class="col-md-6">
                <div class="clay-card">
                    <div class="d-flex align-items-center gap-2 mb-2">
                        <div style="width:36px;height:36px;border-radius:50%;background:var(--bg-body);display:flex;align-items:center;justify-content:center;color:var(--brand-cyan);font-weight:700;flex-shrink:0;box-shadow: inset 2px 2px 4px var(--clay-shadow-dark);">
                            {{ strtoupper(substr($review->user->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-semibold" style="font-size:0.875rem; color: var(--clay-text);">{{ $review->user->name ?? 'Anonim' }}</div>
                            <div>
                                @for($i = 1; $i <= 5; $i++)<i class="bi bi-star-fill {{ $i <= $review->rating ? 'star-filled' : 'star-empty' }}" style="font-size:0.7rem;"></i>@endfor
                            </div>
                        </div>
                        <small class="text-muted ms-auto" style="font-size:0.72rem;">{{ $review->created_at ? $review->created_at->diffForHumans() : '' }}</small>
                    </div>
                    <p class="mb-0" style="font-size:0.875rem; line-height:1.6; color: var(--clay-text-muted);">{{ $review->comment }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    @auth
    @if(isset($product->user_id) && $product->user_id != auth()->id())
    <section class="mt-4" data-aos="fade-up">
        <div class="d-flex align-items-center gap-2 mb-3" style="border-left: 6px solid var(--brand-cyan); padding-left: 0.75rem;">
            <h5 class="fw-bold m-0" style="color: var(--clay-text);">Tulis Ulasan</h5>
        </div>

        @if(session('success'))
        <div class="alert rounded-4 mb-3" style="background: #d1fae5; color: #059669;">
            <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        </div>
        @endif

        <div class="clay-card">
            <form action="{{ route('reviews.store', $product->id) }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="fw-bold small d-block mb-2" style="color: var(--clay-text-muted);">Rating</label>
                    <div class="d-flex gap-1" id="starRating">
                        @for($i = 1; $i <= 5; $i++)
                        <label style="cursor:pointer; font-size:1.5rem; color:#cbd5e1;" data-value="{{ $i }}" class="star-label">
                            <input type="radio" name="rating" value="{{ $i }}" style="display:none;" {{ old('rating') == $i ? 'checked' : '' }}>
                            <i class="bi bi-star-fill"></i>
                        </label>
                        @endfor
                    </div>
                    @error('rating')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <div class="mb-3">
                    <label class="fw-bold small mb-2 d-block" style="color: var(--clay-text-muted);">Komentar</label>
                    <div class="input-group" style="background: var(--bg-body); border-radius: 16px; box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light); padding: 5px;">
                        <textarea name="comment" rows="3" class="form-control" style="background: transparent; border: none; box-shadow: none !important; padding: 0.75rem 0.5rem; color: var(--clay-text);" placeholder="Ceritakan pengalamanmu dengan produk ini..." required>{{ old('comment') }}</textarea>
                    </div>
                    @error('comment')<small class="text-danger">{{ $message }}</small>@enderror
                </div>

                <button type="submit" class="btn btn-clay-cyan px-4 py-2"><i class="bi bi-send me-1"></i> Kirim Ulasan</button>
            </form>
        </div>
    </section>
    @endif
    @endauth

</main>

<nav class="mobile-bottom-nav d-md-none">
    <a href="{{ route('home') }}" class="bottom-nav-item {{ request()->routeIs('home') ? 'active' : '' }}"><i class="bi bi-house-fill"></i><span>Beranda</span></a>
    <a href="{{ route('cart.index') }}" class="bottom-nav-item {{ request()->routeIs('cart.index') ? 'active' : '' }} position-relative">
        <i class="bi bi-cart-fill"></i><span>Keranjang</span>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count-badge" style="font-size: 0.6rem;">{{ count(session()->get('cart', [])) }}</span>
    </a>
    <a href="{{ route('chats.index') }}" class="bottom-nav-item {{ request()->routeIs('chats.*') ? 'active' : '' }}"><i class="bi bi-chat-dots-fill"></i><span>Pesan</span></a>
    <a href="{{ route('dashboard') }}" class="bottom-nav-item {{ request()->routeIs('buyer.dashboard') ? 'active' : '' }}"><i class="bi bi-person-fill"></i><span>Akun</span></a>
</nav>

<div class="toast-notif" id="cartToast">
    <i class="bi bi-check-circle-fill text-success"></i>
    <span class="toast-msg">Berhasil ditambahkan</span>
</div>

<div class="modal fade" id="reportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form action="{{ route('reports.product', $product->id) }}" method="POST">
            @csrf
            <div class="modal-content" style="border-radius: 20px; border: none; box-shadow: 8px 8px 16px rgba(148,163,184,0.25);">
                <div class="modal-header border-0">
                    <h5 class="modal-title fw-bold"><i class="bi bi-flag-fill text-danger me-2"></i>Laporkan Produk</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted">Beri tahu admin mengapa produk ini melanggar aturan selltobuy.</p>
                    <select name="reason" class="form-select" style="background: #eef2f6; border: none; border-radius: 12px; padding: 0.75rem;" required>
                        <option value="">-- Pilih Alasan --</option>
                        <option value="Barang Dilarang (Narkoba/Senjata)">Barang Dilarang (Narkoba/Senjata)</option>
                        <option value="Penipuan/Scamming">Penipuan/Scamming</option>
                        <option value="Konten Tidak Pantas (Sara/Porno)">Konten Tidak Pantas (Sara/Porno)</option>
                        <option value="Produk Palsu/Falsu">Produk Palsu/Falsu</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
                <div class="modal-footer border-0">
                    <button type="button" class="btn btn-light" style="border-radius: 12px;" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-danger" style="border-radius: 12px; box-shadow: 4px 4px 8px rgba(239,68,68,0.3);">Kirim Laporan</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        if (typeof AOS !== 'undefined') AOS.init({ once: true, duration: 500 });

        const labels = document.querySelectorAll('.star-label');
        labels.forEach((label, idx) => {
            const input = label.querySelector('input');
            if (input && input.checked) highlightStars(idx);

            label.addEventListener('mouseenter', () => highlightStars(idx));
            label.addEventListener('mouseleave', () => {
                const checked = document.querySelector('.star-label input:checked');
                if (checked) {
                    const ci = [...labels].indexOf(checked.parentElement);
                    highlightStars(ci);
                } else {
                    labels.forEach(l => l.style.color = '#cbd5e1');
                }
            });
            label.addEventListener('click', () => {
                input.checked = true;
                highlightStars(idx);
            });
        });

        function highlightStars(activeIdx) {
            labels.forEach((l, i) => {
                l.style.color = i <= activeIdx ? '#f59e0b' : '#cbd5e1';
            });
        }

        const toast = document.getElementById('cartToast');
        const addCartBtn = document.querySelector('.btn-add-cart-detail');

        if (addCartBtn) {
            addCartBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                const productId = this.getAttribute('data-id');
                const qty = document.getElementById('qty-input-detail').value;

                fetch('{{ route("cart.store") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: JSON.stringify({ id: productId, qty: qty })
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        toast.querySelector('.toast-msg').innerText = data.success;
                        toast.classList.add('show');
                        setTimeout(() => { toast.classList.remove('show'); }, 2000);
                        document.querySelectorAll('.cart-count-badge').forEach(badge => {
                            badge.innerText = data.cartCount;
                        });
                    }
                })
                .catch(err => console.log(err));
            });

            addCartBtn.addEventListener('touchend', function(e) {
                e.preventDefault();
                this.click();
            }, { passive: false });
        }
    });
</script>
</body>
</html>