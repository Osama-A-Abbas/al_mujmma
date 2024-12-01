<?php

namespace Database\Factories;

use App\Models\User;
use App\Models\Address;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Address>
 */
class AddressFactory extends Factory
{
    protected $model = Address::class;

    public function definition(): array
    {
        return [
            'unit_number' => $this->faker->numberBetween(1, 999),
            'street_number' => $this->faker->numberBetween(1, 9999),
            'address_line_1' => $this->faker->streetName,
            'address_line_2' => $this->faker->secondaryAddress,
            'city' => $this->faker->city,
            'region' => $this->faker->stateAbbr,
            'postal_code' => $this->faker->postcode,
            'location_google_maps' => $this->faker->url,
            'user_id' => User::factory(), // Get a random user

        ];
    }
}
