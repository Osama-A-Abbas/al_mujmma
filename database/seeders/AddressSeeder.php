<?php

namespace Database\Seeders;

use App\Models\Address;
use Illuminate\Database\Seeder;
use App\Models\User;

class AddressSeeder extends Seeder
{
    public function run()
    {
        // Fetch only the first 27 users (adjust the order if needed)
        $users = User::take(27)->get();

        // Iterate over each user and create 1 address for them
        foreach ($users as $user) {
            Address::create([
                'user_id' => $user->id,
                'address_line_1' => fake()->streetAddress(),
                'address_line_2' => fake()->secondaryAddress(),
                'city' => fake()->city(),
                'country' => fake()->country(),
                'region' => fake()->state(),
                'postal_code' => fake()->postcode(),
                'street_name' => fake()->streetName(),
                'unit_number' => fake()->buildingNumber(),
                'location_google_maps' => fake()->url(),
                'is_primary' => true, // Default all as primary
            ]);
        }

        // Log output for clarity
        $this->command->info('Seeded 1 address for each of the first 27 users.');
    }
}
