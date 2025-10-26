<?php

namespace App\Repositories;

use App\Contracts\UserAuthenticationInterface;
use App\DTOs\Auth\AuthResponseDTO;
use App\DTOs\Common\ErrorResponseDTO;
use App\DTOs\Auth\TokenResponseDTO;
use App\Models\User;
use App\Services\JwtService;
use App\Support\Http\StatusCode;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserAuthenticationRepository implements UserAuthenticationInterface
{
    protected JwtService $jwtService;

    public function __construct(JwtService $jwtService)
    {
        $this->jwtService = $jwtService;
    }

    /**
     * Register a new user
     */
    public function register(array $data): AuthResponseDTO
    {
        $user = User::create($data);
        $tokenData = $this->jwtService->generateToken($user);

        return new AuthResponseDTO(
            user: $user,
            token: $tokenData->getAccessToken(),
            expiresIn: $tokenData->getExpiresIn(),
            expiresAt: $tokenData->getExpiresAt(),
            tokenType: $tokenData->getTokenType()
        );
    }

    /**
     * Login user and return token using JwtService
     */
    public function login(array $credentials): AuthResponseDTO|ErrorResponseDTO
    {
        // Find user by email first
        $user = User::where('email', $credentials['email'])->first();

        if (!$user) {
            return new ErrorResponseDTO(
                __('messages.login_failed'),
                StatusCode::UNAUTHORIZED
            );
        }

        // Check password
        if (!Hash::check($credentials['password'], $user->password)) {
            return new ErrorResponseDTO(
                __('messages.login_failed'),
                StatusCode::UNAUTHORIZED
            );
        }

        // Create token using JwtService
        $tokenData = $this->jwtService->generateToken($user);

        return new AuthResponseDTO(
            user: $user,
            token: $tokenData->getAccessToken(),
            expiresIn: $tokenData->getExpiresIn(),
            expiresAt: $tokenData->getExpiresAt(),
            tokenType: $tokenData->getTokenType()
        );
    }

    /**
     * Refresh token using JwtService
     */
    public function refreshToken(): TokenResponseDTO
    {
        try {
            return $this->jwtService->refreshToken();
        } catch (\Exception $e) {
            throw new \Exception('Could not refresh token: ' . $e->getMessage());
        }
    }
}
