<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar - selltobuy</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand-dark: #0f172a;
            --brand-mid: #1e293b;
            --brand-cyan: #0ea5e9;
            --brand-blue: #2563eb;
            
            --clay-bg: #eef2f6;
            --clay-surface: #ffffff;
            --clay-text: #334155;
            --clay-text-muted: #94a3b8;
            --clay-shadow-light: rgba(255, 255, 255, 0.9);
            --clay-shadow-dark: rgba(148, 163, 184, 0.25);
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--clay-bg);
            overflow-x: hidden;
        }

        .auth-hero {
            background: linear-gradient(135deg, var(--brand-dark) 0%, var(--brand-mid) 55%, #1d3461 100%);
            position: relative;
            overflow: hidden;
        }
        .auth-hero::before {
            content: '';
            position: absolute;
            width: 400px; height: 400px;
            background: radial-gradient(circle, rgba(14,165,233,0.15) 0%, transparent 70%);
            top: -50px; right: -50px;
            pointer-events: none;
        }

        .form-section {
            background-color: var(--clay-bg);
        }

        .clay-card {
            background: var(--clay-surface);
            border-radius: 30px;
            padding: 3rem 2.5rem;
            box-shadow: 
                12px 12px 24px var(--clay-shadow-dark), 
                -12px -12px 24px var(--clay-shadow-light);
            position: relative;
            z-index: 10;
        }

        .input-group {
            background: var(--clay-bg);
            border-radius: 16px;
            box-shadow: 
                inset 4px 4px 8px var(--clay-shadow-dark), 
                inset -4px -4px 8px var(--clay-shadow-light);
            padding: 5px;
            border: none;
        }
        .input-group-text {
            background: transparent;
            border: none;
            color: var(--clay-text-muted);
            padding-left: 1rem;
        }
        .form-control {
            background: transparent;
            border: none;
            box-shadow: none !important;
            padding: 0.75rem 0.5rem;
            color: var(--clay-text);
        }
        .form-control::placeholder { color: #cbd5e1; }
        .form-control:focus { outline: none; }

        .btn-clay {
            background: var(--brand-cyan);
            color: #fff;
            font-weight: 700;
            border: none;
            padding: 1rem;
            border-radius: 16px;
            box-shadow: 
                6px 6px 12px rgba(14, 165, 233, 0.3), 
                -4px -4px 12px var(--clay-shadow-light);
            transition: all 0.2s ease;
        }
        .btn-clay:hover {
            background: #0284c7;
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 
                8px 8px 16px rgba(14, 165, 233, 0.4), 
                -6px -6px 16px var(--clay-shadow-light);
        }
        .btn-clay:active {
            transform: translateY(2px);
            box-shadow: 
                inset 4px 4px 8px rgba(2, 132, 199, 0.4), 
                inset -4px -4px 8px rgba(14, 165, 233, 0.2);
        }

        .toggle-password {
            cursor: pointer;
            user-select: none;
            padding-right: 1rem;
        }
        .text-link {
            color: var(--brand-blue);
            font-weight: 600;
            text-decoration: none;
        }
        .text-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

<div class="container-fluid p-0">
    <div class="row g-0 min-vh-100">
        
        <!-- Hero Section (Kiri) -->
        <div class="col-lg-6 auth-hero d-none d-lg-flex flex-column justify-content-between p-5 text-white">
            <a href="{{ route('home') }}" class="text-decoration-none fs-3 fw-bold text-white">
                sell<span style="color: var(--brand-cyan);">tobuy</span>
            </a>

            <div class="my-auto py-5 hero-content" style="max-width: 450px;">
                <div class="mb-4 badge-hero">
                    <span class="badge fw-bold px-3 py-2 rounded-pill" style="background: rgba(14,165,233,0.15); color: var(--brand-cyan); border: 1px solid rgba(14,165,233,0.3);">
                        <i class="bi bi-rocket-takeoff me-1"></i> Gabung Bersama Kami
                    </span>
                </div>
                <h1 class="display-4 fw-bold mb-3 title-hero" style="letter-spacing: -0.5px;">Mulai Berjualan & Belanja Hari Ini.</h1>
                <p class="fs-6 desc-hero" style="color: #94a3b8; line-height: 1.7;">Buat akun dalam hitungan detik untuk mengakses katalog lengkap, fitur kirim pesan direct, dan promosi produk.</p>
            </div>

            <div class="d-flex align-items-center gap-4 pt-3 border-top footer-hero" style="border-color: rgba(255,255,255,0.1) !important; color: #94a3b8;">
                <div class="d-flex align-items-center gap-2 small"><i class="bi bi-check-circle-fill text-info fs-5"></i> 100% Gratis</div>
                <div class="d-flex align-items-center gap-2 small"><i class="bi bi-person-check-fill text-info fs-5"></i> Registrasi Cepat</div>
            </div>
        </div>

        <!-- Form Section (Kanan) -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-md-5 form-section">
            <div class="w-100 clay-card auth-form-content" style="max-width: 440px;">

                <div class="text-center d-lg-none mb-5">
                    <a href="{{ route('home') }}" class="text-decoration-none fs-2 fw-bold" style="color: var(--clay-text);">
                        sell<span style="color: var(--brand-cyan);">tobuy</span>
                    </a>
                </div>

                <div class="mb-4">
                    <h3 class="fw-bold mb-1" style="color: var(--clay-text);">Buat Akun Baru ✨</h3>
                    <p class="text-muted small mb-0">Lengkapi data di bawah ini untuk mendaftar.</p>
                </div>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label small fw-bold text-secondary mb-2">NAMA LENGKAP</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control @error('name') is-invalid @enderror" placeholder="Nama Lengkap Kamu" required autofocus>
                        </div>
                        @error('name')
                            <div class="text-danger small mt-1 ms-2" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold text-secondary mb-2">ALAMAT EMAIL</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1 ms-2" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label small fw-bold text-secondary mb-2">NOMOR WHATSAPP</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-whatsapp"></i></span>
                            <input id="phone" type="text" name="phone" value="{{ old('phone') }}" class="form-control @error('phone') is-invalid @enderror" placeholder="081234567890" required>
                        </div>
                        @error('phone')
                            <div class="text-danger small mt-1 ms-2" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label small fw-bold text-secondary mb-2">ALAMAT DOMISILI</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-geo-alt"></i></span>
                            <input id="address" type="text" name="address" value="{{ old('address') }}" class="form-control @error('address') is-invalid @enderror" placeholder="Misal: Pematangsiantar" required>
                        </div>
                        @error('address')
                            <div class="text-danger small mt-1 ms-2" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-4">
                        <div class="col-md-6">
                            <label for="password" class="form-label small fw-bold text-secondary mb-2">KATA SANDI</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input id="password" type="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="••••••••" required>
                                <span class="input-group-text toggle-password" id="togglePassword">
                                    <i class="bi bi-eye-slash"></i>
                                </span>
                            </div>
                            @error('password')
                                <div class="text-danger small mt-1 ms-2" style="font-size: 11px;">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label small fw-bold text-secondary mb-2">KONFIRMASI</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" placeholder="••••••••" required>
                            </div>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-clay w-100 mt-2 mb-4">
                        Daftar Sekarang <i class="bi bi-person-plus ms-1"></i>
                    </button>
                </form>

                <div class="text-center pt-3 border-top">
                    <p class="small text-muted m-0">Sudah memiliki akun? <a href="{{ route('login') }}" class="text-link">Masuk di Sini</a></p>
                </div>

            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.5/gsap.min.js"></script>
<script>
    const toggle = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    toggle.addEventListener('click', function (e) {
        const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
        password.setAttribute('type', type);
        this.querySelector('i').classList.toggle('bi-eye');
        this.querySelector('i').classList.toggle('bi-eye-slash');
    });

    document.addEventListener("DOMContentLoaded", function() {
        if (typeof gsap !== 'undefined') {
            gsap.fromTo(".badge-hero, .title-hero, .desc-hero, .footer-hero", 
                { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.8, stagger: 0.15, ease: "power2.out" }
            );
            gsap.fromTo(".auth-form-content", 
                { opacity: 0, y: 50, scale: 0.98 },
                { opacity: 1, y: 0, scale: 1, duration: 1, delay: 0.2, ease: "elastic.out(1, 0.75)" }
            );
            gsap.fromTo(".auth-form-content > *", 
                { opacity: 0, y: 15 },
                { opacity: 1, y: 0, duration: 0.5, delay: 0.5, stagger: 0.08, ease: "power2.out" }
            );
        }
    });
</script>
</body>
</html>