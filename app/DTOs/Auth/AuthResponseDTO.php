<?php

namespace App\DTOs\Auth;

/**
 * Authentication Response DTO
 *
 * This DTO represents the response data for authentication operations
 * including login, register, and token refresh.
 */
class AuthResponseDTO
{
    public function __construct(
        public readonly object $user,
        public readonly string $token,
        public readonly int $expiresIn,
        public readonly string $expiresAt,
        public readonly string $tokenType = 'bearer'
    ) {}

    /**
     * Create from array data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            user: $data['user'],
            token: $data['token'],
            tokenType: $data['token_type'] ?? 'bearer',
            expiresIn: $data['expires_in'],
            expiresAt: $data['expires_at']
        );
    }

    /**
     * Convert to array
     */
    public function toArray(): array
    {
        return [
            'user' => $this->user,
            'token' => $this->token,
            'token_type' => $this->tokenType,
            'expires_in' => $this->expiresIn,
            'expires_at' => $this->expiresAt
        ];
    }

    /**
     * Get user object
     */
    public function getUser(): object
    {
        return $this->user;
    }

    /**
     * Get token
     */
    public function getToken(): string
    {
        return $this->token;
    }

    /**
     * Get token type
     */
    public function getTokenType(): string
    {
        return $this->tokenType;
    }

    /**
     * Get expires in seconds
     */
    public function getExpiresIn(): int
    {
        return $this->expiresIn;
    }

    /**
     * Get expires at timestamp
     */
    public function getExpiresAt(): string
    {
        return $this->expiresAt;
    }
}
