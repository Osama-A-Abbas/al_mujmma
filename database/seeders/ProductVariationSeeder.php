<?php

namespace Database\Seeders;

use App\Models\ProductsSystem\ProductSystem\ProductVariation;
use Illuminate\Database\Seeder;

class ProductVariationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $productVariations = [
            [
                'product_item_id' => 1, // Assuming ProductItem ID exists
                'size_option_id' => 1, // Assuming SizeOption ID exists
            ],
            [
                'product_item_id' => 2, // Assuming ProductItem ID exists
                'size_option_id' => 2, // Assuming SizeOption ID exists
            ],
            [
                'product_item_id' => 3, // Assuming ProductItem ID exists
                'size_option_id' => 3, // Assuming SizeOption ID exists
            ],
        ];

        foreach ($productVariations as $variation) {
            ProductVariation::create($variation);
        }
    }
}
