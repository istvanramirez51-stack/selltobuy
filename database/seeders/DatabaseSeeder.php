<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Admin
        User::create([
            'name' => 'Admin',
            'email' => 'admin@sellandbuy.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'phone' => '081234567890',
        ]);

        // 2. Akun Seller
        User::create([
            'name' => 'Toko Elektronik Jaya',
            'email' => 'seller@sellandbuy.com',
            'password' => Hash::make('admin123'),
            'role' => 'seller',
            'phone' => '089876543210',
            'address' => 'Jl. Merdeka No. 12',
        ]);

        // 3. Akun Customer
        User::create([
            'name' => 'Budi Pembeli',
            'email' => 'customer@sellandbuy.com',
            'password' => Hash::make('admin123'),
            'role' => 'customer',
            'phone' => '085566778899',
            'address' => 'Jl. Sudirman No. 45',
        ]);

        // 4. Data Kategori Default
        $categories = ['Elektronik', 'Pakaian', 'Aksesoris', 'Olahraga', 'Kebutuhan Rumah'];
        foreach ($categories as $cat) {
            Category::create([
                'name' => $cat,
                'slug' => Str::slug($cat),
            ]);
        }
    }
}