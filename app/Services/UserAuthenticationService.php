<?php

namespace App\Services;

use App\Contracts\UserAuthenticationInterface;
use App\DTOs\Auth\AuthResponseDTO;
use App\DTOs\Common\ErrorResponseDTO;
use App\DTOs\Auth\TokenResponseDTO;
use App\Support\Http\StatusCode;
use Tymon\JWTAuth\Exceptions\JWTException;

/**
 * User Authentication Service
 *
 * This service handles all user authentication operations
 * including registration, login, logout, and token management.
 */
class UserAuthenticationService
{
    protected UserAuthenticationInterface $repository;

    public function __construct(UserAuthenticationInterface $repository)
    {
        $this->repository = $repository;
    }

    /**
     * Register a new user
     */
    public function register(array $data): AuthResponseDTO|ErrorResponseDTO
    {
        try {
            return $this->repository->register($data);
        } catch (\Exception $e) {
            return new ErrorResponseDTO($e->getMessage());
        }
    }

    /**
     * Login user
     */
    public function login(array $credentials): AuthResponseDTO|ErrorResponseDTO
    {
        try {
            $result = $this->repository->login($credentials);

            if ($result instanceof ErrorResponseDTO) {
                return $result;
            }

            return $result;
        } catch (JWTException $e) {
            return new ErrorResponseDTO(
                $e->getMessage(),
                StatusCode::UNAUTHORIZED
            );
        } catch (\Exception $e) {
            return new ErrorResponseDTO(
                $e->getMessage(),
                StatusCode::INTERNAL_SERVER_ERROR
            );
        }
    }

    /**
     * Refresh JWT token
     */
    public function refreshToken(): TokenResponseDTO|ErrorResponseDTO
    {
        try {
            return $this->repository->refreshToken();
        } catch (\Exception $e) {
            return new ErrorResponseDTO(
                $e->getMessage(),
                StatusCode::UNAUTHORIZED
            );
        }
    }

}
