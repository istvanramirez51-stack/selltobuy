<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Struk Pesanan #{{ $order->id }} — selltobuy</title>
    <link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --brand-dark: #0f172a;
            --brand-cyan: #0ea5e9;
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
            padding: 2rem 1rem;
        }

        .invoice-container {
            max-width: 500px;
            margin: 0 auto;
        }

        .clay-card {
            background: var(--clay-surface);
            border-radius: 24px;
            padding: 2rem;
            box-shadow: 8px 8px 16px var(--clay-shadow-dark), -8px -8px 16px var(--clay-shadow-light);
            border: none;
        }

        .status-badge {
            display: inline-block; padding: 0.5rem 1.5rem; border-radius: 50rem;
            font-size: 0.85rem; font-weight: 700; margin-bottom: 1.5rem;
            background: #fef3c7; color: #d97706;
            box-shadow: inset 2px 2px 4px rgba(0,0,0,0.05);
        }

        .invoice-header {
            text-align: center; margin-bottom: 2rem;
            border-bottom: 2px dashed #e2e8f0; padding-bottom: 1.5rem;
        }
        .invoice-header h4 { font-weight: 800; color: var(--clay-text); margin: 0; }
        .invoice-header p { color: var(--clay-text-muted); font-size: 0.85rem; margin: 0; }

        .invoice-row {
            display: flex; justify-content: space-between;
            margin-bottom: 0.5rem; font-size: 0.9rem;
        }
        .invoice-row .label { color: var(--clay-text-muted); }
        .invoice-row .value { font-weight: 600; color: var(--clay-text); text-align: right; }

        .item-list {
            background: var(--bg-body);
            border-radius: 16px;
            padding: 1rem;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            margin: 1.5rem 0;
        }
        .item-row {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 0.75rem; padding-bottom: 0.75rem; border-bottom: 1px solid #e2e8f0;
        }
        .item-row:last-child { border-bottom: none; margin-bottom: 0; padding-bottom: 0; }
        .item-name { font-weight: 600; font-size: 0.9rem; }
        .item-qty { font-size: 0.75rem; color: var(--clay-text-muted); }

        .total-box {
            background: var(--brand-cyan); color: #fff;
            border-radius: 16px; padding: 1.25rem;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
            display: flex; justify-content: space-between; align-items: center;
            margin-top: 1.5rem;
        }
        .total-box .label { font-size: 0.9rem; opacity: 0.9; }
        .total-box .amount { font-size: 1.5rem; font-weight: 800; }

        .btn-clay-cyan {
            background: var(--brand-cyan); color: #fff;
            font-weight: 700; border: none;
            padding: 0.85rem; border-radius: 16px;
            box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
            transition: all 0.2s; text-decoration: none; display: block; text-align: center; width: 100%;
        }
        .btn-clay-cyan:hover { background: #0284c7; color: #fff; transform: translateY(-2px); }
        
        .btn-clay-outline {
            background: var(--bg-body); color: var(--clay-text);
            font-weight: 600; text-decoration: none;
            padding: 0.85rem; border-radius: 16px; border: none;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            display: block; text-align: center; width: 100%;
        }

        .upload-box {
            background: var(--bg-body);
            border-radius: 16px;
            padding: 1.5rem;
            box-shadow: inset 3px 3px 6px var(--clay-shadow-dark), inset -3px -3px 6px var(--clay-shadow-light);
            margin-top: 1.5rem;
        }

        @media print {
            body { background: #fff; padding: 0; }
            .no-print { display: none !important; }
            .clay-card { box-shadow: none; border: 1px solid #000; }
        }
    </style>
</head>
<body>

<div class="invoice-container">
    <div class="clay-card">
        
        <div class="text-center">
            @if($order->status == 'pending')
                <span class="status-badge" style="background: #fef3c7; color: #d97706;">
                    <i class="bi bi-clock-history me-1"></i> Menunggu Pembayaran
                </span>
            @elseif($order->status == 'paid')
                <span class="status-badge" style="background: #dbeafe; color: #2563eb;">
                    <i class="bi bi-hourglass-split me-1"></i> Menunggu Verifikasi Penjual
                </span>
            @elseif($order->status == 'processed')
                <span class="status-badge" style="background: #dbeafe; color: #2563eb;">
                    <i class="bi bi-box-seam me-1"></i> Pesanan Diproses
                </span>
            @elseif($order->status == 'shipped')
                <span class="status-badge" style="background: #d1fae5; color: #059669;">
                    <i class="bi bi-truck me-1"></i> Pesanan Dikirim
                </span>
            @elseif($order->status == 'cancelled')
                <span class="status-badge" style="background: #fee2e2; color: #dc2626;">
                    <i class="bi bi-x-circle me-1"></i> Pesanan Dibatalkan
                </span>
            @endif
        </div>

        <div class="invoice-header">
            <h4>selltobuy</h4>
            <p>Marketplace Mahasiswa</p>
            <div class="mt-2">
                <small class="text-muted">No. Pesanan</small>
                <h5 class="fw-bold" style="color: var(--brand-cyan);">#{{ $order->id }}</h5>
                <small class="text-muted">{{ $order->created_at->format('d M Y, H:i') }} WIB</small>
            </div>
        </div>

        <div class="mb-3">
            <div class="invoice-row">
                <span class="label">Pembeli</span>
                <span class="value">{{ $order->buyer_name }}</span>
            </div>
            <div class="invoice-row">
                <span class="label">No. HP</span>
                <span class="value">{{ $order->buyer_phone }}</span>
            </div>
            <div class="invoice-row">
                <span class="label">Alamat</span>
                <span class="value" style="max-width: 250px;">{{ $order->buyer_address }}, {{ $order->buyer_city }}, {{ $order->buyer_postal_code }}</span>
            </div>
            <div class="invoice-row">
                <span class="label">Kurir</span>
                <span class="value">{{ $order->courier }}</span>
            </div>
            <div class="invoice-row">
                <span class="label">Pembayaran</span>
                <span class="value">{{ $order->payment_method }}</span>
            </div>
        </div>

        <div class="item-list">
            @foreach($order->items as $item)
            <div class="item-row">
                <div>
                    <div class="item-name">{{ $item->product_name }}</div>
                    <div class="item-qty">{{ $item->qty }} x Rp {{ number_format($item->price, 0, ',', '.') }}</div>
                </div>
                <div class="fw-bold">Rp {{ number_format($item->qty * $item->price, 0, ',', '.') }}</div>
            </div>
            @endforeach
        </div>

        <div class="total-box">
            <span class="label">Total Pembayaran</span>
            <span class="amount">Rp {{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>

        {{-- BAGIAN UPLOAD BUKTI BAYAR --}}
        @if($order->status == 'pending')
        <div class="alert alert-warning mt-4 mb-2 d-flex align-items-center" style="border-radius: 12px;">
            <i class="bi bi-exclamation-triangle-fill me-2"></i>
            <span class="small">Silakan lakukan pembayaran dan upload bukti transfer di bawah ini.</span>
        </div>

        <div class="upload-box no-print">
            <form action="{{ route('buyer.uploadProof', $order->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <label class="fw-bold small d-block mb-2" style="color: var(--clay-text);">Upload Bukti Pembayaran (Max 2MB)</label>
                <input type="file" name="payment_proof" class="form-control mb-3" accept="image/*" required>
                <button type="submit" class="btn btn-clay-cyan">
                    <i class="bi bi-cloud-upload me-1"></i> Kirim Bukti Bayar
                </button>
            </form>
        </div>

        @elseif($order->status == 'paid')
        <div class="alert alert-info mt-4 mb-2 d-flex align-items-center" style="border-radius: 12px; background: #eff6ff; color: #2563eb;">
            <i class="bi bi-hourglass-split me-2"></i>
            <span class="small">Bukti pembayaran telah dikirim. Menunggu verifikasi dari penjual.</span>
        </div>
        
        <div class="text-center mt-3 mb-4 no-print">
            <img src="{{ asset('storage/' . $order->payment_proof) }}" alt="Bukti Pembayaran" style="max-width: 200px; border-radius: 12px; border: 3px solid #fff; box-shadow: 0 4px 12px rgba(0,0,0,0.1);">
        </div>
        @endif

        <div class="d-grid gap-2 mt-4 no-print">
            <a href="javascript:window.print()" class="btn btn-clay-outline">
                <i class="bi bi-printer me-1"></i> Cetak / Simpan Struk
            </a>
            <a href="{{ route('buyer.orders') }}" class="btn btn-clay-cyan">
                <i class="bi bi-bag-check me-1"></i> Lihat Riwayat Pesanan
            </a>

            {{-- TOMBAH INI: Tombol Batalkan Pesanan --}}
            @if(in_array($order->status, ['pending', 'paid']))
            <form action="{{ route('buyer.cancelOrder', $order->id) }}" method="POST" onsubmit="return confirm('Yakin batalkan pesanan ini? Stok akan dikembalikan ke penjual.');">
                @csrf
                <button type="submit" class="btn btn-danger w-100" style="border-radius: 16px; padding: 0.85rem; font-weight: 600;">
                    <i class="bi bi-x-circle me-1"></i> Batalkan Pesanan
                </button>
            </form>
            @endif
        </div>

    </div>
</div>

</body>
</html>