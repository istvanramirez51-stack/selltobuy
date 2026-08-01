<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Seller\DashboardController as SellerDashboard;
use App\Http\Controllers\Seller\ProductController as SellerProduct;
use App\Http\Controllers\CartController;

// 1. HALAMAN UTAMA & DETAIL PRODUK (Publik)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/product/{slug}', [HomeController::class, 'show'])->name('products.show');

// Halaman Toko Penjual (Publik) - DIPINDAHKAN KE SINI
Route::get('/toko/{id}', [HomeController::class, 'storefront'])->name('seller.store');

// 2. GROUP AKSES PERLU LOGIN
Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('/dashboard', function () {
        $role = Auth::user()->role;
        if ($role === 'admin') {
            return redirect()->route('admin.dashboard');
        } elseif ($role === 'seller') {
            return redirect()->route('seller.dashboard');
        }
        return redirect()->route('buyer.dashboard'); 
    })->name('dashboard');

    // Profil User
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Ulasan & Laporan Produk
    Route::post('/product/{id}/review', [HomeController::class, 'storeReview'])->name('reviews.store');
    Route::post('/product/{id}/report', [HomeController::class, 'storeReport'])->name('reports.product');

    // Fitur Chat Direct
    Route::get('/chats', [ChatController::class, 'index'])->name('chats.index');
    Route::get('/chats/{receiverId}', [ChatController::class, 'show'])->name('chats.show');
    Route::post('/chats', [ChatController::class, 'store'])->name('chats.store');

    // === ROUTE KERANJANG ===
    Route::get('/keranjang', [CartController::class, 'index'])->name('cart.index');
    Route::post('/keranjang/tambah', [CartController::class, 'store'])->name('cart.store');
    Route::patch('/keranjang/update', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/keranjang/hapus/{id}', [CartController::class, 'destroy'])->name('cart.destroy');

    // === ROUTE CHECKOUT KERANJANG ===
    Route::get('/checkout', [OrderController::class, 'checkoutIndex'])->name('checkout.index');
    Route::post('/checkout/process', [OrderController::class, 'process'])->name('checkout.process');
    Route::post('/checkout/process-direct', [OrderController::class, 'processDirect'])->name('checkout.processDirect');
    Route::get('/struk-pesanan/{id}', [OrderController::class, 'invoice'])->name('buyer.invoice');
    Route::post('/pesanan-saya/{id}/upload-proof', [OrderController::class, 'uploadProof'])->name('buyer.uploadProof');

    // === ROUTE WISHLIST ===
    Route::get('/wishlist', [App\Http\Controllers\WishlistController::class, 'index'])->name('wishlist.index');
    Route::post('/wishlist/tambah', [App\Http\Controllers\WishlistController::class, 'store'])->name('wishlist.store');
    Route::delete('/wishlist/hapus/{id}', [App\Http\Controllers\WishlistController::class, 'destroy'])->name('wishlist.destroy');

    // === ROUTE PEMBELI ===
    Route::get('/akun', [OrderController::class, 'buyerDashboard'])->name('buyer.dashboard');
    Route::get('/pesanan-saya', [OrderController::class, 'buyerOrders'])->name('buyer.orders');
    Route::post('/pesanan-saya/{id}/cancel', [OrderController::class, 'cancelOrder'])->name('buyer.cancelOrder');

    // Khusus Admin
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
        
        // Kelola User (CRUD)
        Route::get('/users', [AdminDashboard::class, 'users'])->name('users.index');
        Route::patch('/users/{id}/role', [AdminDashboard::class, 'updateRole'])->name('users.updateRole');
        Route::delete('/users/{id}', [AdminDashboard::class, 'destroyUser'])->name('users.destroy');
        
        // Kelola Produk
        Route::get('/products', [AdminDashboard::class, 'products'])->name('products.index');
        Route::delete('/products/{id}', [AdminDashboard::class, 'destroyProduct'])->name('products.destroy');

        // Laporan Masuk
        Route::get('/reports', [AdminDashboard::class, 'reports'])->name('reports.index');
        Route::patch('/reports/{id}/resolve', [AdminDashboard::class, 'resolveReport'])->name('reports.resolve');
    });

    // Khusus Seller
    Route::middleware(['role:seller'])->prefix('seller')->name('seller.')->group(function () {
        Route::get('/dashboard', [SellerDashboard::class, 'index'])->name('dashboard');
        Route::resource('products', SellerProduct::class);
        
        // === ROUTE PESANAN MASUK PENJUAL ===
        Route::get('/pesanan', [SellerDashboard::class, 'orders'])->name('orders.index');
        Route::patch('/pesanan/{id}/update-status', [SellerDashboard::class, 'updateStatus'])->name('orders.updateStatus');
        
        // ROUTE AJAX NOTIF REAL-TIME
        Route::get('/notif-count', [SellerDashboard::class, 'getNotifCount'])->name('notif.count');
    });
});

require __DIR__.'/auth.php';