<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class OrderController extends Controller
{
    // 1. Menampilkan Halaman Checkout
    public function checkoutIndex()
    {
        $cart = session()->get('cart', []);
        
        if (count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Keranjang Anda kosong!');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['qty'];
        }

        return view('checkout.index', compact('cart', 'total'));
    }

    // 2. Proses Checkout & Simpan ke Database (Via WA)
    public function process(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'courier' => 'required|string',
            'payment' => 'required|string',
        ]);

        $cart = session()->get('cart', []);

        if (count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Sesi keranjang sudah habis.');
        }

        $order = DB::transaction(function () use ($request, $cart) {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['qty'];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'buyer_name' => $request->name,
                'buyer_phone' => $request->phone,
                'buyer_address' => $request->address,
                'buyer_city' => $request->city,
                'buyer_postal_code' => $request->postal_code,
                'courier' => $request->courier,
                'payment_method' => $request->payment,
                'total_price' => $total,
                'status' => 'pending'
            ]);

            foreach ($cart as $id => $item) {
                $product = Product::find($id);
                
                if (!$product || $product->stock < $item['qty']) {
                    throw new \Exception("Stok produk {$item['name']} tidak mencukupi.");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'seller_id' => $product->user_id,
                    'product_name' => $item['name'] ?? $product->title ?? $product->name,
                    'qty' => $item['qty'],
                    'price' => $item['price']
                ]);

                $product->decrement('stock', $item['qty']);
            }

            session()->forget('cart');
            return $order;
        });

        $message = "🛍️ *HALO ADMIN SELLTOBUY, SAYA INGIN MEMESAN PRODUK:*\n\n";
        $message .= "📄 *Kode Pesanan: #{$order->id}*\n\n";
        
        foreach ($order->items as $item) {
            $message .= "🛒 *{$item->product_name}*\n";
            $message .= "Jumlah: {$item->qty} x Rp " . number_format($item->price, 0, ',', '.') . "\n\n";
        }

        $message .= "💰 *Total Belanja: Rp " . number_format($order->total_price, 0, ',', '.') . "*\n\n";
        $message .= "📋 *Data Penerima:*\n";
        $message .= "• Nama: {$order->buyer_name}\n";
        $message .= "• No HP: {$order->buyer_phone}\n";
        $message .= "• Alamat: {$order->buyer_address}\n";
        $message .= "• Kota: {$order->buyer_city}\n";
        $message .= "• Kode Pos: {$order->buyer_postal_code}\n";
        $message .= "• Kurir: {$order->courier}\n";
        $message .= "• Pembayaran: {$order->payment_method}\n\n";
        $message .= "Mohon konfirmasi pesanan saya. Terima kasih! 🙏";

        $adminPhone = '6281234567890'; 
        $waLink = "https://wa.me/" . $adminPhone . "?text=" . urlencode($message);

        return redirect()->away($waLink);
    }

    // 2B. Proses Checkout Langsung (Tanpa WA, Langsung Buat Pesanan)
    public function processDirect(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'address' => 'required|string',
            'city' => 'required|string',
            'postal_code' => 'required|string',
            'courier' => 'required|string',
            'payment' => 'required|string',
        ]);

        $cart = session()->get('cart', []);

        if (count($cart) == 0) {
            return redirect()->route('cart.index')->with('error', 'Sesi keranjang sudah habis.');
        }

        $order = DB::transaction(function () use ($request, $cart) {
            $total = 0;
            foreach ($cart as $item) {
                $total += $item['price'] * $item['qty'];
            }

            $order = Order::create([
                'user_id' => auth()->id(),
                'buyer_name' => $request->name,
                'buyer_phone' => $request->phone,
                'buyer_address' => $request->address,
                'buyer_city' => $request->city,
                'buyer_postal_code' => $request->postal_code,
                'courier' => $request->courier,
                'payment_method' => $request->payment,
                'total_price' => $total,
                'status' => 'pending'
            ]);

            foreach ($cart as $id => $item) {
                $product = Product::find($id);
                
                if (!$product || $product->stock < $item['qty']) {
                    throw new \Exception("Stok produk {$item['name']} tidak mencukupi.");
                }

                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $id,
                    'seller_id' => $product->user_id,
                    'product_name' => $item['name'] ?? $product->title ?? $product->name,
                    'qty' => $item['qty'],
                    'price' => $item['price']
                ]);

                $product->decrement('stock', $item['qty']);
            }

            session()->forget('cart');
            return $order;
        });

        return redirect()->route('buyer.invoice', $order->id)->with('success', 'Pesanan berhasil dibuat! Silakan lakukan pembayaran.');
    }

    // 2C. Halaman Struk Pesanan
    public function invoice($id)
    {
        $order = Order::with('items.product', 'user')->findOrFail($id);

        if (auth()->id() !== $order->user_id && auth()->user()->role === 'buyer') {
            abort(403, 'Akses ditolak. Ini bukan pesanan Anda.');
        }

        return view('buyer.invoice', compact('order'));
    }

    // 3. Halaman Dashboard Akun Pembeli
    public function buyerDashboard()
    {
        $orders = Order::where('user_id', auth()->id())
                    ->with('items')
                    ->latest()
                    ->take(3)
                    ->get();

        // HITUNG PESANAN YANG SEDANG AKTIF (Notifikasi)
        $activeOrdersCount = Order::where('user_id', auth()->id())
                            ->whereIn('status', ['paid', 'processed', 'shipped'])
                            ->count();

        return view('buyer.dashboard', compact('orders', 'activeOrdersCount'));
    }

    // 4. Halaman Riwayat Pesanan Pembeli (Pesanan Saya)
    public function buyerOrders()
    {
        $orders = Order::where('user_id', auth()->id())
                    ->with('items.product')
                    ->latest()
                    ->get();

        return view('buyer.orders', compact('orders'));
    }

    // 5. Fungsi Upload Bukti Pembayaran
    public function uploadProof(Request $request, $id)
    {
        $request->validate([
            'payment_proof' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $order = Order::findOrFail($id);

        if ($order->user_id != auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        if ($request->hasFile('payment_proof')) {
            if ($order->payment_proof && Storage::disk('public')->exists($order->payment_proof)) {
                Storage::disk('public')->delete($order->payment_proof);
            }
            
            $path = $request->file('payment_proof')->store('proofs', 'public');
            $order->payment_proof = $path;
            $order->status = 'paid';
            $order->save();
        }

        return back()->with('success', 'Bukti pembayaran berhasil diunggah! Penjual akan segera memverifikasi.');
    }

    // 6. Fungsi Pembatalan Pesanan & Pengembalian Stok
    public function cancelOrder($id)
    {
        $order = Order::findOrFail($id);

        if ($order->user_id != auth()->id()) {
            abort(403, 'Akses ditolak.');
        }

        if (!in_array($order->status, ['pending', 'paid'])) {
            return back()->with('error', 'Pesanan tidak dapat dibatalkan karena sudah diproses/dikirim.');
        }

        DB::transaction(function () use ($order) {
            foreach ($order->items as $item) {
                $product = Product::find($item->product_id);
                if ($product) {
                    $product->increment('stock', $item->qty);
                }
            }
            $order->status = 'cancelled';
            $order->save();
        });

        return back()->with('success', 'Pesanan berhasil dibatalkan, dan stok produk telah dikembalikan.');
    }
}