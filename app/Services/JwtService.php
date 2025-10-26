<?php

namespace App\Services;

use App\DTOs\Auth\TokenResponseDTO;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\JWTException;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;

/**
 * JWT Service
 *
 * This service handles JWT token operations including
 * generation, validation, refresh, and blacklisting.
 */
class JwtService
{
    /**
     * Generate JWT token for user
     */
    public function generateToken($user, bool $remember = false): TokenResponseDTO
    {
        try {
            $token = JWTAuth::fromUser($user);
            $ttl = $remember ? config('jwt.refresh_ttl') : config('jwt.ttl');

            return new TokenResponseDTO(
                accessToken: $token,
                expiresIn: $ttl * 60,
                expiresAt: now()->addMinutes($ttl)->toISOString(),
                tokenType: 'bearer'
            );
        } catch (JWTException $e) {
            throw new \Exception('Could not create token: ' . $e->getMessage());
        }
    }

    /**
     * Refresh JWT token
     */
    public function refreshToken(): TokenResponseDTO
    {
        try {
            $newToken = JWTAuth::refresh(JWTAuth::getToken());
            $ttl = config('jwt.ttl');

            return new TokenResponseDTO(
                accessToken: $newToken,
                expiresIn: $ttl * 60,
                expiresAt: now()->addMinutes($ttl)->toISOString(),
                tokenType: 'bearer'
            );
        } catch (TokenExpiredException $e) {
            throw new \Exception('Token has expired');
        } catch (TokenInvalidException $e) {
            throw new \Exception('Token is invalid');
        } catch (JWTException $e) {
            throw new \Exception('Could not refresh token: ' . $e->getMessage());
        }
    }


}
