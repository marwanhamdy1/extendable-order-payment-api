<?php
namespace App\Contracts;

use Illuminate\Http\JsonResponse;

interface UserAuthenticationInterface
{
    /**
     * Register a new user
     */
    public function register(array $data);

    /**
     * Login a user
     * with email and password
     */
    public function login(array $credentials);

    /**
     *  refresh token with access token (jwt)
     */
    public function refreshToken();

}
