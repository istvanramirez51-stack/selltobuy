@extends('layouts.buyer')

@section('title', 'Dashboard Pembeli - selltobuy')

@section('content')
<link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
{{-- Welcome Banner --}}
<div class="p-4 mb-4 text-white rounded-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
    <span class="badge bg-info text-dark fw-bold px-3 py-1 rounded-pill mb-2 d-inline-block">
        {{ strtoupper(auth()->user()->role ?? 'USER') }}
    </span>
    <h2 class="fw-bold mb-2">Selamat Datang, {{ auth()->user()->name ?? 'Pembeli' }}! 👋</h2>
    <p class="text-white-50 mb-3" style="max-width: 520px;">
        Temukan produk terbaik, hubungi seller langsung, dan kelola aktivitas belanja kamu dari sini.
    </p>
    <a href="{{ route('home') }}" class="btn btn-info text-dark fw-bold rounded-pill px-4">
        <i class="bi bi-shop me-1"></i> Lihat Katalog
    </a>
</div>

{{-- Stats Ring --}}
<h5 class="fw-bold text-dark mb-3">Aktivitas Saya</h5>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Pesan Direct</span>
                    <h2 class="fw-bold text-dark m-0">{{ $chatsCount ?? 0 }}</h2>
                </div>
                <div class="p-3 bg-info bg-opacity-10 text-info rounded-3">
                    <i class="bi bi-chat-dots fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Produk Tersedia</span>
                    <h2 class="fw-bold text-dark m-0">{{ $totalProducts ?? 0 }}</h2>
                </div>
                <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3">
                    <i class="bi bi-grid fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card card-custom p-4">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Status Akun</span>
                    <h6 class="fw-bold text-success m-0 mt-1">Aktif</h6>
                    <small class="text-muted" style="font-size: 0.75rem;">{{ auth()->user()->email }}</small>
                </div>
                <div class="p-3 bg-success bg-opacity-10 text-success rounded-3">
                    <i class="bi bi-person-check fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Akses Cepat --}}
<div class="card card-custom p-4">
    <h6 class="fw-bold text-dark mb-3">Akses Cepat</h6>
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('home') }}" class="btn btn-outline-dark rounded-pill px-4">
            <i class="bi bi-shop me-1"></i> Jelajahi Katalog
        </a>
        <a href="{{ route('chats.index') }}" class="btn btn-outline-info rounded-pill px-4 text-dark">
            <i class="bi bi-chat-text me-1"></i> Buka Pesan
        </a>
        <a href="{{ route('profile.edit') }}" class="btn btn-outline-secondary rounded-pill px-4">
            <i class="bi bi-gear me-1"></i> Edit Profil
        </a>
    </div>
</div>

@endsection