<?php

namespace App\Http\Controllers;

use App\DTOs\Common\ErrorResponseDTO;
use App\Support\Http\ApiResponse;

abstract class Controller
{
    /**
     * Handle service result and return appropriate API response
     *
     * @param mixed $result The result from service
     * @param string $successMethod The success method to call (success, created, etc.)
     * @param string|null $message Optional custom message
     * @param mixed|null $resource Optional resource class to transform the data
     * @return \Illuminate\Http\JsonResponse
     */
    protected function handleServiceResult($result, string $successMethod = 'success', ?string $message = null, ?string $resource = null)
{
    if ($result instanceof ErrorResponseDTO) {
        return ApiResponse::error(
            $result->getError(),
            $result->getStatusCode(),
            $result->getMessage(),
            $result->getDetails()
        );
    }

    // Laravel's Resource handles single/collection automatically
    if ($resource) {
        $data = is_countable($result) || is_iterable($result)
            ? $resource::collection($result)
            : new $resource($result);
    } else {
        $data = method_exists($result, 'toArray') ? $result->toArray() : $result;
    }

    $message ??= method_exists($result, 'getMessage') ? $result->getMessage() : null;

    return $successMethod === 'created'
        ? ApiResponse::created($data, $message ?? 'Created successfully')
        : ApiResponse::success($data, $message ?? 'Success');
}
}
