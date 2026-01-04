<?php

declare(strict_types=1);

namespace App\Support\Result;

/**
 * Result type for explicit success/failure handling.
 *
 * @template T
 */
readonly class Result
{
    /**
     * @param T|null $value
     */
    private function __construct(
        private bool $success,
        private mixed $value = null,
        private ?string $error = null,
        private ?string $errorCode = null,
    ) {
    }

    /**
     * Create a successful result with a value.
     *
     * @template V
     *
     * @param V $value
     *
     * @return Result<V>
     */
    public static function success(mixed $value = null): self
    {
        return new self(success: true, value: $value);
    }

    /**
     * Create a failure result with an error message.
     *
     * @return Result<null>
     */
    public static function failure(string $error, ?string $errorCode = null): self
    {
        return new self(success: false, error: $error, errorCode: $errorCode);
    }

    /**
     * Check if the result represents success.
     */
    public function isSuccess(): bool
    {
        return $this->success;
    }

    /**
     * Check if the result represents failure.
     */
    public function isFailure(): bool
    {
        return ! $this->success;
    }

    /**
     * Get the success value.
     *
     * @return T|null
     */
    public function getValue(): mixed
    {
        return $this->value;
    }

    /**
     * Get the error message.
     */
    public function getError(): ?string
    {
        return $this->error;
    }

    /**
     * Get the error code.
     */
    public function getErrorCode(): ?string
    {
        return $this->errorCode;
    }

    /**
     * Transform the success value.
     *
     * @template U
     *
     * @param callable(T): U $fn
     *
     * @return Result<U>
     */
    public function map(callable $fn): self
    {
        if ($this->isFailure()) {
            return $this;
        }

        return self::success($fn($this->value));
    }

    /**
     * Chain another operation that returns a Result.
     *
     * @template U
     *
     * @param callable(T): Result<U> $fn
     *
     * @return Result<U>
     */
    public function flatMap(callable $fn): self
    {
        if ($this->isFailure()) {
            return $this;
        }

        return $fn($this->value);
    }

    /**
     * Get the value or a default.
     *
     * @template D
     *
     * @param D $default
     *
     * @return T|D
     */
    public function getOrDefault(mixed $default): mixed
    {
        return $this->isSuccess() ? $this->value : $default;
    }

    /**
     * Get the value or throw an exception.
     *
     * @return T
     *
     * @throws \RuntimeException
     */
    public function getOrThrow(): mixed
    {
        if ($this->isFailure()) {
            throw new \RuntimeException($this->error ?? 'Operation failed');
        }

        return $this->value;
    }
}
