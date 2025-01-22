<?php

namespace Database\Factories;

use App\Models\OrderSystem\Order;
use App\Models\User;
use App\Models\Market;
use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\Address;
use App\Models\Transaction;

class OrderFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var string
     */
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array
     */
    public function definition()
    {
        return [
            'user_id' =>  User::factory(),
            'market_id' => Market::factory(),
            'status_id' => $this->faker->numberBetween(19, 23),
            'address_id' => Address::factory(),
            'transaction_id' => Transaction::factory(),
            'payment_method_id' => $this->faker->numberBetween(1, 3),
            'order_date' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'total_amount' => $this->faker->randomFloat(2, 50, 500),
            'receiving_method' => $this->faker->randomElement(['self_pickup', 'delivery']),
            'retrieval_otp' => $this->faker->word,
        ];
    }
}
