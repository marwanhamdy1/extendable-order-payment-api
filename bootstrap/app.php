<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use App\Http\Middleware\JwtMiddleware;
use App\Support\Http\ApiResponse;
use App\Support\Http\StatusCode;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Validation\ValidationException;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\HttpKernel\Exception\MethodNotAllowedHttpException;
use Illuminate\Auth\AuthenticationException;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Log;
return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        //
       $middleware->alias([
            'jwt' => JwtMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        // Handle ModelNotFoundException (findOrFail)
        $exceptions->render(function (ModelNotFoundException $e, $request) {
            if ($request->is('api/*')) {
                return ApiResponse::notFound(__('messages.not_found'));
            }
        });

        // Handle ValidationException
        $exceptions->render(function (ValidationException $e, $request) {
            if ($request->is('api/*')) {
                return ApiResponse::validationError(
                    $e->errors(),
                    __('messages.validation_failed')
                );
            }
        });

        // Handle NotFoundHttpException (404 routes)
        $exceptions->render(function (NotFoundHttpException $e, $request) {
            if ($request->is('api/*')) {
                return ApiResponse::notFound(__('messages.not_found'));
            }
        });

        // Handle MethodNotAllowedHttpException (405)
        $exceptions->render(function (MethodNotAllowedHttpException $e, $request) {
            if ($request->is('api/*')) {
                return ApiResponse::error(
                    'Method not allowed',
                    StatusCode::METHOD_NOT_ALLOWED
                );
            }
        });

        // Handle AuthenticationException
        $exceptions->render(function (AuthenticationException $e, $request) {
            if ($request->is('api/*')) {
                return ApiResponse::unauthorized(__('messages.unauthenticated'));
            }
        });

        // Handle AuthorizationException
        $exceptions->render(function (AuthorizationException $e, $request) {
            if ($request->is('api/*')) {
                return ApiResponse::forbidden(__('messages.forbidden'));
            }
        });

        // Handle general exceptions
        $exceptions->render(function (\Exception $e, $request) {
            if ($request->is('api/*')) {
                // Log the exception for debugging
                Log::error('API Exception: ' . $e->getMessage(), [
                    'exception' => $e,
                    'request' => $request->all(),
                    'url' => $request->fullUrl(),
                ]);

                return ApiResponse::serverError(__('messages.server_error').' '.$e->getMessage());
            }
        });
    })->create();
