<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Collector;
use App\Models\User;

class CollectorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        for ($i = 1; $i <= 9; $i++) {
            Collector::create([
                'user_id' => User::create([
                    'name' => 'collector' . $i,
                    'email' => 'collector' . $i . '@example.com',
                    'phone' => '96650000000' . $i,
                    'email_verified_at' => now(),
                    'password' => bcrypt('Aa123456!'),
                    'remember_token' => \Illuminate\Support\Str::random(10),
                    'user_type_id' => 2, // Assuming user_type_id 2 corresponds to collectors
                ])->id,
                'date_of_birth' => fake()->date(),
                'identification_number' => $this->generateIdentificationNumber(),
                'completed_orders' => fake()->numberBetween(0, 100),
                'canceled_orders' => fake()->numberBetween(0, 50),
                'is_ready_to_collect' => fake()->boolean(),
                'market_id' => $i,
            ]);
        }
    }

    /**
     * Generate a 10-digit identification number starting with 1 or 2.
     */
    private function generateIdentificationNumber(): string
    {
        $prefix = fake()->randomElement(['1', '2']); // Start with 1 or 2
        return $prefix . fake()->unique()->numerify('#########'); // 9 additional digits
    }
}
