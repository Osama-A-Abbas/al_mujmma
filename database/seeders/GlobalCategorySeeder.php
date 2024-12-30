<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductsSystem\CategorySystem\GlobalCategory;


class GlobalCategorySeeder extends Seeder
{
    public function run()
    {
        $categories = [
            [
                'name' => 'Leaflet',
                'description' => 'Weekly deals and discounts.',
                'image' => 'leaflet.jpg',
            ],
            [
                'name' => 'Best Deals',
                'description' => 'Curated best deals for you.',
                'image' => 'best_deals.jpg',
            ],
            [
                'name' => 'Pay Week',
                'description' => 'Special offers during pay week.',
                'image' => 'pay_week.jpg',
            ],
            [
                'name' => 'Electronics Deals',
                'description' => 'Discounts on electronic items.',
                'image' => 'electronics_deals.jpg',
            ],
            [
                'name' => 'Meat & Poultry',
                'description' => 'Fresh meat and poultry products.',
                'image' => 'meat_poultry.jpg',
            ],
            [
                'name' => 'Vegetables',
                'description' => 'Fresh fruits and vegetables.',
                'image' => 'fruits_vegetables.jpg',
            ],
            [
                'name' => 'Fruits',
                'description' => 'Fresh fruits and vegetables.',
                'image' => 'fruits_vegetables.jpg',
            ],
            [
                'name' => 'Dairy & Breakfast',
                'description' => 'Dairy and breakfast essentials.',
                'image' => 'dairy_breakfast.jpg',
            ],
            [
                'name' => 'Frozen Food',
                'description' => 'Frozen food items.',
                'image' => 'frozen_food.jpg',
            ],
            [
                'name' => 'Rice, Pasta & Pulses',
                'description' => 'Essential grains and pulses.',
                'image' => 'rice_pasta_pulses.jpg',
            ],
            [
                'name' => 'Cooking Ingredients',
                'description' => 'Essential cooking ingredients.',
                'image' => 'cooking_ingredients.jpg',
            ],
            [
                'name' => 'Snacks',
                'description' => 'Tasty snacks and munchies.',
                'image' => 'snacks.jpg',
            ],
            [
                'name' => 'Beverages',
                'description' => 'Refreshing beverages.',
                'image' => 'beverages.jpg',
            ],
            [
                'name' => 'Cleaning & Laundry',
                'description' => 'Cleaning and laundry products.',
                'image' => 'cleaning_laundry.jpg',
            ],
            [
                'name' => 'TVs & Electronics',
                'description' => 'Televisions and other electronics.',
                'image' => 'tvs_electronics.jpg',
            ],
            [
                'name' => 'Appliances',
                'description' => 'Home and kitchen appliances.',
                'image' => 'appliances.jpg',
            ],
            [
                'name' => 'Smartphones & Wearables',
                'description' => 'Smartphones, smartwatches, and wearables.',
                'image' => 'smartphones_wearables.jpg',
            ],
            [
                'name' => 'Bakery & Bread',
                'description' => 'Freshly baked bread and bakery items.',
                'image' => 'bakery_bread.jpg',
            ],
        ];

        foreach ($categories as $category) {
            GlobalCategory::create([
                'name' => $category['name'],
                'description' => $category['description'],
                'image' => $category['image'],
            ]);
        }
    }
}
