<?php

namespace Database\Factories;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Collector>
 */
class CollectorFactory extends Factory
{
    protected $model = \App\Models\Collector::class; // Explicitly link the Market model

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::factory()->state([
                'user_type_id' => 2 // this uses the User Factory class, but allow for customization to some fields
            ]),
            // adding the Collector specific fields
           'date_of_birth' => $this->faker->date(),
           'identification_number' => $this->faker->unique()->numerify('##########'),
           'completed_orders' => $this->faker->numberBetween(0, 100),
           'canceled_orders' => $this->faker->numberBetween(0, 50),
           'is_ready_to_collect' => $this->faker->boolean(),
        ];
    }
}
