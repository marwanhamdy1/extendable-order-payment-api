<?php

namespace App\Support\Http;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\App;

class ApiResponse
{
    /**
     * Success response
     */
    public static function success(
        mixed $data = null,
        string $message = 'Success',
        int $status = StatusCode::OK,
        mixed $meta = null
    ): JsonResponse {
        return response()->json([
            'success' => true,
            'message' => self::translateMessage($message),
            'data' => $data,
            'errors' => null,
            'meta' => $meta,
        ], $status);
    }

    /**
     * Error response
     */
    public static function error(
        string $message = 'Error occurred',
        int $status = StatusCode::BAD_REQUEST,
        mixed $errors = null,
        mixed $meta = null
    ): JsonResponse {
        return response()->json([
            'success' => false,
            'message' => self::translateMessage($message),
            'data' => null,
            'errors' => $errors,
            'meta' => $meta,
        ], $status);
    }

    /**
     * Created response (201)
     */
    public static function created(
        mixed $data = null,
        string $message = 'Created successfully'
    ): JsonResponse {
        return self::success($data, $message, StatusCode::CREATED);
    }

    /**
     * Accepted response (202)
     */
    public static function accepted(
        mixed $data = null,
        string $message = 'Request accepted'
    ): JsonResponse {
        return self::success($data, $message, StatusCode::ACCEPTED);
    }

    /**
     * No content response (204)
     */
    public static function noContent(): JsonResponse
    {
        return response()->json(null, StatusCode::NO_CONTENT);
    }

    /**
     * Not found response (404)
     */
    public static function notFound(string $message = 'Resource not found'): JsonResponse
    {
        return self::error($message, StatusCode::NOT_FOUND);
    }

    /**
     * Unauthorized response (401)
     */
    public static function unauthorized(string $message = 'Unauthorized'): JsonResponse
    {
        return self::error($message, StatusCode::UNAUTHORIZED);
    }

    /**
     * Forbidden response (403)
     */
    public static function forbidden(string $message = 'Forbidden'): JsonResponse
    {
        return self::error($message, StatusCode::FORBIDDEN);
    }

    /**
     * Validation error response (422)
     */
    public static function validationError(
        mixed $errors,
        string $message = 'Validation failed'
    ): JsonResponse {
        return self::error($message, StatusCode::UNPROCESSABLE_ENTITY, $errors);
    }

    /**
     * Conflict response (409)
     */
    public static function conflict(string $message = 'Resource conflict'): JsonResponse
    {
        return self::error($message, StatusCode::CONFLICT);
    }

    /**
     * Too many requests response (429)
     */
    public static function tooManyRequests(string $message = 'Too many requests'): JsonResponse
    {
        return self::error($message, StatusCode::TOO_MANY_REQUESTS);
    }

    /**
     * Internal server error response (500)
     */
    public static function serverError(string $message = 'Internal server error'): JsonResponse
    {
        return self::error($message, StatusCode::INTERNAL_SERVER_ERROR);
    }

    /**
     * Bad gateway response (502)
     */
    public static function badGateway(string $message = 'Bad gateway'): JsonResponse
    {
        return self::error($message, StatusCode::BAD_GATEWAY);
    }

    /**
     * Service unavailable response (503)
     */
    public static function serviceUnavailable(string $message = 'Service unavailable'): JsonResponse
    {
        return self::error($message, StatusCode::SERVICE_UNAVAILABLE);
    }

    /**
     * Paginated response
     */
    public static function paginated(
        mixed $data,
        mixed $pagination,
        string $message = 'Data retrieved successfully'
    ): JsonResponse {
        return self::success($data, $message, StatusCode::OK, [
            'pagination' => $pagination
        ]);
    }

    /**
     * Translate message if it's a translation key
     */
    private static function translateMessage(string $message): string
    {
        // Check if message looks like a translation key (contains dots or starts with specific patterns)
        if (str_contains($message, '.') || str_starts_with($message, 'messages.') || str_starts_with($message, 'api.')) {
            return __($message);
        }

        return $message;
    }

    /**
     * Custom response with full control
     */
    public static function custom(
        bool $success,
        mixed $data = null,
        string $message = '',
        int $status = StatusCode::OK,
        mixed $errors = null,
        mixed $meta = null
    ): JsonResponse {
        return response()->json([
            'success' => $success,
            'message' => self::translateMessage($message),
            'data' => $data,
            'errors' => $errors,
            'meta' => $meta,
        ], $status);
    }
}