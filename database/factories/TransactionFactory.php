<?php

namespace Database\Factories;

use App\Models\Transaction;
use Illuminate\Database\Eloquent\Factories\Factory;

class TransactionFactory extends Factory  
{
    protected $model = Transaction::class;

    public function definition()
    {
        return [
            'user_id' => \App\Models\User::factory(),
            'transaction_type_id' => $this->faker->numberBetween(1, 3),
            'status_id' => $this->faker->numberBetween(19, 23),
            'amount' => $this->faker->randomFloat(2, 10, 500),
            'discount' => $this->faker->randomFloat(2, 10, 500),
            'payment_method_id' => $this->faker->numberBetween(1, 3),
            'transaction_date' => $this->faker->dateTimeBetween('-1 year', 'now'),
            'description' => $this->faker->sentence(),
        ];
    }
}