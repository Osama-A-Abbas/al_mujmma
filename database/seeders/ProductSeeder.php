<?php

namespace Database\Seeders;

use App\Models\ProductsSystem\ProductSystem\Product;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'product_name' => 'Organic Apple',
                'product_description' => 'Freshly picked organic apples.',
                'care_instructions' => 'Store in a cool, dry place.',
                'about' => 'A nutritious snack full of vitamins and fiber.',
                'brand_id' => 1, // Assuming Fresh Farms brand ID exists
            ],
            [
                'product_name' => 'Whole Wheat Bread',
                'product_description' => 'Healthy and wholesome bread.',
                'care_instructions' => 'Store in a sealed container to maintain freshness.',
                'about' => 'Perfect for sandwiches and toasts.',
                'brand_id' => 2, // Assuming Green Grocers brand ID exists
            ],
            [
                'product_name' => 'Dishwashing Liquid',
                'product_description' => 'Powerful grease-cutting action.',
                'care_instructions' => 'Keep out of reach of children.',
                'about' => 'Eco-friendly and gentle on hands.',
                'brand_id' => 3, // Assuming Daily Essentials brand ID exists
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
