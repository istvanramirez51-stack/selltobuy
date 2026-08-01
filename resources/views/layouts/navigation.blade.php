<link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
<nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold text-primary" href="{{ route('home') }}">
            sell<span class="text-white">tobuy</span>
        </a>

        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarMain">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarMain">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active fw-bold' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                </li>
                @if(Auth::check() && Auth::user()->role === 'seller')
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('seller.products.*') ? 'active fw-bold' : '' }}" href="{{ route('seller.products.index') }}">Produk Saya</a>
                    </li>
                @endif
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('chats.*') ? 'active fw-bold' : '' }}" href="{{ route('chats.index') }}">Pesan & Chat</a>
                    </li>
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto">
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle text-white font-semibold" href="#" role="button" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle"></i> {{ Auth::user()->name ?? 'User' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-menu-item dropdown-item small" href="{{ route('profile.edit') }}"><i class="bi bi-gear"></i> Pengaturan Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="dropdown-item small text-danger fw-bold">
                                    <i class="bi bi-box-arrow-right"></i> Log Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
</nav>