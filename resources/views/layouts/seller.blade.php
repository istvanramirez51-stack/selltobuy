<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Dashboard Seller - selltobuy')</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --sidebar-width: 250px;
            --brand-dark: #0f172a;
            --brand-cyan: #0ea5e9;
            --bg-body: #f8fafc;
        }

        body {
            font-family: 'Segoe UI', system-ui, -apple-system, sans-serif;
            background-color: var(--bg-body);
            min-height: 100vh;
            display: flex;
        }

        .sidebar {
            width: var(--sidebar-width);
            background-color: #ffffff;
            border-right: 1px solid #e2e8f0;
            position: fixed;
            top: 0; bottom: 0; left: 0;
            z-index: 100;
            display: flex;
            flex-direction: column;
            padding: 1.5rem 1rem;
        }

        .brand-logo {
            font-weight: 800;
            letter-spacing: -0.5px;
            color: var(--brand-dark);
            text-decoration: none;
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 2rem 0 0 0;
            flex-grow: 1;
        }

        .sidebar-menu .menu-header {
            font-size: 0.75rem;
            font-weight: 700;
            text-transform: uppercase;
            color: #94a3b8;
            letter-spacing: 0.5px;
            margin-top: 1.25rem;
            margin-bottom: 0.5rem;
            padding-left: 0.75rem;
        }

        .sidebar-menu .nav-link {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            padding: 0.65rem 0.85rem;
            color: #475569;
            font-weight: 500;
            border-radius: 0.5rem;
            text-decoration: none;
            transition: all 0.2s ease;
        }

        .sidebar-menu .nav-link:hover, 
        .sidebar-menu .nav-link.active {
            background-color: #f1f5f9;
            color: var(--brand-cyan);
            font-weight: 700;
        }

        .main-wrapper {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            padding: 2rem;
            min-width: 0;
        }

        .top-navbar {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .profile-dropdown .btn {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 50rem;
            padding: 0.4rem 1rem;
        }

        .card-custom {
            border: 1px solid #e2e8f0;
            border-radius: 1rem;
            background: #ffffff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.02);
        }
    </style>
</head>
<body>

    <aside class="sidebar">
        <a class="navbar-brand brand-logo fs-4 px-2" href="{{ route('home') }}">
            sell<span style="color: var(--brand-cyan);">tobuy</span>
        </a>

        <ul class="sidebar-menu">
            <li class="menu-header">Utama</li>
            <li>
                <a href="{{ route('seller.dashboard') }}" class="nav-link {{ request()->routeIs('seller.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2"></i> Dashboard
                </a>
            </li>
            <li>
                <a href="{{ route('home') }}" class="nav-link">
                    <i class="bi bi-shop"></i> Katalog Utama
                </a>
            </li>

            <li class="menu-header">Kelola Toko</li>
            <li>
                <a href="{{ route('seller.products.index') }}" class="nav-link {{ request()->routeIs('seller.products.*') ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Daftar Produk
                </a>
            </li>
            
            <li>
                <a href="{{ route('seller.orders.index') }}" class="nav-link {{ request()->routeIs('seller.orders.*') ? 'active' : '' }} d-flex align-items-center">
                    <i class="bi bi-bag-check"></i> 
                    <span class="flex-grow-1 ms-1">Pesanan Masuk</span>
                    <span id="sellerNotifBadge" class="badge bg-danger rounded-pill ms-auto" style="display: {{ ($newOrdersCount ?? 0) > 0 ? 'inline-block' : 'none' }};">
                        {{ $newOrdersCount ?? 0 }}
                    </span>
                </a>
            </li>

            <li>
                <a href="{{ route('chats.index') }}" class="nav-link {{ request()->routeIs('chats.*') ? 'active' : '' }}">
                    <i class="bi bi-chat-dots"></i> Pesan Direct
                </a>
            </li>

            <li class="menu-header">Pengaturan</li>
            <li>
                <a href="{{ route('profile.edit') }}" class="nav-link {{ request()->routeIs('profile.*') ? 'active' : '' }}">
                    <i class="bi bi-person-gear"></i> Pengaturan Akun
                </a>
            </li>
        </ul>

        <div class="pt-3 border-top">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline-danger w-100 rounded-pill btn-sm">
                    <i class="bi bi-box-arrow-right me-1"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="main-wrapper">
        <div class="top-navbar">
            <div class="dropdown profile-dropdown">
                <button class="btn dropdown-toggle d-flex align-items-center gap-2 shadow-sm" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <i class="bi bi-person-circle fs-5 text-secondary"></i>
                    <span class="fw-semibold text-dark small">{{ auth()->user()->name ?? 'Seller' }}</span>
                </button>
                <ul class="dropdown-menu dropdown-menu-end border-0 shadow-sm rounded-3">
                    <li><a class="dropdown-item small" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i> Profil Akun</a></li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit" class="dropdown-item small text-danger"><i class="bi bi-box-arrow-right me-2"></i> Keluar</button>
                        </form>
                    </li>
                </ul>
            </div>
        </div>

        @yield('content')
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
    
    {{-- SCRIPT AJAX UNTUK NOTIF REAL-TIME --}}
    <script>
        setInterval(function() {
            fetch('{{ route("seller.notif.count") }}', {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.getAttribute('content')
                }
            })
            .then(response => response.json())
            .then(data => {
                const badge = document.getElementById('sellerNotifBadge');
                if (badge) {
                    if (data.count > 0) {
                        badge.innerText = data.count;
                        badge.style.display = 'inline-block';
                    } else {
                        badge.style.display = 'none';
                    }
                }
            })
            .catch(error => console.error('Error fetching notif:', error));
        }, 15000); // Cek setiap 15 detik
    </script>
</body>
</html>