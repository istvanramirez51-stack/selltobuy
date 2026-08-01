<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Wishlist Saya — selltobuy</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        :root { --brand-dark: #0f172a; --brand-cyan: #0ea5e9; --bg-body: #eef2f6; --clay-surface: #ffffff; --clay-text: #334155; --clay-text-muted: #94a3b8; --clay-shadow-light: rgba(255, 255, 255, 0.95); --clay-shadow-dark: rgba(148, 163, 184, 0.25); }
        body { font-family: 'Segoe UI', sans-serif; background-color: var(--bg-body); color: var(--clay-text); min-height: 100vh; margin: 0; padding-bottom: 90px; }
        .site-nav { background-color: var(--clay-surface); border-bottom: 1px solid #e2e8f0; position: sticky; top: 0; z-index: 200; box-shadow: 0 4px 12px rgba(148,163,184,0.1); }
        .brand-logo { font-weight: 800; color: var(--clay-text); text-decoration: none; font-size: 1.35rem; }
        .brand-logo span { color: var(--brand-cyan); }
        .nav-link-light { color: var(--clay-text-muted) !important; font-size: 0.875rem; font-weight: 600; text-decoration: none; }
        .nav-link-light:hover { color: var(--brand-cyan) !important; }
        
        .product-card { position: relative; background: var(--clay-surface); border-radius: 20px; overflow: hidden; box-shadow: 6px 6px 12px var(--clay-shadow-dark), -6px -6px 12px var(--clay-shadow-light); border: none; height: 100%; }
        .product-img-wrap { height: 180px; background: #f1f5f9; display: flex; align-items: center; justify-content: center; overflow: hidden; }
        .product-img-wrap img { width: 100%; height: 100%; object-fit: cover; }
        .product-category { font-size: 0.7rem; font-weight: 700; text-transform: uppercase; color: var(--brand-cyan); }
        .product-price { font-size: 1.1rem; font-weight: 800; color: var(--clay-text); }
        
        .mobile-bottom-nav { position: fixed; bottom: 15px; left: 50%; transform: translateX(-50%); width: calc(100% - 30px); max-width: 450px; background: var(--clay-surface); border-radius: 20px; box-shadow: 6px 6px 12px var(--clay-shadow-dark); display: flex; justify-content: space-around; padding: 0.6rem 0.5rem; z-index: 1050; }
        .bottom-nav-item { display: flex; flex-direction: column; align-items: center; gap: 0.2rem; color: var(--clay-text-muted); text-decoration: none; font-size: 0.65rem; font-weight: 700; flex-grow: 1; padding: 0.3rem; border-radius: 12px; }
        .bottom-nav-item i { font-size: 1.3rem; }
        .bottom-nav-item.active { color: var(--brand-cyan); background: rgba(14,165,233,0.1); }
        @media (min-width: 769px) { .mobile-bottom-nav { display: none !important; } body { padding-bottom: 0; } }
    </style>
</head>
<body>
<nav class="site-nav py-3">
    <div class="container d-flex align-items-center justify-content-between gap-3">
        <a class="brand-logo" href="{{ route('home') }}">sell<span>tobuy</span></a>
        <div class="d-flex align-items-center gap-3">
            <a href="{{ route('dashboard') }}" class="nav-link-light"><i class="bi bi-arrow-left me-1"></i> Kembali ke Akun</a>
        </div>
    </div>
</nav>

<div class="container mt-4 mt-md-5">
    <h3 class="fw-bold mb-4" style="color: var(--clay-text);">Wishlist Saya</h3>

    @if(session('success'))
    <div class="alert alert-success border-0 rounded-4 mb-4" style="background: #d1fae5; color: #059669;">{{ session('success') }}</div>
    @endif

    @if($wishlists->count() > 0)
    <div class="row g-3 g-md-4">
        @foreach($wishlists as $item)
        <div class="col-6 col-md-4 col-lg-3">
            <div class="product-card">
                <div class="product-img-wrap">
                    @if($item->product->image)
                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->name }}">
                    @else
                        <div class="text-center text-muted"><i class="bi bi-image fs-2"></i></div>
                    @endif
                </div>
                <div class="p-3 d-flex flex-column">
                    <div class="product-category mb-1">{{ $item->product->category->name ?? 'Umum' }}</div>
                    <h6 class="fw-bold text-dark text-truncate mb-1">{{ $item->product->name }}</h6>
                    <div class="product-price mb-3">Rp {{ number_format($item->product->price, 0, ',', '.') }}</div>
                    <div class="d-flex gap-2 mt-auto">
                        <a href="{{ route('products.show', $item->product->slug) }}" class="btn btn-sm btn-primary w-100 rounded-pill">Beli</a>
                        <form action="{{ route('wishlist.destroy', $item->product_id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3"><i class="bi bi-trash"></i></button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>
    @else
    <div class="text-center py-5">
        <i class="bi bi-heart fs-1 text-muted opacity-50"></i>
        <h5 class="mt-3" style="color: var(--clay-text);">Wishlist Anda masih kosong</h5>
        <p class="small text-muted">Simpan produk favorit Anda dengan menekan ikon hati di katalog.</p>
        <a href="{{ route('home') }}" class="btn text-white mt-3 px-4 py-2" style="background: var(--brand-cyan); border-radius: 12px;">Mulai Belanja</a>
    </div>
    @endif
</div>

<nav class="mobile-bottom-nav d-md-none">
    <a href="{{ route('home') }}" class="bottom-nav-item"><i class="bi bi-house-fill"></i><span>Beranda</span></a>
    <a href="{{ route('cart.index') }}" class="bottom-nav-item"><i class="bi bi-cart-fill"></i><span>Keranjang</span></a>
    <a href="{{ route('chats.index') }}" class="bottom-nav-item"><i class="bi bi-chat-dots-fill"></i><span>Pesan</span></a>
    <a href="{{ route('dashboard') }}" class="bottom-nav-item active"><i class="bi bi-person-fill"></i><span>Akun</span></a>
</nav>
</body>
</html>