<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Product;
use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon; // Tambahkan ini

class DashboardController extends Controller
{
    public function index()
    {
        $totalUsers = User::count();
        $totalSellers = User::where('role', 'seller')->count();
        $totalCustomers = User::where('role', 'customer')->count();
        $totalProducts = Product::count();
        $totalReports = Report::where('status', 'pending')->count();

        // KODE BARU: Ambil data pendaftaran user 7 hari terakhir
        $activityDays = [];
        $userCounts = [];

        for ($i = 6; $i >= 0; $i--) {
            $date = Carbon::now()->subDays($i);
            $activityDays[] = $date->locale('id')->isoFormat('dddd'); // Senin, Selasa, dll
            
            $userCounts[] = User::whereDate('created_at', $date->toDateString())->count();
        }

        return view('admin.dashboard', compact(
            'totalUsers', 
            'totalSellers', 
            'totalCustomers', 
            'totalProducts', 
            'totalReports',
            'activityDays',
            'userCounts'
        ));
    }

    public function users()
    {
        $users = User::latest()->get();
        return view('admin.users', compact('users'));
    }

    public function updateRole(Request $request, $id)
    {
        $request->validate(['role' => 'required|in:admin,seller,customer']);
        $user = User::findOrFail($id);
        $user->role = $request->role;
        $user->save();
        return back()->with('success', 'Role pengguna berhasil diperbarui!');
    }

    public function destroyUser($id)
    {
        $user = User::findOrFail($id);
        if($user->id == auth()->id()) {
            return back()->with('error', 'Anda tidak bisa menghapus akun Anda sendiri!');
        }
        $user->delete();
        return back()->with('success', 'Pengguna berhasil dihapus!');
    }

    public function products()
    {
        $products = Product::with('seller')->latest()->get();
        return view('admin.products', compact('products'));
    }

    public function destroyProduct($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image && Storage::disk('public')->exists($product->image)) {
            Storage::disk('public')->delete($product->image);
        }
        $product->delete();
        return redirect()->route('admin.products.index')->with('success', 'Produk berhasil dihapus oleh Admin.');
    }

    public function reports()
    {
        $reports = Report::with('product.seller', 'user')->where('status', 'pending')->latest()->get();
        return view('admin.reports', compact('reports'));
    }

    public function resolveReport($id)
    {
        $report = Report::findOrFail($id);
        $report->status = 'resolved';
        $report->save();
        return back()->with('success', 'Laporan telah ditandai selesai.');
    }
}