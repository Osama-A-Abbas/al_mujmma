<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductsSystem\CategorySystem\ProductCategory;

class ProductCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            // Promotional and special categories
            ['category_name' => 'Leaflet', 'category_description' => 'Weekly deals and discounts.', 'size_category_id' => null, 'parent_category_id' => null, 'category_image' => 'leaflet.jpg'],
            ['category_name' => 'Best Deals', 'category_description' => 'Curated best deals for you.', 'size_category_id' => null, 'parent_category_id' => null, 'category_image' => 'best_deals.jpg'],
            ['category_name' => 'Pay Week', 'category_description' => 'Special offers during pay week.', 'size_category_id' => null, 'parent_category_id' => null, 'category_image' => 'pay_week.jpg'],

            // Electronics and appliances
            ['category_name' => 'Electronics Deals', 'category_description' => 'Discounts on electronic items.', 'size_category_id' => null, 'parent_category_id' => null, 'category_image' => 'electronics_deals.jpg'],
            ['category_name' => 'TVs & Electronics', 'category_description' => 'Televisions and other electronics.', 'size_category_id' => null, 'parent_category_id' => 4, 'category_image' => 'tvs_electronics.jpg'],
            ['category_name' => 'Appliances', 'category_description' => 'Home and kitchen appliances.', 'size_category_id' => null, 'parent_category_id' => 4, 'category_image' => 'appliances.jpg'],
            ['category_name' => 'Smartphones & Wearables', 'category_description' => 'Smartphones, smartwatches, and wearables.', 'size_category_id' => null, 'parent_category_id' => 4, 'category_image' => 'smartphones_wearables.jpg'],

            // Groceries
            ['category_name' => 'Meat & Poultry', 'category_description' => 'Fresh meat and poultry products.', 'size_category_id' => 4, 'parent_category_id' => 1, 'category_image' => 'meat_poultry.jpg'],
            ['category_name' => 'Vegetables', 'category_description' => 'Fresh vegetables.', 'size_category_id' => 5, 'parent_category_id' => 1, 'category_image' => 'vegetables.jpg'],
            ['category_name' => 'Fruits', 'category_description' => 'Fresh fruits.', 'size_category_id' => 5, 'parent_category_id' => 1, 'category_image' => 'fruits.jpg'],
            ['category_name' => 'Dairy & Breakfast', 'category_description' => 'Dairy and breakfast essentials.', 'size_category_id' => 6, 'parent_category_id' => 1, 'category_image' => 'dairy_breakfast.jpg'],
            ['category_name' => 'Frozen Food', 'category_description' => 'Frozen food items.', 'size_category_id' => null, 'parent_category_id' => 1, 'category_image' => 'frozen_food.jpg'],
            ['category_name' => 'Rice, Pasta & Pulses', 'category_description' => 'Essential grains and pulses.', 'size_category_id' => null, 'parent_category_id' => 1, 'category_image' => 'rice_pasta_pulses.jpg'],
            ['category_name' => 'Cooking Ingredients', 'category_description' => 'Essential cooking ingredients.', 'size_category_id' => null, 'parent_category_id' => 1, 'category_image' => 'cooking_ingredients.jpg'],
            ['category_name' => 'Snacks', 'category_description' => 'Tasty snacks and munchies.', 'size_category_id' => null, 'parent_category_id' => 1, 'category_image' => 'snacks.jpg'],
            ['category_name' => 'Beverages', 'category_description' => 'Refreshing beverages.', 'size_category_id' => 7, 'parent_category_id' => 1, 'category_image' => 'beverages.jpg'],
            ['category_name' => 'Bakery & Bread', 'category_description' => 'Freshly baked bread and bakery items.', 'size_category_id' => null, 'parent_category_id' => 1, 'category_image' => 'bakery_bread.jpg'],

            // Household and cleaning
            ['category_name' => 'Cleaning & Laundry', 'category_description' => 'Cleaning and laundry products.', 'size_category_id' => null, 'parent_category_id' => null, 'category_image' => 'cleaning_laundry.jpg'],

            // Additional categories (new suggestions)
            ['category_name' => 'Health & Beauty', 'category_description' => 'Personal care and beauty products.', 'size_category_id' => null, 'parent_category_id' => null, 'category_image' => 'health_beauty.jpg'],
            ['category_name' => 'Pet Supplies', 'category_description' => 'Food and accessories for pets.', 'size_category_id' => null, 'parent_category_id' => null, 'category_image' => 'pet_supplies.jpg'],
            ['category_name' => 'Toys & Games', 'category_description' => 'Fun toys and games for kids.', 'size_category_id' => null, 'parent_category_id' => null, 'category_image' => 'toys_games.jpg']
        ];

        foreach ($categories as $category) {
            ProductCategory::create([
                'category_name' => $category['category_name'],
                'category_description' => $category['category_description'],
                'size_category_id' => $category['size_category_id'],
                'parent_category_id' => $category['parent_category_id'] ?? null,
                'category_image' => $category['category_image'],
            ]);
        }
    }
}
