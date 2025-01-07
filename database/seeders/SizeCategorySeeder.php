<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductsSystem\CategorySystem\SizeCategory;

class SizeCategorySeeder extends Seeder
{
    public function run()
    {
        $sizeCategories = [
            ['size_category_name' => 'Clothing Sizes'],
            ['size_category_name' => 'Shoe Sizes'],
            ['size_category_name' => 'Pack Sizes'],
            ['size_category_name' => 'Meat Sizes'],
            ['size_category_name' => 'Vegetable & Fruit Sizes'],
            ['size_category_name' => 'Dairy Sizes'],
            ['size_category_name' => 'Beverage Sizes']
        ];

        foreach ($sizeCategories as $category) {
            SizeCategory::create($category);
        }
    }
}
