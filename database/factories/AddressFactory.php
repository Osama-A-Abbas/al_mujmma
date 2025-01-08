<?php

namespace Database\Factories;

use App\Models\Address;
use Illuminate\Database\Eloquent\Factories\Factory;

class AddressFactory extends Factory
{
    protected $model = Address::class;

    public function definition()
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'address_line_1' => $this->faker->streetAddress,
            'address_line_2' => $this->faker->secondaryAddress,
            'city' => $this->faker->city,
            'country' => $this->faker->country,
            'region' => $this->faker->state,
            'postal_code' => $this->faker->postcode,
            'street_name' => $this->faker->streetName,
            'unit_number' => $this->faker->buildingNumber,
            'location_google_maps' => $this->faker->url,
            'is_primary' => false,
        ];
    }
}
