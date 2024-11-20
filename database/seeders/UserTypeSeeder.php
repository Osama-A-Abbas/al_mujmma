<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class UserTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('user_types')->insert([
        [
                'user_type' => 'Customer',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_type' => 'Collector',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_type' => 'Market',
                'created_at' => now(),
                'updated_at' => now(),
            ],

            [
                'user_type' => 'Admin',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'user_type' => 'Guest',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
