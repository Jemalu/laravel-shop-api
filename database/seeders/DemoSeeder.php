<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Product;

class DemoSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            ['name' => 'Admin', 'password' => 'Admin12345', 'role' => 'admin']
        );

        Product::updateOrCreate(
            ['sku' => 'SKU-IPHONE-001'],
            ['name' => 'iPhone Case', 'price' => 2500, 'stock' => 50]
        );

        Product::updateOrCreate(
            ['sku' => 'SKU-CABLE-001'],
            ['name' => 'USB-C Cable', 'price' => 1200, 'stock' => 100]
        );
    }
}