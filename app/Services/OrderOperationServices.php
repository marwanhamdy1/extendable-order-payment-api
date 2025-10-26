<?php

namespace App\Services;

use App\Contracts\OrderOperationInterface;
use App\DTOs\Order\OrderResponseDTO;
use App\DTOs\Common\ErrorResponseDTO;
use App\DTOs\Common\SuccessResponseDTO;

class OrderOperationServices
{
    protected OrderOperationInterface $repository;

    public function __construct(OrderOperationInterface $repository)
    {
        $this->repository = $repository;
    }
    public function createOrder(array $data): OrderResponseDTO|ErrorResponseDTO
    {
        $result = $this->repository->createOrder($data);

        // Repository already handles exceptions and returns ErrorResponseDTO
        if ($result instanceof ErrorResponseDTO) {
            return $result;
        }

        return $result;
    }
    public function getOrderById(int $id)
    {
        return $this->repository->getOrderById($id);
    }
    public function updateOrder(int $id, array $data): OrderResponseDTO|ErrorResponseDTO
    {
        $result = $this->repository->updateOrder($id, $data);

        return $result;
    }
    public function updateOrderItem(int $orderId, int $itemId, array $data): OrderResponseDTO|ErrorResponseDTO{
        return $this->repository->updateOrderItem($orderId, $itemId, $data);
    }

    public function deleteOrder(int $id): SuccessResponseDTO|ErrorResponseDTO
    {
        $result = $this->repository->deleteOrder($id);
        return $result;
    }
    public function getOrders($status)
    {
        return $this->repository->getOrders($status);
    }
    public function getOrderStatus($id)
    {
        return $this->repository->getOrderStatus($id);
    }
    public function orderHasSuccessfulPayment($orderId):bool
    {
        return $this->repository->orderHasSuccessfulPayment($orderId);
    }
}