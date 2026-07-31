<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class CartController extends Controller
{
    public function index()
    {
        $cart = session()->get('cart', []);
        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        return view('cart.index', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $product = Product::with('seller')->findOrFail($request->id);
        $cart = session()->get('cart', []);

        if(isset($cart[$request->id])) {
            $cart[$request->id]['qty']++;
        } else {
            $cart[$request->id] = [
                "name" => $product->name ?? $product->title, // PERBAIKAN DI SINI
                "qty" => $request->qty ?? 1,
                "price" => $product->price,
                "image" => $product->image ?? null,
                "store_name" => $product->seller->name ?? $product->user->name ?? 'Toko selltobuy'
            ];
        }

        session()->put('cart', $cart);

        // Jika request via AJAX (Fetch API)
        if ($request->ajax() || $request->wantsJson()) {
            $cartCount = count($cart);
            return response()->json([
                'success' => 'Produk berhasil ditambahkan ke keranjang!',
                'cartCount' => $cartCount
            ]);
        }

        return redirect()->route('cart.index')->with('success', 'Produk berhasil ditambahkan ke keranjang!');
    }

    public function update(Request $request)
    {
        $cart = session()->get('cart', []);
        
        if($request->id && isset($cart[$request->id]) && $request->qty > 0){
            $cart[$request->id]["qty"] = $request->qty;
            session()->put('cart', $cart);
            return response()->json(['success' => 'Jumlah barang diperbarui']);
        }
        
        return response()->json(['error' => 'Gagal memperbarui'], 400);
    }

    public function destroy($id)
    {
        $cart = session()->get('cart', []);
        
        if(isset($cart[$id])) {
            unset($cart[$id]);
            session()->put('cart', $cart);
        }
        
        return redirect()->route('cart.index')->with('success', 'Barang berhasil dihapus dari keranjang.');
    }
}