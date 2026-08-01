<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Checkout {{ $product->name ?? $product->title }} - selltobuy</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.css" />

    <style>
        :root {
            --brand-dark: #0f172a;
            --brand-cyan: #0ea5e9;
            --whatsapp-green: #10b981;
        }
        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: #f8fafc;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .navbar-custom { background-color: var(--brand-dark) !important; }
        .brand-logo { font-weight: 800; letter-spacing: -0.5px; }
        .checkout-card {
            border-radius: 1.25rem !important;
        }
        .form-control:focus {
            border-color: var(--brand-cyan);
            box-shadow: 0 0 0 0.25rem rgba(14, 165, 233, 0.15);
        }
        footer { margin-top: auto; background-color: var(--brand-dark); color: #94a3b8; }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-dark navbar-custom py-3 border-bottom border-secondary border-opacity-25 shadow-sm">
        <div class="container">
            <a class="navbar-brand brand-logo fs-4 text-white" href="{{ route('home') }}">
                sell<span style="color: var(--brand-cyan);">tobuy</span>
            </a>
            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-light btn-sm rounded-pill px-3">
                <i class="bi bi-x-lg me-1"></i> Batal
            </a>
        </div>
    </nav>

    <main class="container py-5">
        <div class="row justify-content-center" data-aos="fade-up" data-aos-duration="600">
            <div class="col-md-8 col-lg-6">
                
                <div class="card border-0 shadow-sm checkout-card p-4 p-md-5 bg-white">
                    
                    <div class="d-flex align-items-center gap-2 mb-2 text-success">
                        <i class="bi bi-whatsapp fs-3"></i>
                        <h4 class="fw-bold m-0 text-dark">Konfirmasi Pemesanan</h4>
                    </div>
                    <p class="text-muted small mb-4">
                        Pesanan akan diteruskan langsung ke WhatsApp penjual untuk proses transaksi & Kesepakatan COD.
                    </p>

                    <div class="p-3 bg-light rounded-3 mb-4 border border-secondary border-opacity-10 d-flex justify-content-between align-items-center">
                        <div>
                            <strong class="text-dark d-block mb-1">{{ $product->name ?? $product->title }}</strong>
                            <small class="text-muted"><i class="bi bi-shop me-1"></i>Penjual: {{ $product->user->name ?? $product->seller->name ?? 'Penjual' }}</small>
                        </div>
                        <span class="fw-bold text-primary fs-6">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </span>
                    </div>

                    <form action="{{ route('orders.process', $product->slug) }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark small">Jumlah Beli</label>
                            <input type="number" name="quantity" class="form-control rounded-3" value="1" min="1" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark small">Nomor WA / HP Kamu</label>
                            <input type="text" name="phone" class="form-control rounded-3" placeholder="Contoh: 081234567890" value="{{ auth()->user()->phone ?? '' }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label fw-semibold text-dark small">Alamat Pengiriman / Lokasi COD</label>
                            <textarea name="address" class="form-control rounded-3" rows="3" placeholder="Contoh: Gedung Perkuliahan / Jl. Medan Area No. 12" required></textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-semibold text-dark small">Catatan Tambahan (Opsional)</label>
                            <input type="text" name="notes" class="form-control rounded-3" placeholder="Contoh: Ketemuan jam 2 siang di depan perpustakaan">
                        </div>

                        <button type="submit" class="btn btn-success btn-lg w-100 fw-bold rounded-3 shadow-sm py-2.5">
                            <i class="bi bi-whatsapp me-2"></i> Lanjut Ke WhatsApp
                        </button>
                    </form>

                </div>

            </div>
        </div>
    </main>

    <footer class="py-4 border-top border-secondary border-opacity-25">
        <div class="container text-center">
            <span class="brand-logo text-white fs-5">sell<span style="color: var(--brand-cyan);">tobuy</span></span>
            <p class="small text-muted mb-0 mt-1">&copy; {{ date('Y') }} selltobuy. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/aos@2.3.4/dist/aos.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            if (typeof AOS !== 'undefined') AOS.init({ once: true, duration: 600 });
        });
    </script>
</body>
</html>