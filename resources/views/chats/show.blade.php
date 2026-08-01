<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Percakapan — selltobuy</title>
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

        /* ── CLAY CARD & CHAT ──────────────────── */
        .clay-card {
            background: var(--clay-surface);
            border-radius: 24px;
            box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light);
            border: none;
            overflow: hidden;
        }

        .chat-header {
            padding: 1rem 1.5rem;
            background: var(--clay-surface);
            border-bottom: 1px solid #e2e8f0;
            display: flex; align-items: center; gap: 1rem;
        }
        .chat-avatar {
            width: 45px; height: 45px; border-radius: 50%;
            background: var(--bg-body);
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            display: flex; align-items: center; justify-content: center;
            color: var(--brand-cyan); font-size: 1.2rem; flex-shrink: 0;
        }

        .chat-body {
            height: calc(100vh - 320px);
            min-height: 400px;
            overflow-y: auto;
            padding: 1.5rem;
            background: var(--bg-body);
            display: flex; flex-direction: column; gap: 1rem;
        }

        .bubble-sent {
            background: var(--brand-cyan); color: #fff;
            padding: 0.75rem 1.2rem; border-radius: 1.2rem 1.2rem 0.2rem 1.2rem;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.2);
            max-width: 75%; align-self: flex-end;
        }
        .bubble-received {
            background: var(--clay-surface); color: var(--clay-text);
            padding: 0.75rem 1.2rem; border-radius: 1.2rem 1.2rem 1.2rem 0.2rem;
            box-shadow: 4px 4px 8px var(--clay-shadow-dark), -4px -4px 8px var(--clay-shadow-light);
            max-width: 75%; align-self: flex-start;
        }

        .chat-footer {
            padding: 1rem 1.5rem;
            background: var(--clay-surface);
            border-top: 1px solid #e2e8f0;
        }
        .input-clay {
            background: var(--bg-body);
            border: none;
            border-radius: 16px;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            padding: 0.75rem 1.25rem;
            color: var(--clay-text);
        }
        .input-clay:focus { box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light); outline: none; }
        
        .btn-clay-cyan {
            background: var(--brand-cyan); color: #fff;
            font-weight: 700; border: none;
            padding: 0.75rem 1.5rem; border-radius: 16px;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
        }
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
            <a href="{{ route('home') }}" class="nav-link-light">
                <i class="bi bi-arrow-left me-1"></i>
                <span class="d-none d-sm-inline">Kembali ke Katalog</span>
            </a>
            @auth
                <a href="{{ route('cart.index') }}" class="nav-link-light position-relative">
                    <i class="bi bi-cart3 fs-5"></i>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger cart-count-badge" style="font-size: 0.6rem;">
                        {{ count(session()->get('cart', [])) }}
                    </span>
                </a>
                <a href="{{ route('dashboard') }}" class="btn btn-sm fw-semibold px-3" style="background: var(--brand-cyan); color: #fff; border-radius: 12px; box-shadow: 4px 4px 8px rgba(14,165,233,0.3);">
                    <i class="bi bi-speedometer2 me-1"></i><span class="d-none d-sm-inline">Dashboard</span>
                </a>
            @else
                <a href="{{ route('login') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3 fw-semibold">Masuk</a>
            @endauth
        </div>
    </div>
</nav>

<div class="container mt-4 mt-md-5">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="{{ route('chats.index') }}" class="btn-clay-outline">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
        <div>
            <h3 class="fw-bold m-0" style="color: var(--clay-text);">Ruang Percakapan</h3>
            <small class="text-muted">Anda sedang chat dengan <strong>{{ $receiver->name }}</strong></small>
        </div>
    </div>

    <div class="clay-card">
        
        {{-- Header Chat --}}
        <div class="chat-header">
            <div class="chat-avatar">
                <i class="bi bi-person-fill"></i>
            </div>
            <div>
                <h6 class="fw-bold m-0" style="color: var(--clay-text);">{{ $receiver->name }}</h6>
                <small class="text-muted">Percakapan langsung</small>
            </div>
        </div>

        {{-- Bubble Chat --}}
        <div class="chat-body" id="chatContainer">
            @forelse($messages as $msg)
                @if($msg->sender_id == auth()->id())
                    <div class="d-flex flex-column align-items-end">
                        <div class="bubble-sent">
                            <p class="mb-0 small">{{ $msg->message }}</p>
                        </div>
                        <small class="text-muted mt-1" style="font-size: 0.7rem;">
                            {{ $msg->created_at ? $msg->created_at->format('H:i') : '' }}
                        </small>
                    </div>
                @else
                    <div class="d-flex flex-column align-items-start">
                        <div class="bubble-received">
                            <p class="mb-0 small">{{ $msg->message }}</p>
                        </div>
                        <small class="text-muted mt-1" style="font-size: 0.7rem;">
                            {{ $msg->created_at ? $msg->created_at->format('H:i') : '' }}
                        </small>
                    </div>
                @endif
            @empty
                <div class="text-center my-auto py-5 text-muted">
                    <i class="bi bi-chat-dots fs-1 opacity-50 d-block mb-2"></i>
                    <h6 style="color: var(--clay-text);">Belum Ada Pesan</h6>
                    <p class="small text-muted m-0">Ketik pesan pertama kamu di bawah ini untuk memulai obrolan.</p>
                </div>
            @endforelse
        </div>

        {{-- Input Pesan --}}
        <div class="chat-footer">
            <form action="{{ route('chats.store') }}" method="POST" class="d-flex gap-2">
                @csrf
                <input type="hidden" name="receiver_id" value="{{ $receiver->id }}">
                <input type="text" name="message" class="form-control input-clay" placeholder="Ketik pesan..." autocomplete="off" required>
                <button type="submit" class="btn btn-clay-cyan">
                    <i class="bi bi-send-fill me-1"></i> Kirim
                </button>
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
    @auth
    <a href="{{ route('dashboard') }}" class="bottom-nav-item {{ request()->routeIs('dashboard') ? 'active' : '' }}"><i class="bi bi-person-fill"></i><span>Akun</span></a>
    @else
    <a href="{{ route('login') }}" class="bottom-nav-item"><i class="bi bi-box-arrow-in-right"></i><span>Masuk</span></a>
    @endauth
</nav>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        var chatContainer = document.getElementById("chatContainer");
        if (chatContainer) {
            chatContainer.scrollTop = chatContainer.scrollHeight;
        }
    });
</script>
</body>
</html>