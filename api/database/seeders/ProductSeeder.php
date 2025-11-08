<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            ['name' => 'Notebook', 'sale_price' => 4500],
            ['name' => 'Cadeira Gamer', 'sale_price' => 1299.9],
            ['name' => 'Ventilador', 'sale_price' => 299.9],
            ['name' => 'Climatizador', 'sale_price' => 899.9],
            ['name' => 'Geladeira', 'sale_price' => 3299.9],
        ];

        foreach ($products as $product) {
            Product::query()->firstOrCreate(
                ['name' => $product['name']],
                [
                    'sale_price' => $product['sale_price'],
                    'average_cost' => 0,
                    'stock_quantity' => 0,
                ]
            );
        }
    }
}
