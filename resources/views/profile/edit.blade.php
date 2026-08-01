<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Profil — selltobuy</title>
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

        /* ── CLAY CARD & FORM ───────────────────── */
        .clay-card {
            background: var(--clay-surface);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light);
            border: none;
        }

        .avatar-preview {
            width: 120px; height: 120px; border-radius: 50%;
            background: var(--bg-body);
            box-shadow: inset 4px 4px 8px var(--clay-shadow-dark), inset -4px -4px 8px var(--clay-shadow-light);
            display: flex; align-items: center; justify-content: center;
            color: var(--brand-cyan); font-size: 3rem; flex-shrink: 0;
            object-fit: cover; margin: 0 auto;
            border: 4px solid var(--clay-surface);
        }

        .input-group {
            background: var(--bg-body);
            border-radius: 16px;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            padding: 5px;
            border: none;
        }
        .input-group-text { background: transparent; border: none; color: var(--clay-text-muted); padding-left: 1rem; }
        .form-control { background: transparent; border: none; box-shadow: none !important; padding: 0.75rem 0.5rem; color: var(--clay-text); }
        .form-control::placeholder { color: #cbd5e1; }
        .form-control:focus { outline: none; }

        .btn-clay-cyan {
            background: var(--brand-cyan); color: #fff;
            font-weight: 700; border: none;
            padding: 0.85rem; border-radius: 16px;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
            transition: all 0.2s;
        }
        .btn-clay-cyan:hover { background: #0284c7; color: #fff; transform: translateY(-2px); }
        
        .btn-clay-outline {
            background: var(--bg-body); color: var(--clay-text);
            font-weight: 600; text-decoration: none;
            padding: 0.5rem 1rem; border-radius: 12px; border: none;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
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
            <a href="{{ route('dashboard') }}" class="nav-link-light">
                <i class="bi bi-arrow-left me-1"></i>
                <span class="d-none d-sm-inline">Kembali ke Akun</span>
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
    <div class="row justify-content-center">
        <div class="col-lg-8">
            
            <div class="d-flex align-items-center gap-3 mb-4">
                <a href="{{ route('dashboard') }}" class="btn-clay-outline">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h3 class="fw-bold m-0" style="color: var(--clay-text);">Edit Profil</h3>
            </div>

            @if (session('status'))
                <div class="alert alert-success border-0 rounded-4 mb-4" style="background: #d1fae5; color: #059669;">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')

                <div class="clay-card mb-4 text-center">
                    <img id="avatarPreview" src="{{ auth()->user()->avatar ? asset('storage/' . auth()->user()->avatar) : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&background=0ea5e9&color=fff' }}" class="avatar-preview mb-3" alt="Avatar">
                    <div class="d-flex justify-content-center">
                        <label for="avatarInput" class="btn-clay-outline" style="cursor: pointer;">
                            <i class="bi bi-camera me-1"></i> Ganti Foto
                        </label>
                        <input type="file" name="avatar" id="avatarInput" class="d-none" accept="image/*">
                    </div>
                </div>

                <div class="clay-card mb-4">
                    <h5 class="fw-bold mb-3" style="color: var(--clay-text);">Informasi Dasar</h5>
                    
                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold text-secondary mb-2">NAMA LENGKAP</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input id="name" type="text" name="name" class="form-control" value="{{ old('name', auth()->user()->name) }}" required autofocus>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold text-secondary mb-2">ALAMAT EMAIL</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input id="email" type="email" name="email" class="form-control" value="{{ old('email', auth()->user()->email) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label small fw-bold text-secondary mb-2">NOMOR WHATSAPP</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                            <input id="phone" type="text" name="phone" class="form-control" value="{{ old('phone', auth()->user()->phone) }}" placeholder="081234567890">
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label small fw-bold text-secondary mb-2">ALAMAT DOMISILI</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                            <input id="address" type="text" name="address" class="form-control" value="{{ old('address', auth()->user()->address) }}" placeholder="Misal: Pematangsiantar">
                        </div>
                    </div>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-clay-cyan">
                        <i class="bi bi-check-circle me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>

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
<script>
    // Preview Foto Profil sebelum upload
    document.getElementById('avatarInput').addEventListener('change', function(e) {
        if (e.target.files && e.target.files[0]) {
            var reader = new FileReader();
            reader.onload = function(event) {
                document.getElementById('avatarPreview').src = event.target.result;
            };
            reader.readAsDataURL(e.target.files[0]);
        }
    });
</script>
</body>
</html>