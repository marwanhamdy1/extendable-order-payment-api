<?php

namespace App\DTOs\Auth;

/**
 * Token Response DTO
 *
 * This DTO represents the response data for token operations
 * including token refresh.
 */
class TokenResponseDTO
{
    public function __construct(
        public readonly string $accessToken,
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
            accessToken: $data['access_token'],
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
            'access_token' => $this->accessToken,
            'token_type' => $this->tokenType,
            'expires_in' => $this->expiresIn,
            'expires_at' => $this->expiresAt
        ];
    }

    /**
     * Get access token
     */
    public function getAccessToken(): string
    {
        return $this->accessToken;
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
