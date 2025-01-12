<?php

namespace Database\Seeders;

use App\Models\ProductsSystem\ProductSystem\ProductSizeVariation;
use Illuminate\Database\Seeder;

class ProductSizeVariationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $ProductSizeVariations = [
            [
                'product_item_id' => 1, // Assuming ProductItem ID exists
                'size_option_id' => 1, // Assuming SizeOption ID exists
                'quantity' => 10,
            ],
            [
                'product_item_id' => 2, // Assuming ProductItem ID exists
                'size_option_id' => 2, // Assuming SizeOption ID exists
                'quantity' => 20,
            ],
            [
                'product_item_id' => 3, // Assuming ProductItem ID exists
                'size_option_id' => 3, // Assuming SizeOption ID exists
                'quantity' => 30,
            ],
        ];

        foreach ($ProductSizeVariations as $variation) {
            ProductSizeVariation::create($variation);
        }
    }
}
