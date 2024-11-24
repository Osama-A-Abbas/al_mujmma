<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Collector>
 */
class CollectorFactory extends Factory
{
    //protected $model = \App\Models\Collector::class; // Explicitly link the Market model

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'date_of_birth' => $this->faker->date(),
            'identification_number' => $this->faker->unique()->numerify('##########'),
            'completed_orders' => $this->faker->numberBetween(0, 100),
            'canceled_orders' => $this->faker->numberBetween(0, 50),
            'is_ready_to_collect' => $this->faker->boolean(),
        ];
    }
}
