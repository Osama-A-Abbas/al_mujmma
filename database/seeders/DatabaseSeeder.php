<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        
        $this->call([
            UserTypeSeeder::class,
            StatusTypeSeeder::class,
            StatusSeeder::class,

            AddressSeeder::class,

            WalletSeeder::class,

            UserSeeder::class,
            MarketSeeder::class,
            CollectorSeeder::class,
            AdminSeeder::class,

            SizeCategorySeeder::class,
            SizeOptionSeeder::class,
            ProductCategorySeeder::class
        ]);
    }
}
