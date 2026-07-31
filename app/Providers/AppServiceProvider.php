<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Illuminate\Support\Facades\Auth;
use App\Models\OrderItem;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Kirim variabel newOrdersCount ke layout seller secara otomatis
        View::composer('layouts.seller', function ($view) {
            if (Auth::check() && Auth::user()->role === 'seller') {
                $newOrdersCount = OrderItem::where('seller_id', Auth::id())
                    ->whereHas('order', function($q) {
                        $q->where('status', 'paid'); // Hitung pesanan yang butuh diproses
                    })->count();
                
                $view->with('newOrdersCount', $newOrdersCount);
            }
        });
    }
}