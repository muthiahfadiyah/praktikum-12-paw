<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dataProduct = [
            [
                'name' => 'Produk A',
                'price' => 10000,
                'stock' => 50,
                'sku' => 'PROD-A-001',
            ],
            [
                'name' => 'Produk B',
                'price' => 15000,
                'stock' => 30,
                'sku' => 'PROD-B-001',
            ],
            [
                'name' => 'Produk C',
                'price' => 20000,
                'stock' => 20,
                'sku' => 'PROD-C-001',
            ],
        ];

        foreach ($dataProduct as $product) {
            Product::create($product);
        }
    }
}
