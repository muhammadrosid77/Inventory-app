<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Product;

class InitialSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Kasir',
            'email' => 'cashier@example.com',
            'password' => Hash::make('password'),
            'role' => 'cashier',
        ]);

        Product::create(['sku' => 'P001', 'name' => 'Produk A', 'stock' => 100, 'price' => 5000]);
        Product::create(['sku' => 'P002', 'name' => 'Produk B', 'stock' => 50, 'price' => 12000]);
    }
}
