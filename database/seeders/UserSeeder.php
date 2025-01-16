<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        //\App\Models\User::factory(10)->create(); // Creates 10 users
        for ($i = 1; $i <= 10; $i++) {
            User::create([
                'name' => 'user' . $i,
                'email' => 'user' . $i . '@example.com',
                'phone' => '96650000000' . $i,
                'email_verified_at' => now(),
                'password' => Hash::make('Aa123456!'),
                'remember_token' => Str::random(10),
                'user_type_id' => 1,
            ]);
        }
    }
}

