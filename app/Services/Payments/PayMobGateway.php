<?php

namespace App\Services\Payments;

use App\Models\Order;
use App\Models\Payment;
use App\Contracts\PaymentsGateWayInterface;
use App\DTOs\Payment\PaymentResponseDTO;

class PayMobGateway implements PaymentsGateWayInterface
{
    public function process(Order $order): PaymentResponseDTO
    {
        // simulate sending request to PayMob API
        logger("Processing PayMob payment for Order #{$order->id}");

        // Generate transaction ID
        $transactionId = 'paymob_' . uniqid() . '_' . time();

        // simulate random success/failure (80% success rate)
        $isSuccessful = random_int(1, 10) <= 8;

        // Generate gateway specific response
        $gatewayResponse = [
            'merchant_order_id' => $order->id,
            'amount_cents' => $order->total * 100,
            'currency' => 'EGP',
            'payment_method' => 'credit_card',
            'integration_id' => config('payment.paymob.integration_id', '12345'),
            'hmac' => hash_hmac('sha512', $transactionId, config('payment.paymob.hmac_secret', 'secret')),
            'return_url' => config('app.url') . '/api/payments/callback/' . $transactionId,

        ];

        if ($isSuccessful) {
            logger("PayMob payment successful for Order #{$order->id}, Transaction: {$transactionId}");
        } else {
            logger("PayMob payment failed for Order #{$order->id}, Transaction: {$transactionId}");
        }

        // Create and return DTO
        $paymentResponse = PaymentResponseDTO::create(
            success: $isSuccessful,
            transactionId: $transactionId,
            gateway: 'paymob',
            orderId: $order->id,
            amount: $order->total,
            currency: 'EGP',
            status: $isSuccessful ? 'successful' : 'failed',
            gatewayResponse: $gatewayResponse
        );

        return $paymentResponse;
    }
}