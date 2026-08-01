@extends('layouts.seller')

@section('title', 'Dashboard Seller - selltobuy')
<link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
@section('content')
<div class="p-4 mb-4 text-white rounded-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);">
    <h2 class="fw-bold mb-2">Selamat Datang di SellToBuy, {{ auth()->user()->name ?? 'Penjual' }}! 👋</h2>
    <p class="text-white-50 mb-3" style="max-width: 550px;">
        Kelola produk, pantau pesan pelanggan, dan tingkatkan penjualan toko Anda langsung dari dasbor ini.
    </p>
    <a href="{{ route('seller.products.create') }}" class="btn btn-info text-dark fw-bold rounded-pill px-4">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk Baru
    </a>
</div>

<h5 class="fw-bold text-dark mb-3">Ringkasan Performa</h5>

<div class="row g-3 mb-4">
    <div class="col-6 col-xl-3">
        <div class="card card-custom p-4 h-100">
            <div class="d-flex align-items-center justify-content-between">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Total Produk</span>
                    <h2 class="fw-bold text-dark m-0">{{ $totalProducts ?? 0 }}</h2>
                </div>
                <div class="p-3 bg-primary bg-opacity-10 text-primary rounded-3">
                    <i class="bi bi-box-seam fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <a href="{{ route('seller.orders.index') }}" class="text-decoration-none">
            <div class="card card-custom p-4 h-100" style="background-color: #fffbeb; border: 2px solid #fbbf24;">
                <div class="d-flex align-items-center justify-content-between">
                    <div>
                        <span class="text-muted small fw-semibold d-block mb-1">Perlu Diproses</span>
                        <h2 class="fw-bold m-0" style="color: #d97706;">{{ $newOrdersCount ?? 0 }}</h2>
                    </div>
                    <div class="p-3 rounded-3" style="background-color: #fef3c7;">
                        <i class="bi bi-bag-check-fill fs-4" style="color: #d97706;"></i>
                    </div>
                </div>
            </div>
        </a>
    </div>

    <div class="col-12 col-xl-6">
        <div class="card card-custom p-4 h-100 border border-success">
            <div class="d-flex justify-content-between align-items-start h-100">
                <div>
                    <span class="text-muted small fw-semibold d-block mb-1">Total Pendapatan</span>
                    <h4 class="fw-bold text-success m-0">Rp {{ number_format($totalRevenue ?? 0, 0, ',', '.') }}</h4>
                    <div class="mt-3 d-flex gap-4">
                        <div>
                            <span class="text-muted d-block small">Proses</span>
                            <span class="fw-bold text-dark small">Rp {{ number_format($pendingRevenue ?? 0, 0, ',', '.') }}</span>
                        </div>
                        <div>
                            <span class="text-muted d-block small">Selesai</span>
                            <span class="fw-bold text-dark small">Rp {{ number_format($completedRevenue ?? 0, 0, ',', '.') }}</span>
                        </div>
                    </div>
                </div>
                <div class="p-3 bg-success bg-opacity-10 text-success rounded-3">
                    <i class="bi bi-cash-stack fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="card card-custom p-4 h-100">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-graph-up me-2 text-primary"></i>Grafik Pendapatan 7 Hari</h6>
            <div style="height: 280px;">
                <canvas id="salesChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card card-custom p-4 h-100 border border-danger">
            <h6 class="fw-bold text-danger mb-3"><i class="bi bi-exclamation-triangle-fill me-2"></i>Peringatan Stok Menipis</h6>
            @if($lowStocks->count() > 0)
                <ul class="list-unstyled m-0">
                    @foreach($lowStocks as $prod)
                    <li class="d-flex justify-content-between align-items-center mb-2 pb-2 border-bottom">
                        <span class="small text-dark text-truncate" style="max-width: 150px;">{{ $prod->name ?? $prod->title }}</span>
                        <span class="badge bg-danger rounded-pill">Sisa {{ $prod->stock }}</span>
                    </li>
                    @endforeach
                </ul>
            @else
                <div class="text-center py-4">
                    <i class="bi bi-check-circle-fill text-success fs-3"></i>
                    <p class="small text-muted mt-2 mb-0">Semua stok aman.</p>
                </div>
            @endif
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const salesLabels = {!! json_encode($activityDays ?? ["Senin", "Selasa", "Rabu", "Kamis", "Jumat", "Sabtu", "Minggu"]) !!};
        const salesCounts = {!! json_encode($revenueCounts ?? [0, 0, 0, 0, 0, 0, 0]) !!}; // Menggunakan revenueCounts

        const categoryLabels = {!! json_encode($categoryNames ?? ["Pakaian", "Elektronik", "Lainnya"]) !!};
        const categoryCounts = {!! json_encode($categoryCounts ?? [0, 0, 0]) !!};

        const salesCanvas = document.getElementById('salesChart');
        if (salesCanvas) {
            new Chart(salesCanvas.getContext('2d'), {
                type: 'line',
                data: {
                    labels: salesLabels,
                    datasets: [{
                        label: 'Pendapatan (Rp)',
                        data: salesCounts,
                        borderColor: '#0ea5e9',
                        backgroundColor: 'rgba(14, 165, 233, 0.1)',
                        fill: true,
                        tension: 0.4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: { 
                        legend: { display: false },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    let value = context.raw;
                                    return 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
                                }
                            }
                        }
                    }
                }
            });
        }
    });
</script>
@endpush