<?php

namespace App\DTOs\Common;

use App\Support\Http\StatusCode;

/**
 * Error Response DTO
 *
 * This DTO represents error responses for (general) DTOs classes.
 */
class ErrorResponseDTO
{
    public function __construct(
        public readonly string $error,
        public readonly int $statusCode = StatusCode::BAD_REQUEST,
        public readonly ?string $message = null,
        public readonly ?array $details = null
    ) {}

    /**
     * Create from array data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            error: $data['error'],
            statusCode: $data['status_code'] ?? StatusCode::BAD_REQUEST,
            message: $data['message'] ?? null,
            details: $data['details'] ?? null
        );
    }

    /**
     * Convert to array
     */
    public function toArray(): array
    {
        return [
            'error' => $this->error,
            'status_code' => $this->statusCode,
            'message' => $this->message,
            'details' => $this->details
        ];
    }

    /**
     * Get error message
     */
    public function getError(): string
    {
        return $this->error;
    }

    /**
     * Get status code
     */
    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    /**
     * Get additional message
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }

    /**
     * Get error details
     */
    public function getDetails(): ?array
    {
        return $this->details;
    }
}
