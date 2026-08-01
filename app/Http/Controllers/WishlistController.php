<?php

namespace App\Http\Controllers;

use App\Models\Wishlist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WishlistController extends Controller
{
    // Menampilkan halaman wishlist
    public function index()
    {
        $wishlists = Wishlist::where('user_id', Auth::id())
                    ->with('product.category')
                    ->latest()
                    ->get();

        return view('buyer.wishlist', compact('wishlists'));
    }

    // Menyimpan produk ke wishlist (AJAX)
    public function store(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id'
        ]);

        // Cek jika produk sudah ada di wishlist, jangan dobel
        $existing = Wishlist::where('user_id', Auth::id())
                            ->where('product_id', $request->product_id)
                            ->first();

        if ($existing) {
            return response()->json(['success' => 'Produk sudah ada di wishlist Anda!']);
        }

        Wishlist::create([
            'user_id' => Auth::id(),
            'product_id' => $request->product_id
        ]);

        return response()->json(['success' => 'Produk berhasil ditambahkan ke wishlist!']);
    }

    // Menghapus produk dari wishlist
    public function destroy($id)
    {
        $wishlist = Wishlist::where('user_id', Auth::id())->where('product_id', $id)->firstOrFail();
        $wishlist->delete();

        return back()->with('success', 'Produk dihapus dari wishlist.');
    }
}