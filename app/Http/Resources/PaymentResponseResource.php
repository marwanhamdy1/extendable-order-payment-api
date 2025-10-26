<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PaymentResponseResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'success' => $this->success,
            'transaction_id' => $this->transactionId,
            'gateway' => $this->gateway,
            'order_id' => $this->orderId,
            'amount' => $this->amount,
            'formatted_amount' => number_format($this->amount, 2),
            'currency' => $this->currency,
            'status' => $this->status,
            'timestamp' => $this->timestamp,
            'gateway_response' => $this->gatewayResponse,
        ];
    }
}
