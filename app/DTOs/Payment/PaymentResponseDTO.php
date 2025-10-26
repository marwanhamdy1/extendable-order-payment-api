<?php

namespace App\DTOs\Payment;

class PaymentResponseDTO
{
    public function __construct(
        public bool $success,
        public string $transactionId,
        public string $gateway,
        public int $orderId,
        public float $amount,
        public string $currency,
        public string $status,
        public string $timestamp,
        public array $gatewayResponse
    ) {}

    public function toArray(): array
    {
        return [
            'success' => $this->success,
            'transaction_id' => $this->transactionId,
            'data' => [
                'gateway' => $this->gateway,
                'order_id' => $this->orderId,
                'amount' => $this->amount,
                'currency' => $this->currency,
                'transaction_id' => $this->transactionId,
                'status' => $this->status,
                'timestamp' => $this->timestamp,
                'gateway_response' => $this->gatewayResponse
            ]
        ];
    }

    public static function create(
        bool $success,
        string $transactionId,
        string $gateway,
        int $orderId,
        float $amount,
        string $currency,
        string $status,
        array $gatewayResponse
    ): self {
        return new self(
            success: $success,
            transactionId: $transactionId,
            gateway: $gateway,
            orderId: $orderId,
            amount: $amount,
            currency: $currency,
            status: $status,
            timestamp: now()->toISOString(),
            gatewayResponse: $gatewayResponse
        );
    }
}