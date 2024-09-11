<?php

namespace App\Traits;

use Illuminate\Http\JsonResponse;

trait ResponseAPI 
{
    public function coreResponse($data = null, $isSuccess = true, $message = '', $statusCode = 200) : JsonResponse
    {
        if (!$message) {
            return response()->json(['message' => 'Message is required'], 500);
        }

        if ($isSuccess) {
            return response()->json([
                'message' => $message,
                'error' => false,
                'code' => $statusCode,
                'results' => $data
            ], $statusCode);
        } else {
            return response()->json([
                'message' => $message,
                'error' => true,
                'code' => $statusCode,
            ], $statusCode);
        }
    }

    public function success($message, $data, $statusCode = 200): JsonResponse
    {
        return $this->coreResponse($data, true, $message, $statusCode);
    }

    public function error($message, $statusCode = 400): JsonResponse
    {
        return $this->coreResponse(null, false, $message, $statusCode);
    }
}
