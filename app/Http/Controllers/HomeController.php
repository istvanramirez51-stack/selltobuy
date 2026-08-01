<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use App\Models\Report;
use App\Models\User; // TAMBAHKAN INI
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::all();

        $query = Product::with('category', 'seller')->where('status', 'active');

        // Filter Kategori
        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        // Pencarian
        if ($request->has('search') && $request->search != '') {
            $query->where('title', 'like', '%' . $request->search . '%')
                  ->orWhere('name', 'like', '%' . $request->search . '%');
        }

        // SORTIR PRODUK
        switch ($request->sort) {
            case 'price_asc':
                $query->orderBy('price', 'asc');
                break;
            case 'price_desc':
                $query->orderBy('price', 'desc');
                break;
            case 'newest':
                $query->latest();
                break;
            default:
                $query->latest(); // Default urutan terbaru
        }

        $products = $query->paginate(12);

        $promotedProducts = Product::with('category', 'seller')
            ->where('status', 'active')
            ->where('is_promoted', true)
            ->take(4)
            ->get();

        return view('welcome', compact('products', 'promotedProducts', 'categories'));
    }

    // Detail Produk
    public function show($slug)
    {
        $product = Product::with(['category', 'seller', 'reviews.user'])
            ->where('slug', $slug)
            ->firstOrFail();

        $avgRating = $product->reviews()->avg('rating') ?: 0;

        return view('products.show', compact('product', 'avgRating'));
    }

    // Simpan Ulasan / Rating
    public function storeReview(Request $request, $id)
    {
        $request->validate([
            'rating'  => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:500',
        ]);

        Review::create([
            'product_id' => $id,
            'user_id'    => Auth::id(),
            'rating'     => $request->rating,
            'comment'    => $request->comment,
        ]);

        return back()->with('success', 'Ulasan berhasil ditambahkan!');
    }

    // Laporan Produk
    public function storeReport(Request $request, $id)
    {
        $request->validate([
            'reason' => 'required|string|max:255',
        ]);

        $existingReport = Report::where('product_id', $id)->where('user_id', auth()->id())->first();
        if ($existingReport) {
            return back()->with('error', 'Anda sudah pernah melaporkan produk ini.');
        }

        Report::create([
            'product_id' => $id,
            'user_id' => auth()->id(),
            'reason' => $request->reason,
            'status' => 'pending'
        ]);

        return back()->with('success', 'Laporan Anda telah dikirim ke Admin. Terima kasih.');
    }

    // Halaman Toko Penjual
    public function storefront($id)
    {
        $seller = User::findOrFail($id);
        $products = Product::where('user_id', $id)
                    ->where('status', 'active')
                    ->latest()
                    ->get();

        return view('storefront', compact('seller', 'products'));
    }
}