<?php

namespace App\Services;

use App\Contracts\PaymentInterface;

class PaymentServices
{
     protected PaymentInterface $repository;

    public function __construct(PaymentInterface $repository)
    {
        $this->repository = $repository;
    }
    public function getPaymentMethod()
    {
        return $this->repository->getPaymentMethod();
    }
    public function makePayment(string $orderId, string $type)
    {
        return $this->repository->makePayment($orderId, $type);
    }
    public function callback(string $paymentId)
    {
        return $this->repository->callback($paymentId);
    }
    public function getPaymentWithOrder(string $orderId)
    {
        return $this->repository->getPaymentWithOrder($orderId);
    }
}
