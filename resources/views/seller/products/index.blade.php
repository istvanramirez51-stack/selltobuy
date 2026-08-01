@extends('layouts.seller')

@section('title', 'Kelola Produk - selltobuy')

@section('content')
<link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
<div class="d-flex align-items-center justify-content-between mb-4">
    <div>
        <h4 class="fw-bold text-dark m-0">Kelola Produk Saya</h4>
        <small class="text-muted">Daftar semua produk barang/jasa yang kamu jual</small>
    </div>
    <a href="{{ route('seller.products.create') }}" class="btn btn-info text-dark fw-bold rounded-pill px-4 shadow-sm">
        <i class="bi bi-plus-lg me-1"></i> Tambah Produk
    </a>
</div>

@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 mb-4" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4 overflow-hidden bg-white">
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th class="ps-4">Produk</th>
                    <th>Kategori</th>
                    <th>Harga</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                    <tr>
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center gap-3">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}"
                                         style="width:50px;height:50px;object-fit:cover;border-radius:0.5rem;"
                                         class="shadow-sm" alt="{{ $product->name }}">
                                @else
                                    <div style="width:50px;height:50px;border-radius:0.5rem;"
                                         class="bg-light d-flex align-items-center justify-content-center text-muted">
                                        <i class="bi bi-image"></i>
                                    </div>
                                @endif
                                <div>
                                    <strong class="text-dark d-block">{{ $product->name ?? $product->title }}</strong>
                                    <small class="text-muted">Slug: {{ $product->slug }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info bg-opacity-10 text-info fw-semibold px-3 py-1 rounded-pill">
                                {{ is_object($product->category) ? ($product->category->name ?? 'Umum') : ($product->category ?? 'Umum') }}
                            </span>
                        </td>
                        <td>
                            <strong class="text-primary">Rp {{ number_format($product->price, 0, ',', '.') }}</strong>
                        </td>
                        <td class="text-center">
                            <div class="d-flex align-items-center justify-content-center gap-2">
                                <a href="{{ route('seller.products.edit', $product->id) }}"
                                   class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="bi bi-pencil-square me-1"></i> Edit
                                </a>
                                <form action="{{ route('seller.products.destroy', $product->id) }}" method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus produk ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        <i class="bi bi-trash me-1"></i> Hapus
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="bi bi-box-seam fs-1 d-block mb-2 opacity-50"></i>
                            <h6>Belum Ada Produk</h6>
                            <p class="small text-muted mb-3">Kamu belum memasukkan produk apapun untuk dijual.</p>
                            <a href="{{ route('seller.products.create') }}"
                               class="btn btn-sm btn-info text-dark fw-bold rounded-pill px-4">
                                Tambah Sekarang
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection