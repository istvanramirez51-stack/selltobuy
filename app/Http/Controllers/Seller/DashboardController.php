<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Chat;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $sellerId = Auth::id();

        // 1. Statistik Kartu Dasar
        $totalProducts = Product::where('user_id', $sellerId)->count();
        $chatsCount = Chat::where('receiver_id', $sellerId)->count(); 

        // Hitung Pesanan yang perlu diproses (Status Paid)
        $newOrdersCount = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', function($q) {
                $q->where('status', 'paid');
            })->count();

        // 2. Hitung Pendapatan
        // Pendapatan Proses (Paid & Processed & Shipped)
        $pendingRevenue = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', function($q) {
                $q->whereIn('status', ['paid', 'processed', 'shipped']);
            })->sum(DB::raw('qty * price'));

        // Pendapatan Selesai (Completed)
        $completedRevenue = OrderItem::where('seller_id', $sellerId)
            ->whereHas('order', function($q) {
                $q->where('status', 'completed');
            })->sum(DB::raw('qty * price'));

        $totalRevenue = $pendingRevenue + $completedRevenue;

        // 3. Peringatan Stok Menipis (Stok <= 5)
        $lowStocks = Product::where('user_id', $sellerId)
                    ->where('stock', '<=', 5)
                    ->orderBy('stock', 'asc')
                    ->get();

        // 4. Data Grafik Pendapatan 7 Hari Terakhir
        $activityDays = [];
        $revenueCounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $activityDays[] = $date->locale('id')->isoFormat('dddd');

            $dailyRevenue = OrderItem::where('seller_id', $sellerId)
                ->whereHas('order', function($q) use ($date) {
                    $q->whereIn('status', ['paid', 'processed', 'shipped', 'completed'])
                      ->whereDate('created_at', $date->toDateString());
                })->sum(DB::raw('qty * price'));

            $revenueCounts[] = $dailyRevenue;
        }

        // 5. Data Grafik Kategori Produk
        $categories = Category::withCount(['products' => function ($query) use ($sellerId) {
            $query->where('user_id', $sellerId);
        }])->get();

        $categoryNames = $categories->pluck('name')->toArray();
        $categoryCounts = $categories->pluck('products_count')->toArray();

        return view('seller.dashboard', compact(
            'totalProducts', 'chatsCount', 'newOrdersCount', 
            'pendingRevenue', 'completedRevenue', 'totalRevenue',
            'lowStocks',
            'categoryNames', 'categoryCounts', 'activityDays', 'revenueCounts'
        ));
    }

    // Halaman Pesanan Masuk Penjual
    public function orders()
    {
        $sellerId = Auth::id();
        $orders = Order::whereHas('items', function($q) use ($sellerId) {
            $q->where('seller_id', $sellerId);
        })->with('items', 'user')->latest()->get();

        return view('seller.orders', compact('orders'));
    }

    // Update Status & Input Resi
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,processed,shipped,completed,cancelled',
            'tracking_number' => 'nullable|string|max:255',
        ]);

        $order = Order::findOrFail($id);
        $order->status = $request->status;
        
        if ($request->status == 'shipped' && $request->tracking_number) {
            $order->tracking_number = $request->tracking_number;
        }
        
        $order->save();
        return back()->with('success', 'Status pesanan & resi berhasil diperbarui!');
    }

    // FUNGSI BARU: AJAX Untuk menghitung pesanan baru secara real-time
    public function getNotifCount()
    {
        $count = OrderItem::where('seller_id', Auth::id())
            ->whereHas('order', function($q) {
                $q->where('status', 'paid');
            })->count();

        return response()->json(['count' => $count]);
    } 
}