<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * Attribute yang bisa diisi secara massal (Mass Assignment).
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'avatar',
        'address',
    ];

    /**
     * Attribute yang disembunyikan saat dikonversi ke Array/JSON.
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Casting tipe data kolom.
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Relasi Eloquent
    |--------------------------------------------------------------------------
    */

    // Relasi: User (Seller) punya banyak Produk
    public function products()
    {
        return $this->hasMany(Product::class);
    }

    // Relasi: User punya banyak Pesan Terkirim
    public function sentChats()
    {
        return $this->hasMany(Chat::class, 'sender_id');
    }

    // Relasi: User punya banyak Pesan Diterima
    public function receivedChats()
    {
        return $this->hasMany(Chat::class, 'receiver_id');
    }

    
}