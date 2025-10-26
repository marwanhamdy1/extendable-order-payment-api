<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;
use Tymon\JWTAuth\Facades\JWTAuth;
use Tymon\JWTAuth\Exceptions\TokenExpiredException;
use Tymon\JWTAuth\Exceptions\TokenInvalidException;
use Tymon\JWTAuth\Exceptions\JWTException;
use App\Support\Http\ApiResponse;
use App\Support\Http\StatusCode;

class JwtMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $user = JWTAuth::parseToken()->authenticate();
            if (!$user) {
                return ApiResponse::error(
                    __('messages.unauthenticated'),
                    StatusCode::UNAUTHORIZED,
                    __('messages.token_invalid')
                );
            }
            // Ensure the authenticated user is set for the request
            Auth::setUser($user);
        } catch (TokenExpiredException $e) {
            return ApiResponse::error(
                __('messages.unauthenticated'),
                StatusCode::UNAUTHORIZED,
                __('messages.token_expired')
            );
        } catch (TokenInvalidException $e) {
            return ApiResponse::error(
                __('messages.unauthenticated'),
                StatusCode::UNAUTHORIZED,
                __('messages.token_invalid')
            );
        } catch (JWTException $e) {
            return ApiResponse::error(
                __('messages.unauthenticated'),
                StatusCode::UNAUTHORIZED,
                __('messages.token_absent')
            );
        }

        return $next($request);
    }
}
