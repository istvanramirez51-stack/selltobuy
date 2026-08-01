@extends('layouts.seller')

@section('title', 'Edit Produk - selltobuy')

@section('content')
<link rel="icon" type="image/x-icon" href="{{ asset('selltobuy.ico') }}">
<div class="container-fluid p-4 mb-4 d-flex align-items-center justify-content-between">
    <div>
        <h3 class="fw-bold text-dark m-0">Edit Informasi Produk</h3>
        <small class="text-muted">Perbarui detail barang atau jasa yang kamu tawarkan</small>
    </div>
    <a href="{{ route('seller.products.index') }}" class="btn btn-light rounded-pill px-4 btn-sm shadow-sm d-none d-md-inline-block">
        <i class="bi bi-arrow-left me-1"></i> Kembali
    </a>
</div>

<div class="container-fluid px-4 pb-5">
    <div class="row justify-content-center">
        <div class="col-lg-8 col-xl-7">

            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show rounded-4 small mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Gagal Menyimpan:</strong>
                    <ul class="mb-0 mt-1 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            <style>
                .clay-card-form {
                    background: #ffffff;
                    border-radius: 24px;
                    padding: 2rem;
                    box-shadow: 8px 8px 16px rgba(148, 163, 184, 0.25), -8px -8px 16px rgba(255, 255, 255, 0.95);
                    border: none;
                }
                .clay-input {
                    background: #eef2f6;
                    border: 1px solid transparent;
                    border-radius: 12px;
                    box-shadow: inset 3px 3px 6px rgba(148, 163, 184, 0.25), inset -3px -3px 6px rgba(255, 255, 255, 0.95);
                    padding: 0.75rem 1rem;
                    color: #334155;
                    width: 100%;
                }
                .clay-input:focus {
                    box-shadow: inset 3px 3px 6px rgba(148, 163, 184, 0.25), inset -3px -3px 6px rgba(255, 255, 255, 0.95);
                    border-color: #0ea5e9;
                    outline: none;
                }
                .btn-clay-cyan {
                    background: #0ea5e9; color: #fff;
                    font-weight: 700; border: none;
                    padding: 0.85rem; border-radius: 16px;
                    box-shadow: 4px 4px 8px rgba(14, 165, 233, 0.3);
                    transition: all 0.2s; touch-action: manipulation;
                }
                .btn-clay-cyan:hover { background: #0284c7; color: #fff; transform: translateY(-2px); }
                
                .img-preview-box {
                    width: 100%; height: 200px; margin-top: 0.5rem;
                    background: #eef2f6; border-radius: 16px; overflow: hidden;
                    display: flex; align-items: center; justify-content: center;
                    box-shadow: inset 3px 3px 6px rgba(148, 163, 184, 0.25), inset -3px -3px 6px rgba(255, 255, 255, 0.95);
                    color: #94a3b8;
                }
                .img-preview-box img { width: 100%; height: 100%; object-fit: cover; }
            </style>

            <div class="clay-card-form">
                <form action="{{ route('seller.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small mb-2">Nama Produk / Jasa</label>
                        <input type="text" name="name" class="clay-input" value="{{ old('name', $product->name ?? $product->title) }}" required>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small mb-2">Kategori</label>
                            <select name="category_id" class="clay-input" required>
                                @if(isset($categories))
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat->id }}" {{ ($product->category_id == $cat->id) ? 'selected' : '' }}>{{ $cat->name }}</option>
                                    @endforeach
                                @else
                                    <option value="1">Umum</option>
                                @endif
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small mb-2">Harga (Rp)</label>
                            <input type="number" name="price" class="clay-input" value="{{ old('price', $product->price) }}" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-dark small mb-2">Stok Barang</label>
                            <input type="number" name="stock" class="clay-input" min="0" value="{{ old('stock', $product->stock ?? 1) }}" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold text-dark small mb-2">Deskripsi Produk</label>
                        <textarea name="description" rows="4" class="clay-input" required>{{ old('description', $product->description) }}</textarea>
                    </div>

                    <div class="mb-4">
                        <label class="form-label fw-semibold text-dark small mb-2">Foto Produk</label>
                        <input type="file" name="image" id="imageInput" class="form-control clay-input" accept="image/*" onchange="previewImage(event)">
                        <div class="img-preview-box" id="imagePreviewBox">
                            @if(!empty($product->image))
                                <img src="{{ asset('storage/' . $product->image) }}" alt="Preview Produk">
                            @else
                                <span><i class="bi bi-image fs-1 me-2"></i> Preview Foto</span>
                            @endif
                        </div>
                        <small class="text-muted d-block mt-2" style="font-size: 0.75rem;">Biarkan kosong jika tidak ingin mengubah foto.</small>
                    </div>

                    <div class="d-grid">
                        <button type="submit" class="btn btn-clay-cyan">
                            <i class="bi bi-check-lg me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>

        </div>
    </div>
</div>

<script>
    function previewImage(event) {
        const input = event.target;
        const previewBox = document.getElementById('imagePreviewBox');
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                previewBox.innerHTML = '<img src="' + e.target.result + '" alt="Preview">';
            };
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>

@endsection