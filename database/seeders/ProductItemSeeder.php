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
            // 5 for market_id 1
            [
                'original_price' => 20.00,
                'sale_price' => 15.99,
                'barcode_image' => 'barcodes/apple.png',
                'stock_quantity' => 50,
                'market_id' => 1,
                'product_id' => 1,
            ],
            [
                'original_price' => 25.00,
                'sale_price' => 22.50,
                'barcode_image' => 'barcodes/orange_juice.png',
                'stock_quantity' => 40,
                'market_id' => 1,
                'product_id' => 4,
            ],
            [
                'original_price' => 35.00,
                'sale_price' => 30.00,
                'barcode_image' => 'barcodes/water.png',
                'stock_quantity' => 20,
                'market_id' => 1,
                'product_id' => 7,
            ],
            [
                'original_price' => 10.00,
                'sale_price' => 8.99,
                'barcode_image' => 'barcodes/bread.png',
                'stock_quantity' => 30,
                'market_id' => 1,
                'product_id' => 2,
            ],
            [
                'original_price' => 15.00,
                'sale_price' => 13.50,
                'barcode_image' => 'barcodes/cereal.png',
                'stock_quantity' => 60,
                'market_id' => 1,
                'product_id' => 9,
            ],

            // 5 for market_id 2
            [
                'original_price' => 50.00,
                'sale_price' => 45.00,
                'barcode_image' => 'barcodes/detergent.png',
                'stock_quantity' => 80,
                'market_id' => 2,
                'product_id' => 5,
            ],
            [
                'original_price' => 70.00,
                'sale_price' => 65.00,
                'barcode_image' => 'barcodes/shampoo.png',
                'stock_quantity' => 25,
                'market_id' => 2,
                'product_id' => 8,
            ],
            [
                'original_price' => 100.00,
                'sale_price' => 90.00,
                'barcode_image' => 'barcodes/chocolate_spread.png',
                'stock_quantity' => 30,
                'market_id' => 2,
                'product_id' => 6,
            ],
            [
                'original_price' => 80.00,
                'sale_price' => 75.00,
                'barcode_image' => 'barcodes/cooking_oil.png',
                'stock_quantity' => 35,
                'market_id' => 2,
                'product_id' => 10,
            ],
            [
                'original_price' => 40.00,
                'sale_price' => 38.00,
                'barcode_image' => 'barcodes/dishwashing_liquid.png',
                'stock_quantity' => 50,
                'market_id' => 2,
                'product_id' => 3,
            ],
        ];

        foreach ($productItems as $item) {
            ProductItem::create($item);
        }
    }
}
