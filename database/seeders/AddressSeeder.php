<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Address;
use App\Models\User;

class AddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Create 10 users
        $users = User::factory()->count(10)->create(); 

        // Create 50 addresses and associate them with random users
        Address::factory()->count(50)->create()->each(function ($address) use ($users) {
            // Randomly associate the address with a user
            $address->user_id = $users->random()->id;
            $address->save();  // Save the address after assigning the user_id
        });
    }
}
