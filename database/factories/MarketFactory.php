<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Market>
 */
class MarketFactory extends Factory
{
    //protected $model = \App\Models\Market::class; // Explicitly link the Market model

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'market_name' => $this->faker->company(),
            'market_branch' => $this->faker->city(),
            'logo' => $this->faker->imageUrl(),
            'commercial_register' => $this->faker->imageUrl(),
            'is_ready_to_receive_orders' => $this->faker->boolean(),
        ];
    }
}
