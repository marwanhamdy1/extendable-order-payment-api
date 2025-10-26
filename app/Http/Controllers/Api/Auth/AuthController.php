<?php

namespace App\Http\Controllers\Api\Auth;

use App\Http\Controllers\Controller;
use App\Services\UserAuthenticationService;
use App\Http\Requests\RegisterRequest;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\AuthResource;
use App\Http\Resources\TokenResource;
class AuthController extends Controller
{
    protected UserAuthenticationService $userAuthenticationService;

    public function __construct(UserAuthenticationService $userAuthenticationService)
    {
        $this->userAuthenticationService = $userAuthenticationService;
    }

    public function register(RegisterRequest $request)
    {
        $result = $this->userAuthenticationService->register($request->validated());
        return $this->handleServiceResult($result, 'created', 'User registered successfully', AuthResource::class);
    }
    public function login(LoginRequest $request)
    {
        $result = $this->userAuthenticationService->login($request->validated());
        return $this->handleServiceResult($result, 'success', 'Login successful', AuthResource::class);
    }
    public function refreshToken()
    {
        $result = $this->userAuthenticationService->refreshToken();
        return $this->handleServiceResult($result, 'success', 'Token refreshed successfully', TokenResource::class);
    }
}