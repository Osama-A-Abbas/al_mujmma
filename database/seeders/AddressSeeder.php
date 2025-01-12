<?php

namespace Database\Seeders;

use App\Models\Address;
use Illuminate\Database\Seeder;
use App\Models\User;

class AddressSeeder extends Seeder
{
    public function run()
    {
        // Seed a specific number of addresses for testing
        Address::factory()->count(10)->create();

        // Create a test user
        $user = User::factory()->create();
        // Create 5 addresses for the user
        Address::factory(5)->create([
            'user_id' => $user->id,
            'is_primary' => false,
        ]);

        // Mark one address as primary
        $primaryAddress = Address::where('user_id', $user->id)->first();
        $primaryAddress->update(['is_primary' => true]);

        // Log output for clarity during seeding
        $this->command->info('Seeded 1 user with 5 addresses.');
    }
}
