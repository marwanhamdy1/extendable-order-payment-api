<?php

namespace App\Contracts;
use App\Models\Order;
use Illuminate\Database\Eloquent\Collection;
interface PaymentInterface
{
    public function getPaymentMethod(): Collection;
    public function makePayment(string $orderId , string $type);

    public function callback(string $paymentId);
    public function getPaymentWithOrder(string $orderId);
}