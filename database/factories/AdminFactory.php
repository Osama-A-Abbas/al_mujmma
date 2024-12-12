<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Admin>
 */
class AdminFactory extends Factory
{

    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */

        public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'phone' => '966123456789',
                'password' => Hash::make('Aa123456!'),
                'status_id' => 1,
                'user_type_id' => 4,

            ]), // Creates a related user record with specific data
           // 'pin_number' => $this->faker->randomNumber(6, true), // Example PIN number
           'pin_number' => $this->faker->randomNumber(6, true), // Example PIN number

        ];
    }
}
