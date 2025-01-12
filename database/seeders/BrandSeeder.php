<?php

namespace Database\Seeders;

use App\Models\ProductsSystem\ProductSystem\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            [
                'brand_name' => 'Al-Marai',
                'brand_description' => 'Organic and fresh produce.',
                'brand_logo' => 'logos/fresh_farms_logo.png',
            ],
            [
                'brand_name' => 'Nadic',
                'brand_description' => 'Sustainable and healthy grocery options.',
                'brand_logo' => 'logos/green_grocers_logo.png',
            ],
            [
                'brand_name' => 'Al-Safi',
                'brand_description' => 'Everyday products for your household.',
                'brand_logo' => 'logos/daily_essentials_logo.png',
            ],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}
