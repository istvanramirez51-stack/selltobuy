@extends('layouts.seller')

@section('title', 'Pesanan Masuk - selltobuy')
<link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
@section('content')
<div class="container-fluid p-4">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h3 class="fw-bold text-dark m-0">Pesanan Masuk</h3>
            <small class="text-muted">Kelola pesanan yang masuk dari pembeli</small>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 rounded-4 mb-4" style="background: #d1fae5; color: #059669;">
            <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
        </div>
    @endif

    @forelse($orders as $order)
    <div class="card border-0 shadow-sm rounded-4 p-4 mb-4" style="background: #fff;">
        <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
            <div>
                <span class="text-muted small">Kode Pesanan: <strong class="text-dark">#{{ $order->id }}</strong></span><br>
                <span class="text-muted small">Pembeli: <strong class="text-dark">{{ $order->buyer_name }}</strong> ({{ $order->buyer_phone }})</span><br>
                <span class="text-muted small">Tanggal: {{ $order->created_at->format('d M Y, H:i') }}</span>
            </div>
            
            @if($order->status == 'pending')
                <span class="badge bg-warning text-dark px-3 py-2 rounded-pill">Menunggu Pembayaran</span>
            @elseif($order->status == 'paid')
                <span class="badge bg-info text-dark px-3 py-2 rounded-pill">Bukti Bayar Diterima</span>
            @elseif($order->status == 'processed')
                <span class="badge bg-primary px-3 py-2 rounded-pill">Diproses</span>
            @elseif($order->status == 'shipped')
                <span class="badge bg-success px-3 py-2 rounded-pill">Dikirim</span>
            @elseif($order->status == 'completed')
                <span class="badge bg-secondary px-3 py-2 rounded-pill">Selesai</span>
            @endif
        </div>

        <div class="row mb-3">
            <div class="col-md-6">
                <h6 class="fw-bold text-dark mb-2">Detail Produk:</h6>
                <ul class="list-unstyled">
                    @foreach($order->items as $item)
                        @if($item->seller_id == auth()->id())
                        <li class="mb-2 d-flex justify-content-between border-bottom pb-2">
                            <span>{{ $item->product_name }} <small class="text-muted">({{ $item->qty }}x)</small></span>
                            <span class="fw-semibold text-dark">Rp {{ number_format($item->price * $item->qty, 0, ',', '.') }}</span>
                        </li>
                        @endif
                    @endforeach
                </ul>
            </div>
            <div class="col-md-6">
                <h6 class="fw-bold text-dark mb-2">Alamat Pengiriman:</h6>
                <div class="bg-light p-3 rounded-3 border" style="font-size: 0.9rem;">
                    <p class="mb-1 text-muted">{{ $order->buyer_address }}</p>
                    <p class="mb-1 text-muted">{{ $order->buyer_city }}, {{ $order->buyer_postal_code }}</p>
                    <p class="mb-0 text-dark fw-semibold">Kurir: {{ $order->courier }}</p>
                </div>
                @if($order->tracking_number)
                    <div class="mt-2 alert alert-success border-0 rounded-3 py-2 small">
                        <i class="bi bi-check-circle-fill me-1"></i> No Resi: <strong>{{ $order->tracking_number }}</strong>
                    </div>
                @endif
            </div>
        </div>

        <hr class="my-3">

        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div class="fs-5 fw-bold text-dark">Total: <span class="text-primary">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span></div>
            
            <div class="d-flex gap-2">
                @if($order->status == 'pending')
                    <span class="text-muted small align-self-center">Menunggu pembeli bayar...</span>
                
                @elseif($order->status == 'paid')
                    <a href="{{ asset('storage/' . $order->payment_proof) }}" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
                        <i class="bi bi-image"></i> Lihat Bukti Bayar
                    </a>
                    <form action="{{ route('seller.orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="processed">
                        <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">
                            <i class="bi bi-check2-circle"></i> Verifikasi & Proses
                        </button>
                    </form>

                @elseif($order->status == 'processed')
                    <button type="button" class="btn btn-success btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#resiModal{{ $order->id }}">
                        <i class="bi bi-truck"></i> Input No. Resi
                    </button>

                @elseif($order->status == 'shipped')
                    <form action="{{ route('seller.orders.updateStatus', $order->id) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <input type="hidden" name="status" value="completed">
                        <button type="submit" class="btn btn-secondary btn-sm rounded-pill px-3">
                            <i class="bi bi-check2-all"></i> Pesanan Selesai
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    {{-- Modal Input Resi --}}
    <div class="modal fade" id="resiModal{{ $order->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <form action="{{ route('seller.orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="shipped">
                <div class="modal-content rounded-4 border-0 shadow">
                    <div class="modal-header border-0">
                        <h5 class="modal-title fw-bold">Input Nomor Resi</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <label class="form-label small fw-bold text-muted">Nomor Resi Pengiriman</label>
                        <input type="text" name="tracking_number" class="form-control rounded-3" placeholder="Masukkan nomor resi kurir" required>
                    </div>
                    <div class="modal-footer border-0">
                        <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success rounded-pill px-4">Kirim & Update Status</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @empty
    <div class="text-center py-5 bg-white rounded-4 shadow-sm">
        <i class="bi bi-inbox fs-1 text-muted opacity-50"></i>
        <h5 class="mt-3 text-dark">Belum ada pesanan masuk</h5>
        <p class="small text-muted">Pesanan dari pembeli akan muncul di sini.</p>
    </div>
    @endforelse
</div>
@endsection