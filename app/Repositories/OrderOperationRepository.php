<?php

namespace App\Repositories;
use App\Models\Order;
use App\Models\OrderItem;
use App\Contracts\OrderOperationInterface;
use App\DTOs\Order\OrderResponseDTO;
use App\DTOs\Common\ErrorResponseDTO;
use App\DTOs\Common\SuccessResponseDTO;
use App\Support\Http\StatusCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;
use App\Models\Payment;
class OrderOperationRepository implements OrderOperationInterface
{
    /**
     * Find order by ID with proper exception handling
     */
    private function findOrderById(int $id): Order|ErrorResponseDTO
    {
        return Order::with('orderItems')->findOrFail($id);

    }

    /**
     * Check if user has permission to access the order
     */
    private function checkOrderPermission(Order $order): ?ErrorResponseDTO
    {
        if (!Gate::allows('is-owner', $order->user_id)) {
            return new ErrorResponseDTO(
                'You do not have permission to access this order',
                StatusCode::FORBIDDEN
            );
        }
        return null;
    }

    /**
     * Check if order can be modified (status is pending)
     */
    private function checkOrderCanBeModified(Order $order): ?ErrorResponseDTO
    {
        if ($order->status !== 'pending') {
            return new ErrorResponseDTO(
                'Only pending orders can be modified',
                StatusCode::BAD_REQUEST
            );
        }
        return null;
    }

    /**
     * Check if order can be deleted (no payments and pending status)
     */
    private function checkOrderCanBeDeleted(Order $order): ?ErrorResponseDTO
    {
        if ($order->payments()->count() > 0) {
            return new ErrorResponseDTO(
                'Cannot delete order with associated payments',
                StatusCode::BAD_REQUEST
            );
        }

        if ($order->status !== 'pending') {
            return new ErrorResponseDTO(
                'Only pending orders can be deleted',
                StatusCode::BAD_REQUEST
            );
        }

        return null;
    }

    /**
     * Execute operation with transaction and error handling
     */
    private function executeWithTransaction(callable $callback, string $errorMessage = 'Operation failed'): mixed
    {
        try {
            return DB::transaction($callback);
        } catch (\Exception $e) {
            return new ErrorResponseDTO(
                $errorMessage . ': ' . $e->getMessage(),
                StatusCode::INTERNAL_SERVER_ERROR
            );
        }
    }

    public function createOrder(array $data)
    {
        return $this->executeWithTransaction(function () use ($data) {
            // Calculate total using array_sum (fast way)
            $total = array_sum(array_map(function($item) {
                return $item['price'] * $item['quantity'];
            }, $data['items']));

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'total' => $total,
                'status' => 'pending',
                'notes' => $data['notes'] ?? null,
            ]);

            // Prepare order items for bulk insert
            $orderItems = array_map(function($item) use ($order) {
                return [
                    'order_id' => $order->id,
                    'product_name' => $item['product_name'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['price'] * $item['quantity'],
                    'created_at' => now(),
                    'updated_at' => now(),
                ];
            }, $data['items']);

            // Bulk insert order items
            OrderItem::insert($orderItems);

            // Load order with items for response
            $order->load('orderItems');

            return OrderResponseDTO::fromOrder($order, 'Order created successfully');
        }, 'Failed to create order');
    }
    public function getOrderById(int $id)
    {
        $orderResult = $this->findOrderById($id);
        if ($orderResult instanceof ErrorResponseDTO) {
            return $orderResult;
        }

        $permissionError = $this->checkOrderPermission($orderResult);
        if ($permissionError) {
            return $permissionError;
        }

        return OrderResponseDTO::fromOrder($orderResult, 'Order retrieved successfully');
    }
    public function updateOrder(int $id, array $data)
    {
        $orderResult = $this->findOrderById($id);
        if ($orderResult instanceof ErrorResponseDTO) {
            return $orderResult;
        }

        $permissionError = $this->checkOrderPermission($orderResult);
        if ($permissionError) {
            return $permissionError;
        }

        $modificationError = $this->checkOrderCanBeModified($orderResult);
        if ($modificationError) {
            return $modificationError;
        }

        $orderResult->update($data);
        $orderResult->load('orderItems');

        return OrderResponseDTO::fromOrder($orderResult, 'Order updated successfully');
    }
    public function updateOrderItem(int $orderId, int $itemId, array $data)
    {
        return $this->executeWithTransaction(function () use ($orderId, $itemId, $data) {
            $orderResult = $this->findOrderById($orderId);
            if ($orderResult instanceof ErrorResponseDTO) {
                return $orderResult;
            }

            $permissionError = $this->checkOrderPermission($orderResult);
            if ($permissionError) {
                return $permissionError;
            }

            $modificationError = $this->checkOrderCanBeModified($orderResult);
            if ($modificationError) {
                return $modificationError;
            }

            $orderItem = OrderItem::findOrFail($itemId);

            // Update the order item
            $orderItem->update($data);

            // Recalculate subtotal if price or quantity changed
            if (isset($data['price']) || isset($data['quantity'])) {
                $orderItem->subtotal = $orderItem->price * $orderItem->quantity;
                $orderItem->save();
            }

            // Recalculate order total
            $orderResult->recalculateTotal();

            // Reload the order with its relationships
            $orderResult->load('orderItems');

            return OrderResponseDTO::fromOrder($orderResult, 'Order item updated successfully');
        }, 'Failed to update order item');
    }
    public function deleteOrder(int $id)
    {
        return $this->executeWithTransaction(function () use ($id) {
            $orderResult = $this->findOrderById($id);
            if ($orderResult instanceof ErrorResponseDTO) {
                return $orderResult;
            }

            $permissionError = $this->checkOrderPermission($orderResult);
            if ($permissionError) {
                return $permissionError;
            }

            $deletionError = $this->checkOrderCanBeDeleted($orderResult);
            if ($deletionError) {
                return $deletionError;
            }

            // Delete order items first (cascade should handle this, but being explicit)
            $orderResult->orderItems()->delete();
            $orderResult->delete();

            // For delete operations, we'll return a simple success response
            // Since the order is deleted, we can't return the order object
            return new \App\DTOs\Common\SuccessResponseDTO(
                'Order deleted successfully',
                'Order deleted successfully'
            );
        }, 'Failed to delete order');
    }
    public function getOrders($status)
    {
        if(!in_array($status, ['pending', 'confirmed', 'cancelled'])) {
            return new ErrorResponseDTO(
                'Invalid status',
                StatusCode::BAD_REQUEST
            );
        }
        return Order::where('user_id', Auth::id())->where('status', $status)->cursorPaginate(10);
    }

    public function getOrderStatus($id)
    {
        $orderResult = $this->findOrderById($id);
        if ($orderResult instanceof ErrorResponseDTO) {
            return $orderResult;
        }

        return $orderResult;
    }
public function orderHasSuccessfulPayment($orderId):bool
{
    return Payment::where('order_id', $orderId)->where('status', 'successful')->exists();
}
}