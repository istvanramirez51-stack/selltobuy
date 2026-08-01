<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Checkout — selltobuy</title>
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

        .panel-title {
            font-size: 1.1rem; font-weight: 800; color: var(--clay-text);
            margin-bottom: 1.25rem; display: flex; align-items: center; gap: 0.5rem;
            border-bottom: 1px solid #e2e8f0; padding-bottom: 1rem;
        }

        /* ── INPUT CLAY ─────────────────────────── */
        .input-group {
            background: var(--bg-body);
            border-radius: 16px;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            padding: 5px; border: none;
        }
        .input-group-text { background: transparent; border: none; color: var(--clay-text-muted); padding-left: 1rem; }
        .form-control, .form-select {
            background: transparent; border: none; box-shadow: none !important;
            padding: 0.75rem 0.5rem; color: var(--clay-text);
        }
        .form-control::placeholder { color: #cbd5e1; }
        .form-control:focus, .form-select:focus { outline: none; }
        
        .form-select {
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%2394a3b8' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e");
            background-repeat: no-repeat;
            background-position: right 1rem center;
            background-size: 16px 12px;
        }

        /* ── ITEM RINGKASAN ─────────────────────── */
        .cart-item {
            display: flex; gap: 1rem; padding-bottom: 1rem;
            border-bottom: 1px solid #e2e8f0; margin-bottom: 1rem;
        }
        .cart-item:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .cart-item img {
            width: 60px; height: 60px; border-radius: 12px; object-fit: cover;
            background: var(--bg-body);
            box-shadow: 4px 4px 8px var(--clay-shadow-dark), -4px -4px 8px var(--clay-shadow-light);
        }
        .cart-item .item-name { font-weight: 700; font-size: 0.85rem; color: var(--clay-text); margin-bottom: 0.25rem; }
        .cart-item .item-qty { font-size: 0.75rem; color: var(--clay-text-muted); }
        .cart-item .item-price { font-weight: 700; color: var(--clay-text); font-size: 0.85rem; }

        .summary-row { display: flex; justify-content: space-between; margin-bottom: 0.75rem; font-size: 0.9rem; color: var(--clay-text-muted); }
        .summary-total { font-size: 1.25rem; font-weight: 800; color: var(--clay-text); border-top: 1px solid #e2e8f0; padding-top: 1rem; margin-top: 1rem; }

        .btn-clay-cyan {
            background: var(--brand-cyan); color: #fff;
            font-weight: 700; border: none;
            padding: 0.85rem; border-radius: 16px;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
            transition: all 0.2s; text-decoration: none; display: block; text-align: center; width: 100%;
        }
        .btn-clay-cyan:hover { background: #0284c7; color: #fff; transform: translateY(-2px); }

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
            <a href="{{ route('cart.index') }}" class="nav-link-light">
                <i class="bi bi-arrow-left me-1"></i>
                <span class="d-none d-sm-inline">Kembali ke Keranjang</span>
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
    <div class="d-flex align-items-center gap-2 mb-4" data-aos="fade-up" style="border-left: 6px solid var(--brand-cyan); padding-left: 0.75rem;">
        <h3 class="fw-bold m-0" style="color: var(--clay-text);">Checkout</h3>
    </div>

    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="row g-4">
            
            {{-- ── KOLOM KIRI (FORM DATA) ── --}}
            <div class="col-lg-8" data-aos="fade-up">
                
                <div class="clay-card mb-4">
                    <h5 class="panel-title"><i class="bi bi-person-vcard" style="color: var(--brand-cyan);"></i> Data Penerima</h5>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-2" style="color: var(--clay-text-muted);">NAMA LENGKAP</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" name="name" class="form-control" value="{{ auth()->user()->name ?? '' }}" required autofocus>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-2" style="color: var(--clay-text-muted);">NOMOR WHATSAPP AKTIF</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                                <input type="text" name="phone" class="form-control" placeholder="0812xxxxxxx" required>
                            </div>
                        </div>
                        <div class="col-12">
                            <label class="form-label small fw-bold mb-2" style="color: var(--clay-text-muted);">ALAMAT LENGKAP</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                                <textarea name="address" class="form-control" rows="3" placeholder="Jl. Nama Jalan No. 123, RT/RW, Kelurahan..." required></textarea>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-2" style="color: var(--clay-text-muted);">KOTA / KABUPATEN</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                <input type="text" name="city" class="form-control" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-2" style="color: var(--clay-text-muted);">KODE POS</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-mailbox"></i></span>
                                <input type="text" name="postal_code" class="form-control" required>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="clay-card mb-4">
                    <h5 class="panel-title"><i class="bi bi-truck" style="color: var(--brand-cyan);"></i> Metode Pengiriman</h5>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-box-seam"></i></span>
                        <select name="courier" class="form-select" required>
                            <option value="">-- Pilih Kurir --</option>
                            <option value="JNE REG">JNE - Reguler (Estimasi 2-3 Hari)</option>
                            <option value="JNE YES">JNE - YES (Sampai Besok)</option>
                            <option value="JNT EZ">J&T - EZ (Estimasi 2-3 Hari)</option>
                            <option value="SiCepat HALU">SiCepat - Halu (Estimasi 1-2 Hari)</option>
                            <option value="GoSend Instant">GoSend - Instant (Same Day)</option>
                            <option value="Kurir Kampus">Kurir Kampus (Khusus dalam kota)</option>
                        </select>
                    </div>
                </div>

                <div class="clay-card">
                    <h5 class="panel-title"><i class="bi bi-credit-card-2-front" style="color: var(--brand-cyan);"></i> Metode Pembayaran</h5>
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-wallet2"></i></span>
                        <select name="payment" class="form-select" required>
                            <option value="">-- Pilih Pembayaran --</option>
                            <option value="Transfer BCA">Transfer Bank BCA</option>
                            <option value="Transfer Mandiri">Transfer Bank Mandiri</option>
                            <option value="Transfer BNI">Transfer Bank BNI</option>
                            <option value="DANA">DANA</option>
                            <option value="OVO">OVO</option>
                            <option value="GoPay">GoPay</option>
                            <option value="ShopeePay">ShopeePay</option>
                            <option value="COD (Bayar di Tempat)">COD (Bayar di Tempat)</option>
                        </select>
                    </div>
                </div>
            </div>

            {{-- ── KOLOM KANAN (RINGKASAN) ── --}}
            <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                <div class="clay-card" style="position: sticky; top: 100px;">
                    <h5 class="panel-title"><i class="bi bi-bag-check" style="color: var(--brand-cyan);"></i> Ringkasan Pesanan</h5>

                    @foreach($cart as $id => $item)
                    <div class="cart-item">
                        @if(!empty($item['image']))
                            <img src="{{ asset('storage/' . $item['image']) }}" alt="{{ $item['name'] }}">
                        @else
                            <div style="width:60px;height:60px;border-radius:12px;background:var(--bg-body);display:flex;align-items:center;justify-content:center;box-shadow: inset 3px 3px 6px var(--clay-shadow-dark);">
                                <i class="bi bi-image text-muted"></i>
                            </div>
                        @endif
                        <div class="flex-grow-1">
                            <div class="item-name text-truncate">{{ $item['name'] }}</div>
                            <div class="item-qty">{{ $item['qty'] }} x Rp {{ number_format($item['price'], 0, ',', '.') }}</div>
                        </div>
                        <div class="item-price">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</div>
                    </div>
                    @endforeach

                    <div class="summary-row mt-3">
                        <span>Subtotal</span>
                        <span class="fw-bold" style="color: var(--clay-text);">Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>
                    <div class="summary-row">
                        <span>Ongkos Kirim</span>
                        <span>Diproses via WA</span>
                    </div>
                    
                    <div class="summary-total d-flex justify-content-between align-items-center">
                        <span class="fs-6">Total Bayar</span>
                        <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    <div class="d-grid gap-2 mt-4 mb-2">
                        <button type="submit" formaction="{{ route('checkout.processDirect') }}" class="btn btn-clay-cyan">
                            <i class="bi bi-bag-check-fill me-2"></i> Buat Pesanan Langsung
                        </button>
                        <button type="submit" formaction="{{ route('checkout.process') }}" class="btn btn-clay-outline" style="background: #16a34a; color: #fff; box-shadow: 4px 4px 8px rgba(22, 163, 74, 0.3);">
                            <i class="bi bi-whatsapp me-2"></i> Checkout via WhatsApp
                        </button>
                    </div>
                    
                    <p class="text-center mt-2" style="font-size: 0.75rem; color: var(--clay-text-muted);">
                        Dengan checkout, Anda setuju dengan S&K selltobuy. Pesanan akan dicatat sistem, lalu Anda diarahkan ke WhatsApp Admin untuk konfirmasi pembayaran.
                    </p>
                </div>
            </div>
        </div>
    </form>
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
    });
</script>
</body>
</html>