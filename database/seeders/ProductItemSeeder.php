<?php

namespace Database\Seeders;

use App\Models\ProductsSystem\ProductSystem\ProductItem;
use Illuminate\Database\Seeder;

class ProductItemSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productItems = [
            [
                'original_price' => 20.00,
                'sale_price' => 15.99,
                'barcode_image' => '123456789012', // change to be a path
                'stock_quantity' => 50,
                'market_id' => 1, // Assuming Market ID exists
                'product_id' => 1, // Assuming Product ID exists
            ],
            [
                'original_price' => 50.00,
                'sale_price' => 45.00,
                'barcode_image' => '987654321098', // change to be a path
                'stock_quantity' => 30,
                'market_id' => 2, // Assuming Market ID exists
                'product_id' => 2, // Assuming Product ID exists
            ],
            [
                'original_price' => 10.00,
                'sale_price' => 8.99,
                'barcode_image' => '112233445566', // change to be a path
                'stock_quantity' => 100,
                'market_id' => 3, // Assuming Market ID exists
                'product_id' => 3, // Assuming Product ID exists
            ],
        ];

        foreach ($productItems as $item) {
            ProductItem::create($item);
        }
    }
}
