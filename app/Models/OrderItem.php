<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_id', 'product_id', 'seller_id', 'product_name', 'qty', 'price'
    ];

    // Relasi ke Product
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relasi ke Seller (User)
    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    // TAMBAHKAN RELASI INI (Relasi ke Order)
    public function order()
    {
        return $this->belongsTo(Order::class);
    }
}