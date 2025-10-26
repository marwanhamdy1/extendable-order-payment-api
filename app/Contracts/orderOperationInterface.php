<?php

namespace App\Contracts;

interface OrderOperationInterface
{
    public function createOrder(array $data);
    public function getOrderById(int $id);
    public function updateOrder(int $id, array $data);
    public function updateOrderItem(int $orderId, int $itemId, array $data);
    public function deleteOrder(int $id);
    public function getOrders($status);
    public function getOrderStatus($id);
    public function orderHasSuccessfulPayment($orderId):bool;

}
