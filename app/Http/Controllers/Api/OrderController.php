<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\OrderOperationServices;
use App\Http\Requests\CreateOrderRequest;
use App\Http\Requests\UpdateOrderRequest;
use App\DTOs\Order\OrderResponseDTO;
use App\DTOs\Common\ErrorResponseDTO;
use App\Support\Http\ApiResponse;
use Illuminate\Http\Request;
use App\Http\Requests\UpdateOrderItemRequest;
class OrderController extends Controller
{
    protected OrderOperationServices $orderOperationServices;

    public function __construct(OrderOperationServices $orderOperationServices)
    {
        $this->orderOperationServices = $orderOperationServices;
    }

    public function createOrder(CreateOrderRequest $request)
    {
        $result = $this->orderOperationServices->createOrder($request->validated());
        return $this->handleServiceResult($result, 'created');
    }

    public function updateOrder(UpdateOrderRequest $request, int $id)
    {
        $result = $this->orderOperationServices->updateOrder($id, $request->validated());
        return $this->handleServiceResult($result, 'success', 'Order updated successfully');
    }
    public function updateOrderItem(UpdateOrderItemRequest $request, int $orderId, int $itemId)
    {
        $result = $this->orderOperationServices->updateOrderItem($orderId, $itemId, $request->validated());
        return $this->handleServiceResult($result, 'success', 'Order item updated successfully');
    }

    public function deleteOrder(int $id)
    {
        $result = $this->orderOperationServices->deleteOrder($id);
        return $this->handleServiceResult($result, 'success', 'Order deleted successfully');
    }

    public function getOrder(int $id)
    {
        $result = $this->orderOperationServices->getOrderById($id);
        return $this->handleServiceResult($result, 'success', 'Order retrieved successfully');
    }

    public function getOrders(Request $request, string $status)
    {
        $result = $this->orderOperationServices->getOrders($status);
        return $this->handleServiceResult($result, 'success', 'Orders retrieved successfully');
    }
}
