<?php

namespace App\Helpers;

use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;

class ResponseHelper
{
    /**
     * Send success response
     *
     * @param mixed|null $data
     * @param string $message
     * @param int|null $statusCode
     * @return JsonResponse
     */
    public static function success(mixed $data = null, string $message = 'Success', ?int $statusCode = null): JsonResponse
    {
        $response = [
            'success' => true,
            'message' => $message,
        ];

        if ($data !== null) {
            $response['data'] = $data;
        }

        $statusCode = $statusCode ?? ResponseAlias::HTTP_OK;
        return response()->json($response, $statusCode);
    }

    /**
     * Send created response
     *
     * @param mixed|null $data
     * @param string $message
     * @return JsonResponse
     */
    public static function created(mixed $data = null, string $message = 'Created successfully'): JsonResponse
    {
        return self::success($data, $message, ResponseAlias::HTTP_CREATED);
    }

    /**
     * Send error response
     *
     * @param string $message
     * @param int|null $statusCode
     * @param mixed|null $errors
     * @return JsonResponse
     */
    public static function error(string $message = 'An error occurred', ?int $statusCode = null, mixed $errors = null): JsonResponse
    {
        $response = [
            'success' => false,
            'message' => $message,
        ];

        if ($errors !== null) {
            $response['errors'] = $errors;
        }

        $statusCode = $statusCode ?? ResponseAlias::HTTP_BAD_REQUEST;
        return response()->json($response, $statusCode);
    }

    /**
     * Send validation error response
     *
     * @param mixed $errors
     * @param string $message
     * @return JsonResponse
     */
    public static function validationError(mixed $errors, string $message = 'Validation failed'): JsonResponse
    {
        return self::error($message, ResponseAlias::HTTP_UNPROCESSABLE_ENTITY, $errors);
    }

    /**
     * Send unauthorized response
     *
     * @param string $message
     * @return JsonResponse
     */
    public static function unauthorized(string $message = 'Unauthorized'): JsonResponse
    {
        return self::error($message, ResponseAlias::HTTP_UNAUTHORIZED);
    }

    /**
     * Send forbidden response
     *
     * @param string $message
     * @return JsonResponse
     */
    public static function forbidden(string $message = 'Forbidden'): JsonResponse
    {
        return self::error($message, ResponseAlias::HTTP_FORBIDDEN);
    }

    /**
     * Send not found response
     *
     * @param string $message
     * @return JsonResponse
     */
    public static function notFound(string $message = 'Resource not found'): JsonResponse
    {
        return self::error($message, ResponseAlias::HTTP_NOT_FOUND);
    }

    /**
     * Send internal server error response
     *
     * @param string $message
     * @return JsonResponse
     */
    public static function serverError(string $message = 'Internal server error'): JsonResponse
    {
        return self::error($message, ResponseAlias::HTTP_INTERNAL_SERVER_ERROR);
    }
}

