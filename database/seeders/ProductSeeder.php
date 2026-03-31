<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            ['name' => 'iPhone 15 Pro Max', 'price' => 30000000, 'stock' => 10],
            ['name' => 'MacBook M3 Air', 'price' => 28000000, 'stock' => 5],
            ['name' => 'Bàn phím cơ AKKO', 'price' => 1500000, 'stock' => 20],
            ['name' => 'Chuột Logitech G502', 'price' => 1200000, 'stock' => 15],
            ['name' => 'Tai nghe Sony WH-1000XM5', 'price' => 8000000, 'stock' => 8],
            ['name' => 'Màn hình Dell Ultrasharp', 'price' => 9500000, 'stock' => 12],
            ['name' => 'Sạc dự phòng Anker', 'price' => 900000, 'stock' => 30],
            ['name' => 'Lót chuột RGB', 'price' => 500000, 'stock' => 50],
            ['name' => 'Giá đỡ Laptop', 'price' => 350000, 'stock' => 25],
            ['name' => 'Loa Marshall Emberton', 'price' => 4500000, 'stock' => 7],
        ];

        DB::table('products')->insert($products);
    }
}