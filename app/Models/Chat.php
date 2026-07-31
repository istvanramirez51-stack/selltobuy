<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Chat extends Model
{
    use HasFactory;

    // Daftarkan kolom yang diizinkan untuk diisi secara Mass Assignment
    protected $fillable = [
        'sender_id',
        'receiver_id',
        'message',
    ];

    /**
     * Relasi ke pengirim pesan (User)
     */
    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    /**
     * Relasi ke penerima pesan (User)
     */
    public function receiver()
    {
        return $this->belongsTo(User::class, 'receiver_id');
    }
}