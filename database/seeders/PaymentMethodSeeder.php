<?php

namespace Database\Seeders;

use App\Models\PaymentMethod;
use Illuminate\Database\Seeder;

class PaymentMethodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $paymentMethods = [
            [
                'key' => 'paypal',
                'name' => 'PayPal',
                'fee' => 2.9,
                'is_active' => true,
            ],
            [
                'key' => 'stripe',
                'name' => 'Stripe',
                'fee' => 2.9,
                'is_active' => true,
            ],
            [
                'key' => 'paymob',
                'name' => 'Paymob',
                'fee' => 2.5,
                'is_active' => true,
            ],
        ];

        foreach ($paymentMethods as $method) {
            PaymentMethod::updateOrCreate(
                ['key' => $method['key']],
                $method
            );
        }
    }
}