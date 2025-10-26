<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use App\Contracts\PaymentsGateWayInterface;
use App\DTOs\Payment\PaymentResponseDTO;

class StripeGateway implements PaymentsGateWayInterface
{
    public function process(Order $order): PaymentResponseDTO
    {
        // simulate sending request to Stripe API
        logger("Processing Stripe payment for Order #{$order->id}");

        // Generate transaction ID
        $transactionId = 'stripe_' . uniqid() . '_' . time();

        // simulate random success/failure (90% success rate)
        $isSuccessful = random_int(1, 10) <= 9;
        // ai help me to create a fake response data for the stripe payment
        $gatewayResponse = [
            'gateway' => 'stripe',
            'order_id' => $order->id,
            'amount' => $order->total,
            'currency' => 'USD',
            'transaction_id' => $transactionId,
            'status' => $isSuccessful ? 'successful' : 'failed',
            'timestamp' => now()->toISOString(),
            'gateway_response' => [
                'id' => $transactionId,
                'object' => 'payment_intent',
                'amount' => $order->total * 100, // Stripe uses cents
                'currency' => 'usd',
                'status' => $isSuccessful ? 'succeeded' : 'failed',
                'client_secret' => 'pi_' . $transactionId . '_secret_' . uniqid(),
                'payment_method' => [
                    'id' => 'pm_' . uniqid(),
                    'type' => 'card',
                    'card' => [
                        'brand' => 'visa',
                        'last4' => '4242',
                        'exp_month' => 12,
                        'exp_year' => 2025
                    ]
                ],
                'charges' => [
                    [
                        'id' => 'ch_' . uniqid(),
                        'amount' => $order->total * 100,
                        'currency' => 'usd',
                        'status' => $isSuccessful ? 'succeeded' : 'failed',
                        'payment_method_details' => [
                            'type' => 'card',
                            'card' => [
                                'brand' => 'visa',
                                'last4' => '4242'
                            ]
                        ]
                    ]
                ],
                'metadata' => [
                    'order_id' => $order->id,
                ],
                'return_url' => config('app.url') . '/api/payments/callback/' . $transactionId,
            ]
        ];

        if ($isSuccessful) {
            logger("Stripe payment successful for Order #{$order->id}, Transaction: {$transactionId}");
        } else {
            logger("Stripe payment failed for Order #{$order->id}, Transaction: {$transactionId}");
        }

        // Create and return DTO
        $paymentResponse = PaymentResponseDTO::create(
            success: $isSuccessful,
            transactionId: $transactionId,
            gateway: 'stripe',
            orderId: $order->id,
            amount: $order->total,
            currency: 'USD',
            status: $isSuccessful ? 'successful' : 'failed',
            gatewayResponse: $gatewayResponse
        );

        return $paymentResponse;
    }
}
