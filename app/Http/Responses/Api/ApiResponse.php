<?php

namespace App\Http\Responses\Api;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Response;

class ApiResponse
{
    /**
     * Return a successful JSON response.
     */
    public static function success(string $message = '', $data = null, int $statusCode = 200): JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message ?? 'تمت العملية بنجاح',
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Return an error JSON response.
     */
    public static function error(string $message = '', $errors = null, int $statusCode = 400): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message ?? 'حدث خطأ ما',
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        return response()->json($response, $statusCode);
    }

    /**
     * Return a validation error JSON response.
     */
    public static function validationError($errors, string $message = ''): JsonResponse
    {
        return self::error(
            $message ?? 'خطأ في التحقق',
            $errors,
            422
        );
    }

    /**
     * Return an unauthorized JSON response.
     */
    public static function unauthorized(string $message = ''): JsonResponse
    {
        return self::error(
            $message ?? 'غير مصرح بالوصول',
            null,
            401
        );
    }

    /**
     * Return a forbidden JSON response.
     */
    public static function forbidden(string $message = ''): JsonResponse
    {
        return self::error(
            $message ?? 'غير مسموح بالوصول',
            null,
            403
        );
    }

    /**
     * Return a not found JSON response.
     */
    public static function notFound(string $message = ''): JsonResponse
    {
        return self::error(
            $message ?? 'العنصر غير موجود',
            null,
            404
        );
    }

    /**
     * Return a server error JSON response.
     */
    public static function serverError(string $message = '', ?\Throwable $exception = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message ?? 'حدث خطأ في الخادم',
        ];

        if ($exception !== null && config('app.debug')) {
            $response['debug'] = [
                'message' => $exception->getMessage(),
                'file' => $exception->getFile(),
                'line' => $exception->getLine(),
                'trace' => $exception->getTraceAsString(),
            ];
        }

        return response()->json($response, 500);
    }
}
