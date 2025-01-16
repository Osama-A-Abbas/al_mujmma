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
                'brand_logo' => 'logos/al_marai.png',
            ],
            [
                'brand_name' => 'Nadic',
                'brand_description' => 'Sustainable and healthy grocery options.',
                'brand_logo' => 'logos/nadic.png',
            ],
            [
                'brand_name' => 'Al-Safi',
                'brand_description' => 'Everyday products for your household.',
                'brand_logo' => 'logos/al_safi.png',
            ],
            [
                'brand_name' => 'Danube',
                'brand_description' => 'Premium grocery and household essentials.',
                'brand_logo' => 'logos/danube.png',
            ],
            [
                'brand_name' => 'Tide',
                'brand_description' => 'Trusted detergent for deep cleaning.',
                'brand_logo' => 'logos/tide.png',
            ],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}
