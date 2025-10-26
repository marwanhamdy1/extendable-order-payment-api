<?php

namespace App\Repositories;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Order;
use App\Contracts\PaymentInterface;
use App\Services\Payments\PaymentGatewayFactory;
use App\Services\OrderOperationServices;
use App\DTOs\Common\ErrorResponseDTO;
use App\Support\Http\StatusCode;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
class PaymentRepository implements PaymentInterface
{
    protected OrderOperationServices $orderService;

    public function __construct(OrderOperationServices $orderService)
    {
        $this->orderService = $orderService;
    }
    private function checkPaymentPermission(Payment $payment): ?ErrorResponseDTO
    {
        if (!Gate::allows('is-owner', $payment->user_id)) {
            return new ErrorResponseDTO(
                'You do not have permission to access this order',
                StatusCode::FORBIDDEN
            );
        }
        return null;
    }
    public function getPaymentMethod() :Collection
    {
        return PaymentMethod::where('is_active', true)->get();
    }

    public function makePayment(string $orderId, string $type)
    {

        $order = $this->orderService->getOrderStatus($orderId);
        if($order instanceof ErrorResponseDTO){
            return $order;
        }
        if($order->status !== 'confirmed'){
            return new ErrorResponseDTO(
                'Order is not confirmed',
                StatusCode::BAD_REQUEST
            );
        }
        if($this->orderService->orderHasSuccessfulPayment($orderId)){
            return new ErrorResponseDTO(
                'Order has already been paid',
                StatusCode::BAD_REQUEST
            );
        }
        // Get the appropriate payment gateway
        $gateway = PaymentGatewayFactory::make($type);
        // Process payment through the gateway
        $paymentResponse = $gateway->process($order);
        $payment = Payment::create([
            'payment_id' => $paymentResponse->transactionId,
            'order_id' => $order->id,
            'user_id' => Auth::id(),
            'status' => $paymentResponse->status,
            'method' => $type,
            'amount' => $order->total,
            'meta' => $paymentResponse->gatewayResponse,
        ]);
        return $paymentResponse;
    }

    public function callback(string $paymentId)
    {
        // Handle payment callback
        $payment = Payment::where('user_id', Auth::id())->where('payment_id', $paymentId)->first();
        if(!$payment){
            return new ErrorResponseDTO(
                'Payment not found',
                StatusCode::NOT_FOUND
            );
        }
        return $payment;
    }

    public function getPaymentWithOrder(string $orderId)
    {
        // Get order details using order service
        $payment = Payment::where('user_id', Auth::id())->where('order_id', $orderId)->get();

        // Get payment details
        return $payment;
    }


}
