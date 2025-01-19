<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Market;
use App\Models\User;

class MarketSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 9; $i++) {
            Market::create([
                'user_id' => User::create([
                    'name' => 'market' . $i,
                    'email' => 'market' . $i . '@example.com',
                    'phone' => '96650000000' . $i,
                    'email_verified_at' => now(),
                    'password' => bcrypt('Aa123456!'),
                    'remember_token' => \Illuminate\Support\Str::random(10),
                    'user_type_id' => 3, // Assuming user_type_id 3 corresponds to markets
                ])->id,
                'market_name' => 'Market ' . $i,
                'market_branch' => 'Branch ' . $i,
                'market_logo' => fake()->imageUrl(),
                'commercial_register_number' => '100' . fake()->unique()->numerify('######'), // Generates 10 digits starting with 100
                'commercial_register_document' => fake()->imageUrl(),
                'is_ready_to_receive_orders' => fake()->boolean(),
                'number_of_collectors' => fake()->numberBetween(0, 10),

            ]);
        }
    }
}
