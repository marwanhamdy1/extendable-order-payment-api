<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'payment_id' => 'pay_' . fake()->unique()->randomNumber(8),
            'order_id' => \App\Models\Order::factory(),
            'user_id' => \App\Models\User::factory(),
            'status' => fake()->randomElement(['pending', 'successful', 'failed']),
            'method' => fake()->randomElement(['paypal', 'stripe', 'paymob']),
            'amount' => fake()->randomFloat(2, 10, 500),
            'meta' => [
                'transaction_id' => 'txn_' . fake()->randomNumber(8),
                'gateway_response' => [
                    'id' => 'gateway_' . fake()->randomNumber(8),
                    'status' => 'succeeded'
                ]
            ],
        ];
    }
}
