<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use App\Contracts\PaymentsGateWayInterface;
use App\DTOs\Payment\PaymentResponseDTO;

class PaypalGateway implements PaymentsGateWayInterface
{
    public function process(Order $order): PaymentResponseDTO
    {
        // simulate sending request to PayPal API
        logger("Processing PayPal payment for Order #{$order->id}");

        // Generate transaction ID
        $transactionId = 'paypal_' . uniqid() . '_' . time();

        // simulate random success/failure (85% success rate)
        $isSuccessful = random_int(1, 20) <= 17;

        // Generate gateway specific response
        $gatewayResponse = [
            'id' => $transactionId,
            'intent' => 'sale',
            'state' => $isSuccessful ? 'approved' : 'failed',
            'payer' => [
                'payment_method' => 'paypal',
                'status' => 'verified'
            ],
            'transactions' => [
                [
                    'amount' => [
                        'total' => $order->total,
                        'currency' => 'USD'
                    ],
                    'description' => "Payment for Order #{$order->id}",
                    'item_list' => [
                        'items' => [
                            [
                                'name' => "Order #{$order->id}",
                                'price' => $order->total,
                                'currency' => 'USD',
                                'quantity' => 1
                            ]
                        ]
                    ]
                ]
            ],
            'redirect_urls' => [
                'return_url' => config('app.url') . '/api/payments/callback/' . $transactionId,
            ]
        ];

        if ($isSuccessful) {
            logger("PayPal payment successful for Order #{$order->id}, Transaction: {$transactionId}");
        } else {
            logger("PayPal payment failed for Order #{$order->id}, Transaction: {$transactionId}");
        }

        // Create and return DTO
        $paymentResponse = PaymentResponseDTO::create(
            success: $isSuccessful,
            transactionId: $transactionId,
            gateway: 'paypal',
            orderId: $order->id,
            amount: $order->total,
            currency: 'USD',
            status: $isSuccessful ? 'successful' : 'failed',
            gatewayResponse: $gatewayResponse
        );

        return $paymentResponse;
    }
}
