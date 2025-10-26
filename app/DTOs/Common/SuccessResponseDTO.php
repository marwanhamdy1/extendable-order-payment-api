<?php

namespace App\DTOs\Common;

/**
 * Success Response DTO
 *
 * This DTO represents success responses for general operations.
 */
class SuccessResponseDTO
{
    public function __construct(
        public readonly string $message,
        public readonly ?string $details = null,
        public readonly ?array $data = null
    ) {}

    /**
     * Create from array data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            message: $data['message'],
            details: $data['details'] ?? null,
            data: $data['data'] ?? null
        );
    }

    /**
     * Convert to array
     */
    public function toArray(): array
    {
        $response = [
            'message' => $this->message
        ];

        if ($this->details) {
            $response['details'] = $this->details;
        }

        if ($this->data) {
            $response['data'] = $this->data;
        }

        return $response;
    }

    /**
     * Get message
     */
    public function getMessage(): string
    {
        return $this->message;
    }

    /**
     * Get details
     */
    public function getDetails(): ?string
    {
        return $this->details;
    }

    /**
     * Get data
     */
    public function getData(): ?array
    {
        return $this->data;
    }
}
