<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Chat;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Jumlah chat yang melibatkan user ini
        $chatsCount = Chat::where('sender_id', $user->id)
            ->orWhere('receiver_id', $user->id)
            ->distinct('sender_id') // hitung berdasarkan partner unik
            ->count();

        // Total produk aktif di platform
        $totalProducts = Product::where('status', 'active')->count();

        return view('dashboard', compact('chatsCount', 'totalProducts'));
    }
}