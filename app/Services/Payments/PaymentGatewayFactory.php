<?php

namespace App\Services\Payments;

use InvalidArgumentException;
use App\Contracts\PaymentsGateWayInterface;
use App\Services\Payments\StripeGateway;
use App\Services\Payments\PaypalGateway;
use App\Services\Payments\PayMobGateway;

class PaymentGatewayFactory
{

   private static array $instances = [];

    public static function make(string $method): PaymentsGateWayInterface
    {
        $method = strtolower($method);

        if (isset(self::$instances[$method])) {
            return self::$instances[$method];
        }

        return self::$instances[$method] = match ($method) {
            'paypal' => new PaypalGateway(),
            'stripe' => new StripeGateway(),
            'paymob' => new PayMobGateway(),
            default => throw new InvalidArgumentException("Unsupported payment method: $method"),
        };
    }

}
