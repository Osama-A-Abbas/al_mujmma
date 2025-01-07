<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductsSystem\CategorySystem\SizeOption;

class SizeOptionSeeder extends Seeder
{
    public function run()
    {
        $sizeOptions = [
            // Clothing Sizes
            ['size_name' => 'XS', 'sort_order' => 1, 'size_category_id' => 1],
            ['size_name' => 'S', 'sort_order' => 2, 'size_category_id' => 1],
            ['size_name' => 'M', 'sort_order' => 3, 'size_category_id' => 1],
            ['size_name' => 'L', 'sort_order' => 4, 'size_category_id' => 1],
            ['size_name' => 'XL', 'sort_order' => 5, 'size_category_id' => 1],
            ['size_name' => 'XXL', 'sort_order' => 6, 'size_category_id' => 1],

            // Shoe Sizes
            ['size_name' => '6', 'sort_order' => 1, 'size_category_id' => 2],
            ['size_name' => '7', 'sort_order' => 2, 'size_category_id' => 2],
            ['size_name' => '8', 'sort_order' => 3, 'size_category_id' => 2],
            ['size_name' => '9', 'sort_order' => 4, 'size_category_id' => 2],
            ['size_name' => '10', 'sort_order' => 5, 'size_category_id' => 2],

            // Pack Sizes
            ['size_name' => 'Single', 'sort_order' => 1, 'size_category_id' => 3],
            ['size_name' => 'Pack of 3', 'sort_order' => 2, 'size_category_id' => 3],
            ['size_name' => 'Pack of 6', 'sort_order' => 3, 'size_category_id' => 3],
            ['size_name' => 'Pack of 12', 'sort_order' => 4, 'size_category_id' => 3],

            // Meat Sizes
            ['size_name' => 'Small Pack', 'sort_order' => 1, 'size_category_id' => 4],
            ['size_name' => 'Medium Pack', 'sort_order' => 2, 'size_category_id' => 4],
            ['size_name' => 'Large Pack', 'sort_order' => 3, 'size_category_id' => 4],

            // Vegetable Sizes
            ['size_name' => 'Small Bag', 'sort_order' => 1, 'size_category_id' => 5],
            ['size_name' => 'Medium Bag', 'sort_order' => 2, 'size_category_id' => 5],
            ['size_name' => 'Large Bag', 'sort_order' => 3, 'size_category_id' => 5],

            // Dairy Sizes
            ['size_name' => 'Half Liter', 'sort_order' => 1, 'size_category_id' => 6],
            ['size_name' => 'One Liter', 'sort_order' => 2, 'size_category_id' => 6],
            ['size_name' => 'Two Liters', 'sort_order' => 3, 'size_category_id' => 6],

            // Beverage Sizes
            ['size_name' => '250ml', 'sort_order' => 1, 'size_category_id' => 7],
            ['size_name' => '500ml', 'sort_order' => 2, 'size_category_id' => 7],
            ['size_name' => '1 Liter', 'sort_order' => 3, 'size_category_id' => 7]
        ];

        foreach ($sizeOptions as $option) {
            SizeOption::create($option);
        }
    }
}
