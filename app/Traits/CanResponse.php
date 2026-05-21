<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait CanResponse
{
    protected function successResponse(
        mixed $data = null,
        string $message = 'Success',
        int $status = 200,
        array $meta = []
    ): JsonResponse {
        return response()->json([
            'statusCode' => $status,
            'success' => true,
            'message' => $message,
            'data' => $data,
            'meta' => $meta,
        ], $status);
    }

    protected function errorResponse(
        string $message = 'Error',
        int $status = 400,
        mixed $errors = null
    ): JsonResponse {
        return response()->json([
            'statusCode' => $status,
            'success' => false,
            'message' => $message,
            'errors' => $errors,
        ], $status);
    }
}
