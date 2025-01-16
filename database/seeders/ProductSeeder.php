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
                'brand_id' => 1,
            ],
            [
                'product_name' => 'Whole Wheat Bread',
                'product_description' => 'Healthy and wholesome bread.',
                'care_instructions' => 'Store in a sealed container to maintain freshness.',
                'about' => 'Perfect for sandwiches and toasts.',
                'brand_id' => 2,
            ],
            [
                'product_name' => 'Dishwashing Liquid',
                'product_description' => 'Powerful grease-cutting action.',
                'care_instructions' => 'Keep out of reach of children.',
                'about' => 'Eco-friendly and gentle on hands.',
                'brand_id' => 3,
            ],
            [
                'product_name' => 'Fresh Orange Juice',
                'product_description' => '100% pure, freshly squeezed orange juice.',
                'care_instructions' => 'Refrigerate after opening.',
                'about' => 'Rich in vitamin C for a refreshing taste.',
                'brand_id' => 1,
            ],
            [
                'product_name' => 'Laundry Detergent',
                'product_description' => 'Advanced cleaning formula for bright whites.',
                'care_instructions' => 'Store in a dry place and keep sealed.',
                'about' => 'Suitable for all washing machines.',
                'brand_id' => 3,
            ],
            [
                'product_name' => 'Chocolate Spread',
                'product_description' => 'Rich and creamy chocolate spread.',
                'care_instructions' => 'Keep in a cool, dry place.',
                'about' => 'Perfect for bread or pancakes.',
                'brand_id' => 2,
            ],
            [
                'product_name' => 'Sparkling Water',
                'product_description' => 'Refreshing sparkling water.',
                'care_instructions' => 'Store in a cool place.',
                'about' => 'Naturally carbonated for a fresh taste.',
                'brand_id' => 1,
            ],
            [
                'product_name' => 'Shampoo',
                'product_description' => 'Gentle shampoo for all hair types.',
                'care_instructions' => 'Keep away from direct sunlight.',
                'about' => 'Made with natural ingredients.',
                'brand_id' => 3,
            ],
            [
                'product_name' => 'Cereal',
                'product_description' => 'Crunchy and delicious cereal.',
                'care_instructions' => 'Store in a cool, dry place.',
                'about' => 'High in fiber and vitamins.',
                'brand_id' => 2,
            ],
            [
                'product_name' => 'Cooking Oil',
                'product_description' => 'Premium quality sunflower oil.',
                'care_instructions' => 'Store in a dry and cool environment.',
                'about' => 'Perfect for frying and cooking.',
                'brand_id' => 1,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
