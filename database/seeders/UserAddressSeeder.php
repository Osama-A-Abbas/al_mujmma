<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\UserAddress;
use App\Models\User;
use App\Models\Address;
class UserAddressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run()
    {
        // Create 10 users and associate addresses with them
        User::factory()
            ->count(10)
            ->create()
            ->each(function ($user) {
                $addresses = Address::factory()->count(3)->create();

                foreach ($addresses as $index => $address) {
                    UserAddress::create([
                        'user_id' => $user->id,
                        'address_id' => $address->id,
                        'is_default' => $index === 0, // Mark the first address as default
                    ]);
                }
            });
    }
}