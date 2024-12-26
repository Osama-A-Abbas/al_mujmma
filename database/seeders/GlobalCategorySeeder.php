<?php

namespace Database\Seeders;

use App\Models\ProductsSystem\GlobalCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GlobalCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        GlobalCategory::create(['name' => 'Electronics', 'description' => 'All electronic items']);
        GlobalCategory::create(['name' => 'Fashion', 'description' => 'Clothing and accessories']);
        GlobalCategory::create(['name' => 'Grocery', 'description' => 'Food and household items']);
    }
}
