<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Keranjang Belanja — selltobuy</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css">

    <style>
        :root {
            --brand-dark:  #0f172a;
            --brand-mid:   #1e293b;
            --brand-cyan:  #0ea5e9;
            --brand-blue:  #2563eb;
            --bg-body:     #f8fafc;
            --border:      #e2e8f0;
        }

        * { box-sizing: border-box; }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-body);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            margin: 0;
        }

        /* ── NAVBAR ─────────────────────────────── */
        .site-nav {
            background-color: var(--brand-dark);
            border-bottom: 1px solid rgba(255,255,255,0.06);
            position: sticky;
            top: 0;
            z-index: 200;
        }
        .brand-logo {
            font-weight: 800;
            letter-spacing: -0.5px;
            font-size: 1.35rem;
            text-decoration: none;
            color: #fff;
        }
        .brand-logo span { color: var(--brand-cyan); }
        .nav-link-light {
            color: #94a3b8;
            font-size: 0.875rem;
            font-weight: 500;
            text-decoration: none;
            transition: color 0.2s;
        }
        .nav-link-light:hover { color: #fff; }

        /* ── BREADCRUMB ──────────────────────────── */
        .breadcrumb-area {
            background: #fff;
            border-bottom: 1px solid var(--border);
            padding: 0.6rem 0;
        }
        .breadcrumb { margin: 0; font-size: 0.8rem; }
        .breadcrumb-item a { color: var(--brand-cyan); text-decoration: none; }
        .breadcrumb-item a:hover { text-decoration: underline; }
        .breadcrumb-item.active { color: #64748b; }

        /* ── CART PANEL ─────────────────────────── */
        .cart-panel {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 1.25rem;
            overflow: hidden;
        }

        .cart-table {
            margin: 0;
            vertical-align: middle;
        }
        .cart-table thead th {
            background: #f8fafc;
            border-bottom: 1px solid var(--border);
            padding: 1rem 1.25rem;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            color: #64748b;
            font-weight: 700;
        }
        .cart-table tbody td {
            padding: 1rem 1.25rem;
            border-bottom: 1px solid var(--border);
            color: var(--brand-dark);
            font-size: 0.9rem;
        }
        .cart-table tbody tr:last-child td {
            border-bottom: none;
        }

        .product-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        .product-img {
            width: 70px;
            height: 70px;
            border-radius: 0.75rem;
            object-fit: cover;
            border: 1px solid var(--border);
            flex-shrink: 0;
            background: #f1f5f9;
        }
        .product-img-placeholder {
            width: 70px;
            height: 70px;
            border-radius: 0.75rem;
            border: 1px solid var(--border);
            flex-shrink: 0;
            background: #f1f5f9;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #94a3b8;
        }
        .product-name {
            font-weight: 700;
            color: var(--brand-dark);
            text-decoration: none;
            display: block;
            margin-bottom: 0.25rem;
        }
        .product-name:hover { color: var(--brand-blue); }
        .product-seller {
            font-size: 0.75rem;
            color: #94a3b8;
        }

        .qty-input {
            width: 60px;
            text-align: center;
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            padding: 0.4rem;
            font-weight: 700;
            color: var(--brand-dark);
        }

        .price-text {
            font-weight: 800;
            color: var(--brand-blue);
        }

        .btn-remove {
            color: #ef4444;
            background: none;
            border: none;
            font-size: 1.1rem;
            padding: 0;
            cursor: pointer;
            transition: color 0.2s;
        }
        .btn-remove:hover { color: #dc2626; }

        /* ── SUMMARY CARD ───────────────────────── */
        .summary-card {
            background: #fff;
            border: 1px solid var(--border);
            border-radius: 1.25rem;
            padding: 1.5rem;
            position: sticky;
            top: 100px;
        }
        .summary-title {
            font-size: 1.1rem;
            font-weight: 800;
            color: var(--brand-dark);
            margin-bottom: 1.25rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 0.75rem;
            font-size: 0.9rem;
            color: #475569;
        }
        .summary-total {
            font-size: 1.5rem;
            font-weight: 800;
            color: var(--brand-blue);
            border-top: 1px solid var(--border);
            padding-top: 1rem;
            margin-top: 1rem;
        }
        .btn-checkout {
            background: var(--brand-cyan);
            color: var(--brand-dark);
            font-weight: 700;
            border: none;
            border-radius: 0.65rem;
            padding: 0.85rem;
            width: 100%;
            font-size: 1rem;
            transition: all 0.2s;
        }
        .btn-checkout:hover {
            background: #38bdf8;
            transform: translateY(-1px);
        }

        .empty-state {
            text-align: center;
            padding: 4rem 1rem;
            background: #fff;
            border-radius: 1.25rem;
            border: 1px solid var(--border);
        }
        .empty-state i {
            font-size: 4rem;
            color: #e2e8f0;
            margin-bottom: 1rem;
        }

        /* ── FOOTER ──────────────────────────────── */
        .site-footer {
            background-color: var(--brand-dark);
            color: #94a3b8;
            margin-top: auto;
        }
        .footer-brand { font-weight: 800; font-size: 1.3rem; color: #fff; letter-spacing: -0.5px; }
        .footer-brand span { color: var(--brand-cyan); }
        .footer-heading {
            color: #fff;
            font-weight: 700;
            font-size: 0.85rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 1rem;
        }
        .footer-link {
            display: block;
            color: #94a3b8;
            text-decoration: none;
            font-size: 0.875rem;
            margin-bottom: 0.5rem;
            transition: color 0.2s;
        }
        .footer-link:hover { color: var(--brand-cyan); }
        .footer-divider { border-color: rgba(255,255,255,0.08); }
        .footer-bottom { font-size: 0.8rem; color: #475569; }
        .social-btn {
            width: 36px; height: 36px;
            border-radius: 50%;
            background: rgba(255,255,255,0.06);
            border: 1px solid rgba(255,255,255,0.1);
            color: #94a3b8;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            text-decoration: none;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .social-btn:hover {
            background: var(--brand-cyan);
            border-color: var(--brand-cyan);
            color: var(--brand-dark);
        }

        /* ── RESPONSIVE (MOBILE) ──────────────────── */
        @media (max-width: 768px) {
            .cart-table thead { display: none; } /* Sembunyikan header tabel di HP */
            .cart-table, .cart-table tbody, .cart-table tr, .cart-table td { 
                display: block; 
                width: 100%; 
            }
            .cart-table tbody tr {
                border-bottom: 1px solid var(--border);
                padding: 1rem;
                display: flex;
                flex-wrap: wrap;
                align-items: center;
            }
            .cart-table tbody tr:last-child {
                border-bottom: none;
            }
            .cart-table td {
                border: none;
                padding: 0.5rem 0;
                display: flex;
                justify-content: space-between;
                align-items: center;
                width: 100%;
            }
            /* Kolom Produk menampilkan gambar dan nama di kiri */
            .cart-table td.col-product {
                width: 100%;
                margin-bottom: 0.5rem;
            }
            /* Kolom Harga disembunyikan di HP karena sudah ada di subtotal */
            .cart-table td.col-price { display: none; }
            /* Kolom Subtotal memenuhi lebar */
            .cart-table td.col-subtotal {
                font-size: 1.1rem;
                border-top: 1px dashed var(--border);
                padding-top: 1rem;
            }
            .summary-card {
                position: static;
                margin-top: 1.5rem;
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
                <a href="{{ route('dashboard') }}"
                   class="btn btn-sm rounded-pill fw-semibold px-3"
                   style="background:rgba(14,165,233,0.15); border:1px solid rgba(14,165,233,0.3); color:var(--brand-cyan);">
                    <i class="bi bi-speedometer2 me-1"></i>
                    <span class="d-none d-sm-inline">Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="btn btn-sm btn-outline-light rounded-pill px-3 fw-semibold">Masuk</a>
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
                <li class="breadcrumb-item active">Keranjang Belanja</li>
            </ol>
        </nav>
    </div>
</div>

{{-- ═══ MAIN ═══ --}}
<main class="container py-4 py-md-5 flex-grow-1">
    
    <div class="d-flex align-items-center gap-2 mb-4" data-aos="fade-up"
         style="border-left: 4px solid var(--brand-cyan); padding-left: 0.75rem;">
        <h4 class="fw-bold text-dark m-0">Keranjang Belanja</h4>
        @if(count($cart) > 0)
            <span class="badge rounded-pill text-dark fw-bold"
                  style="background:rgba(14,165,233,0.15); color:var(--brand-cyan) !important;">
                {{ count($cart) }} Item
            </span>
        @endif
    </div>

    @if(session('success'))
    <div class="alert alert-success rounded-3 mb-4 d-flex align-items-center" data-aos="fade-up">
        <i class="bi bi-check-circle-fill me-2 fs-5"></i>
        <span>{{ session('success') }}</span>
    </div>
    @endif

    @if(count($cart) > 0)
    <div class="row g-4">
        
        {{-- ── LIST KERANJANG ── --}}
        <div class="col-lg-8" data-aos="fade-up">
            <div class="cart-panel">
                <div class="table-responsive">
                    <table class="table cart-table">
                        <thead>
                            <tr>
                                <th style="width: 45%;">Produk</th>
                                <th style="width: 15%;">Harga</th>
                                <th style="width: 15%;">Jumlah</th>
                                <th style="width: 15%;">Subtotal</th>
                                <th style="width: 10%;"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($cart as $id => $item)
                            <tr>
                                <td class="col-product">
                                    <div class="product-info">
                                        @if(!empty($item['image']))
                                            <img src="{{ asset('storage/' . $item['image']) }}" class="product-img" alt="{{ $item['name'] }}">
                                        @else
                                            <div class="product-img-placeholder">
                                                <i class="bi bi-image"></i>
                                            </div>
                                        @endif
                                        <div>
                                            <a href="#" class="product-name">{{ $item['name'] }}</a>
                                            <span class="product-seller"><i class="bi bi-shop me-1"></i> Penjual</span>
                                        </div>
                                    </div>
                                </td>
                                <td class="col-price">
                                    <span class="price-text">Rp {{ number_format($item['price'], 0, ',', '.') }}</span>
                                </td>
                                <td class="col-qty">
                                    <input type="number" value="{{ $item['qty'] }}" min="1" 
                                           class="form-control qty-input update-qty" 
                                           data-id="{{ $id }}">
                                </td>
                                <td class="col-subtotal">
                                    <span class="price-text">Rp {{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                                </td>
                                <td class="col-action">
                                    <form action="{{ route('cart.destroy', $id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-remove" title="Hapus Barang">
                                            <i class="bi bi-trash-fill"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ── RINGKASAN BELANJA ── --}}
        <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
            <div class="summary-card">
                <h5 class="summary-title">
                    <i class="bi bi-receipt" style="color: var(--brand-cyan);"></i> Ringkasan Belanja
                </h5>
                
                <div class="summary-row">
                    <span>Subtotal ({{ count($cart) }} item)</span>
                    <span class="fw-bold text-dark">Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="summary-row">
                    <span>Biaya Pengiriman</span>
                    <span class="text-muted">Dihitung saat checkout</span>
                </div>
                
                <div class="summary-total d-flex justify-content-between align-items-center">
                    <span class="text-dark fs-6">Total Bayar</span>
                    <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                </div>

                <button class="btn btn-checkout mt-4">
                    <i class="bi bi-bag-check-fill me-2"></i> Checkout Sekarang
                </button>
                
                <a href="{{ route('home') }}" class="btn btn-outline-secondary w-100 mt-2 rounded-pill py-2">
                    <i class="bi bi-arrow-left me-1"></i> Lanjutkan Belanja
                </a>
            </div>
        </div>

    </div>
    @else
        {{-- ── KERANJANG KOSONG ── --}}
        <div class="empty-state" data-aos="fade-up">
            <i class="bi bi-cart-x"></i>
            <h5 class="fw-bold text-dark mb-2">Keranjang Anda Masih Kosong</h5>
            <p class="text-muted mb-4">Yuk, temukan barang menarik lainnya di katalog selltobuy!</p>
            <a href="{{ route('home') }}" class="btn btn-primary fw-bold rounded-pill px-4 py-2" 
               style="background: var(--brand-cyan); color: var(--brand-dark); border: none;">
                <i class="bi bi-search me-1"></i> Mulai Belanja
            </a>
        </div>
    @endif

</main>

{{-- ═══ FOOTER ═══ --}}
<footer class="site-footer pt-5 pb-3">
    <div class="container">
        <div class="row g-4 mb-4">
            <div class="col-lg-4 col-md-6">
                <div class="footer-brand mb-3">sell<span>tobuy</span></div>
                <p style="font-size:0.875rem; max-width:280px; line-height:1.6;">
                    Platform jual beli online untuk mahasiswa. Mudah, cepat, dan terpercaya langsung dari lingkungan kampus.
                </p>
                <div class="d-flex gap-2 mt-3">
                    <a href="#" class="social-btn"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="social-btn"><i class="bi bi-twitter-x"></i></a>
                    <a href="#" class="social-btn"><i class="bi bi-whatsapp"></i></a>
                    <a href="#" class="social-btn"><i class="bi bi-envelope"></i></a>
                </div>
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <div class="footer-heading">Platform</div>
                <a href="{{ route('home') }}" class="footer-link">Katalog Produk</a>
                <a href="{{ route('register') }}" class="footer-link">Daftar Seller</a>
                <a href="{{ route('login') }}" class="footer-link">Masuk Akun</a>
                @auth
                <a href="{{ route('dashboard') }}" class="footer-link">Dashboard</a>
                @endauth
            </div>
            <div class="col-lg-2 col-md-6 col-6">
                <div class="footer-heading">Layanan</div>
                <a href="#" class="footer-link">Cara Berjualan</a>
                <a href="#" class="footer-link">Cara Membeli</a>
                <a href="#" class="footer-link">Pesan Direct</a>
                <a href="#" class="footer-link">Checkout WA</a>
            </div>
            <div class="col-lg-4 col-md-6">
                <div class="footer-heading">Hubungi Kami</div>
                <div class="d-flex flex-column gap-2" style="font-size:0.875rem;">
                    <span><i class="bi bi-geo-alt me-2" style="color:var(--brand-cyan);"></i>Universitas HKBP Nommensen, Pematangsiantar</span>
                    <span><i class="bi bi-envelope me-2" style="color:var(--brand-cyan);"></i>selltobuy@kampus.id</span>
                    <span><i class="bi bi-whatsapp me-2" style="color:var(--brand-cyan);"></i>+62 812-xxxx-xxxx</span>
                </div>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center gap-2 footer-bottom">
            <span>&copy; {{ date('Y') }} selltobuy. All rights reserved.</span>
            <span>Dibuat dengan <i class="bi bi-heart-fill" style="color:var(--brand-cyan); font-size:0.7rem;"></i> untuk mahasiswa Indonesia</span>
        </div>
    </div>
</footer>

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

                // Ambil CSRF token dari meta tag (pastikan ada meta tag di head, jika tidak, gunakan yang ini)
                let token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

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
                })
                .catch(error => console.error('Error:', error));
            });
        });
    });
</script>
</body>
</html>