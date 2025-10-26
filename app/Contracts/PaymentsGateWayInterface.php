<?php

namespace App\Contracts;
use App\Models\Order;
use App\DTOs\Payment\PaymentResponseDTO;
interface PaymentsGateWayInterface
{

    public function process(Order $order) :PaymentResponseDTO;
}
