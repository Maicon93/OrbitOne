<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;

abstract class BaseApiController
{
    protected function responseOk(array $data = [], string $message = null): JsonResponse
    {
        $response = ['data' => $data];

        if ($message) {
            $response['message'] = $message;
        }

        return response()->json($response);
    }

    protected function responseCreated(array $data = [], string $message = null): JsonResponse
    {
        $response = ['data' => $data];

        if ($message) {
            $response['message'] = $message;
        }

        return response()->json($response, 201);
    }

    protected function responseNotFound(string $message = 'Resource not found'): JsonResponse
    {
        return response()->json(['message' => $message], 404);
    }

    protected function responseError(string $message, int $status = 500): JsonResponse
    {
        return response()->json(['message' => $message], $status);
    }
}
