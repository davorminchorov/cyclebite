<?php

declare(strict_types=1);

namespace App\Http\Resources;

use Illuminate\Http\JsonResponse;

/**
 * JSON:API error response builder.
 *
 * Formats errors according to JSON:API specification.
 */
class JsonApiError
{
    private string $message;

    private int $statusCode;

    public function __construct(string $message, int $statusCode = 422)
    {
        $this->message = $message;
        $this->statusCode = $statusCode;
    }

    /**
     * Create an error instance from a message.
     */
    public static function fromMessage(string $message): self
    {
        return new self($message);
    }

    /**
     * Convert the error to a response.
     */
    public function toResponse(): JsonResponse
    {
        return response()->json(
            [
                'errors' => [
                    [
                        'status' => (string) $this->statusCode,
                        'title' => 'Error',
                        'detail' => $this->message,
                    ],
                ],
            ],
            $this->statusCode,
            ['Content-Type' => 'application/vnd.api+json']
        );
    }

    /**
     * Create a validation error response.
     *
     * @param array<string, array<string>> $errors
     */
    public static function validation(array $errors): JsonResponse
    {
        $jsonApiErrors = [];

        foreach ($errors as $field => $messages) {
            foreach ($messages as $message) {
                $jsonApiErrors[] = [
                    'status' => '422',
                    'source' => [
                        'pointer' => "/data/attributes/{$field}",
                    ],
                    'title' => 'Validation Error',
                    'detail' => $message,
                ];
            }
        }

        return response()->json(
            ['errors' => $jsonApiErrors],
            422,
            ['Content-Type' => 'application/vnd.api+json']
        );
    }

    /**
     * Create a not found error response.
     */
    public static function notFound(string $message = 'Resource not found'): JsonResponse
    {
        return self::error('404', 'Not Found', $message);
    }

    /**
     * Create an unauthorized error response.
     */
    public static function unauthorized(string $message = 'Unauthorized'): JsonResponse
    {
        return self::error('401', 'Unauthorized', $message);
    }

    /**
     * Create a forbidden error response.
     */
    public static function forbidden(string $message = 'Forbidden'): JsonResponse
    {
        return self::error('403', 'Forbidden', $message);
    }

    /**
     * Create a bad request error response.
     */
    public static function badRequest(string $message): JsonResponse
    {
        return self::error('400', 'Bad Request', $message);
    }

    /**
     * Create an unprocessable entity error response (422).
     */
    public static function unprocessableEntity(string $message): JsonResponse
    {
        return self::error('422', 'Unprocessable Entity', $message);
    }

    /**
     * Create a conflict error response.
     */
    public static function conflict(string $message): JsonResponse
    {
        return self::error('409', 'Conflict', $message);
    }

    /**
     * Create an internal server error response.
     */
    public static function serverError(string $message = 'Internal Server Error'): JsonResponse
    {
        return self::error('500', 'Server Error', $message);
    }

    /**
     * Create a generic error response.
     */
    public static function error(
        string $status,
        string $title,
        string $detail,
        ?string $code = null
    ): JsonResponse {
        $error = [
            'status' => $status,
            'title' => $title,
            'detail' => $detail,
        ];

        if ($code !== null) {
            $error['code'] = $code;
        }

        return response()->json(
            ['errors' => [$error]],
            (int) $status,
            ['Content-Type' => 'application/vnd.api+json']
        );
    }

    /**
     * Create a response from a Result failure.
     */
    public static function fromResult(\App\Support\Result\Result $result): JsonResponse
    {
        $status = '422';
        $code = $result->getErrorCode();

        // Map error codes to HTTP status codes
        if ($code !== null) {
            $status = match ($code) {
                'not_found' => '404',
                'unauthorized' => '401',
                'forbidden' => '403',
                'conflict' => '409',
                default => '422',
            };
        }

        return self::error(
            $status,
            'Operation Failed',
            $result->getError() ?? 'An error occurred',
            $code
        );
    }
}
