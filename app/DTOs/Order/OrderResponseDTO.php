<?php

namespace App\DTOs\Order;

/**
 * Order Response DTO
 *
 * This DTO represents the response data for order operations
 * including order creation, updates, and retrieval.
 */
class OrderResponseDTO
{
    public function __construct(
        public readonly object $order,
        public readonly ?array $orderItems = null,
        public readonly ?array $payments = null,
        public readonly ?string $message = null
    ) {
        // Constructor body is empty since we can't modify readonly properties
        // Relationships should be loaded before creating the DTO
    }

    /**
     * Create from Order model
     */
    public static function fromOrder(object $order, ?string $message = null): self
    {
        return new self(
            order: $order,
            orderItems: $order->relationLoaded('orderItems') ? $order->orderItems->toArray() : null,
            payments: $order->relationLoaded('payments') ? $order->payments->toArray() : null,
            message: $message
        );
    }

    /**
     * Create from array data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            order: $data['order'],
            orderItems: $data['order_items'] ?? null,
            payments: $data['payments'] ?? null,
            message: $data['message'] ?? null
        );
    }

    /**
     * Convert to array
     */
    public function toArray(): array
    {
        $response = [
            'order' => [
                'id' => $this->order->id,
                'user_id' => $this->order->user_id,
                'total' => $this->order->total,
                'status' => $this->order->status,
                'notes' => $this->order->notes,
                'created_at' => $this->order->created_at,
                'updated_at' => $this->order->updated_at,
            ]
        ];

        if ($this->orderItems) {
            $response['order']['items'] = $this->orderItems;
        }

        if ($this->payments) {
            $response['order']['payments'] = $this->payments;
        }

        if ($this->message) {
            $response['message'] = $this->message;
        }

        return $response;
    }

    /**
     * Get order object
     */
    public function getOrder(): object
    {
        return $this->order;
    }

    /**
     * Get order items
     */
    public function getOrderItems(): ?array
    {
        return $this->orderItems;
    }

    /**
     * Get payments
     */
    public function getPayments(): ?array
    {
        return $this->payments;
    }

    /**
     * Get message
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }

    /**
     * Get formatted total
     */
    public function getFormattedTotal(): string
    {
        return number_format($this->order->total, 2);
    }

    /**
     * Check if order has items
     */
    public function hasItems(): bool
    {
        return !empty($this->orderItems);
    }

    /**
     * Check if order has payments
     */
    public function hasPayments(): bool
    {
        return !empty($this->payments);
    }

    /**
     * Get order status
     */
    public function getStatus(): string
    {
        return $this->order->status;
    }

    /**
     * Check if order is pending
     */
    public function isPending(): bool
    {
        return $this->order->status === 'pending';
    }

    /**
     * Check if order is confirmed
     */
    public function isConfirmed(): bool
    {
        return $this->order->status === 'confirmed';
    }

    /**
     * Check if order is cancelled
     */
    public function isCancelled(): bool
    {
        return $this->order->status === 'cancelled';
    }
}