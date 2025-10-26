<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MakePaymentRequest;
use App\Services\PaymentServices;
use App\Http\Resources\PaymentMethodResource;
use App\Http\Resources\PaymentResource;
use App\Http\Resources\PaymentResponseResource;

class PaymentController extends Controller
{
    protected PaymentServices $paymentService;
    public function __construct(PaymentServices $paymentService)
    {
        $this->paymentService = $paymentService;
    }
    public function getPaymentMethod()
    {
        $result = $this->paymentService->getPaymentMethod();
        return $this->handleServiceResult($result, 'success', 'Payment methods retrieved successfully', PaymentMethodResource::class);
    }
    public function makePayment(MakePaymentRequest $request)
    {
        $result = $this->paymentService->makePayment($request->order_id, $request->payment_method);
        return $this->handleServiceResult($result, 'success', 'Payment processed successfully', PaymentResponseResource::class);
    }
    public function callback(string $paymentId)
    {
        $result = $this->paymentService->callback($paymentId);
        return $this->handleServiceResult($result, 'success', 'Payment callback processed successfully', PaymentResource::class);
    }
    public function getPaymentWithOrder(string $orderId)
    {
        $result = $this->paymentService->getPaymentWithOrder($orderId);
        return $this->handleServiceResult($result, 'success', 'Payment with order retrieved successfully', PaymentResource::class);
    }
}