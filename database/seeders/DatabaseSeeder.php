<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Database\Seeders\SizeOptionSeeder;
use Database\Seeders\ProductCategorySeeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {

        $this->call([
            // SYSTEM ESSENTIALS
            UserTypeSeeder::class,
            StatusTypeSeeder::class,
            StatusSeeder::class,


            // USERS
            UserSeeder::class,
            MarketSeeder::class,
            CollectorSeeder::class,
            AdminSeeder::class,

            // CATEGORY SYSTEM
            SizeCategorySeeder::class,
            SizeOptionSeeder::class,
            ProductCategorySeeder::class,

            //PRODUCTS SYSTEM
            BrandSeeder::class,
            ProductSeeder::class,

            //PRODUCT ITEM SYSTEM
            ProductItemSeeder::class,
            ProductSizeVariationSeeder::class,
            ProductImageSeeder::class,


            //Order System
            DeliveryServiceProviderSeeder::class,


            AddressSeeder::class,

            PaymentMethodsSeeder::class,
            TransactionTypesSeeder::class,
            TransactionSeeder::class,

           // OrderSeeder::class,
           // OrderItemSeeder::class,
        ]);
    }
}
