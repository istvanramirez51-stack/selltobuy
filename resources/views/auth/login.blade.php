<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - selltobuy</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand-dark: #0f172a;
            --brand-mid: #1e293b;
            --brand-cyan: #0ea5e9;
            --brand-blue: #2563eb;
            
            /* Claymorphism Variables */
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

        /* Hero Section (Kiri) */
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

        /* Form Section (Kanan) */
        .form-section {
            background-color: var(--clay-bg);
        }

        /* Claymorphism Card */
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

        /* Claymorphism Inputs (Inset) */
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

        /* Claymorphism Button (Outset) */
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
        
        .form-check-input:checked {
            background-color: var(--brand-cyan);
            border-color: var(--brand-cyan);
        }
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
                        <i class="bi bi-shop me-1"></i> Marketplace Kampus
                    </span>
                </div>
                <h1 class="display-4 fw-bold mb-3 title-hero" style="letter-spacing: -0.5px;">Jual Beli Lebih Mudah, Lebih Cepat.</h1>
                <p class="fs-6 desc-hero" style="color: #94a3b8; line-height: 1.7;">Kelola produkmu, hubungi penjual secara langsung via chat, dan lakukan checkout praktis langsung ke WhatsApp.</p>
            </div>

            <div class="d-flex align-items-center gap-4 pt-3 border-top footer-hero" style="border-color: rgba(255,255,255,0.1) !important; color: #94a3b8;">
                <div class="d-flex align-items-center gap-2 small"><i class="bi bi-shield-check text-info fs-5"></i> Aman & Terverifikasi</div>
                <div class="d-flex align-items-center gap-2 small"><i class="bi bi-lightning-charge text-info fs-5"></i> Respon Cepat</div>
            </div>
        </div>

        <!-- Form Section (Kanan) -->
        <div class="col-lg-6 d-flex align-items-center justify-content-center p-4 p-md-5 form-section">
            <div class="w-100 clay-card auth-form-content" style="max-width: 420px;">

                <!-- Logo Mobile -->
                <div class="text-center d-lg-none mb-5">
                    <a href="{{ route('home') }}" class="text-decoration-none fs-2 fw-bold" style="color: var(--clay-text);">
                        sell<span style="color: var(--brand-cyan);">tobuy</span>
                    </a>
                </div>

                <div class="mb-5">
                    <h3 class="fw-bold mb-1" style="color: var(--clay-text);">Selamat Datang Kembali 👋</h3>
                    <p class="text-muted small mb-0">Masukkan kredensial akunmu untuk masuk ke sistem.</p>
                </div>

                @if (session('status'))
                    <div class="alert alert-success border-0 bg-success bg-opacity-10 text-success small py-2 mb-3 rounded-3">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label small fw-bold text-secondary mb-2">ALAMAT EMAIL</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control @error('email') is-invalid @enderror" placeholder="nama@email.com" required autofocus>
                        </div>
                        @error('email')
                            <div class="text-danger small mt-1 ms-2" style="font-size: 11px;">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <label for="password" class="form-label small fw-bold text-secondary mb-0">KATA SANDI</label>
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="small text-link">Lupa Kata Sandi?</a>
                            @endif
                        </div>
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

                    <div class="d-flex align-items-center justify-content-between mb-4 mt-4">
                        <div class="form-check">
                            <input id="remember_me" type="checkbox" class="form-check-input" name="remember">
                            <label for="remember_me" class="form-check-label small text-secondary">Ingat saya</label>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-clay w-100 mb-4">
                        Masuk Sekarang <i class="bi bi-arrow-right ms-1"></i>
                    </button>
                </form>

                <div class="text-center pt-3 border-top">
                    <p class="small text-muted m-0">Belum memiliki akun? <a href="{{ route('register') }}" class="text-link">Daftar Akun Baru</a></p>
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
            // Animasi Hero Kiri
            gsap.fromTo(".badge-hero, .title-hero, .desc-hero, .footer-hero", 
                { opacity: 0, y: 30 }, { opacity: 1, y: 0, duration: 0.8, stagger: 0.15, ease: "power2.out" }
            );
            // Animasi Form Kanan (Clay Card muncul dari bawah)
            gsap.fromTo(".auth-form-content", 
                { opacity: 0, y: 50, scale: 0.98 },
                { opacity: 1, y: 0, scale: 1, duration: 1, delay: 0.2, ease: "elastic.out(1, 0.75)" }
            );
            // Animasi Elemen di dalam Form
            gsap.fromTo(".auth-form-content > *", 
                { opacity: 0, y: 15 },
                { opacity: 1, y: 0, duration: 0.5, delay: 0.5, stagger: 0.08, ease: "power2.out" }
            );
        }
    });
</script>
</body>
</html>