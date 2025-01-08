<?php

namespace Database\Seeders;

use App\Models\ProductsSystem\ProductSystem\ProductImage;
use Illuminate\Database\Seeder;

class ProductImageSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productImages = [
            [
                'product_item_id' => 1, // Assuming ProductItem ID exists
                'product_item_image' => 'images/product1_image1.jpg',
            ],
            [
                'product_item_id' => 1, // Assuming ProductItem ID exists
                'product_item_image' => 'images/product1_image2.jpg',
            ],
            [
                'product_item_id' => 2, // Assuming ProductItem ID exists
                'product_item_image' => 'images/product2_image1.jpg',
            ],
            [
                'product_item_id' => 3, // Assuming ProductItem ID exists
                'product_item_image' => 'images/product3_image1.jpg',
            ],
        ];

        foreach ($productImages as $image) {
            ProductImage::create($image);
        }
    }
}
