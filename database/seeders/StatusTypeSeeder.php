<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class StatusTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('status_types')->insert([
            [
                'status_type' => 'user_account_status',
                'status_type_description' => 'Include all payment statuses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_type' => 'session_status',
                'status_type_description' => 'Include all payment statuses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_type' => 'shopping_cart_status',
                'status_type_description' => 'Include all payment statuses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_type' => 'payment_status',
                'status_type_description' => 'Include all payment statuses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_type' => 'order_status',
                'status_type_description' => 'Include all order statuses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_type' => 'delivery_status',
                'status_type_description' => 'Include all delivery statuses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_type' => 'Transaction _status',
                'status_type_description' => 'Include all Transaction statuses',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'status_type' => 'order_for_collector_status',
                'status_type_description' => 'Include all statuses for order for collector',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
