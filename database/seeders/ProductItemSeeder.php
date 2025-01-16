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
                'barcode_image' => 'barcodes/apple.png',
                'stock_quantity' => 50,
                'market_id' => 1,
                'product_id' => 1,
            ],
            [
                'original_price' => 50.00,
                'sale_price' => 45.00,
                'barcode_image' => 'barcodes/bread.png',
                'stock_quantity' => 30,
                'market_id' => 2,
                'product_id' => 2,
            ],
            [
                'original_price' => 10.00,
                'sale_price' => 8.99,
                'barcode_image' => 'barcodes/dishwashing_liquid.png',
                'stock_quantity' => 100,
                'market_id' => 3,
                'product_id' => 3,
            ],
            [
                'original_price' => 25.00,
                'sale_price' => 20.99,
                'barcode_image' => 'barcodes/orange_juice.png',
                'stock_quantity' => 40,
                'market_id' => 1,
                'product_id' => 4,
            ],
            [
                'original_price' => 60.00,
                'sale_price' => 55.50,
                'barcode_image' => 'barcodes/detergent.png',
                'stock_quantity' => 80,
                'market_id' => 2,
                'product_id' => 5,
            ],
        ];

        foreach ($productItems as $item) {
            ProductItem::create($item);
        }
    }
}
