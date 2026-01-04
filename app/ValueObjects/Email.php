<?php

declare(strict_types=1);

namespace App\ValueObjects;

use InvalidArgumentException;

/**
 * Email address value object.
 */
readonly class Email
{
    public function __construct(
        public string $value,
    ) {
        if (! filter_var($value, FILTER_VALIDATE_EMAIL)) {
            throw new InvalidArgumentException(
                sprintf('Invalid email address: %s', $value)
            );
        }
    }

    /**
     * Get the email address as a string.
     */
    public function toString(): string
    {
        return $this->value;
    }

    /**
     * Get the local part (before @).
     */
    public function localPart(): string
    {
        return explode('@', $this->value)[0];
    }

    /**
     * Get the domain part (after @).
     */
    public function domain(): string
    {
        return explode('@', $this->value)[1];
    }

    /**
     * Get a normalized version (lowercase).
     */
    public function normalized(): self
    {
        return new self(strtolower($this->value));
    }

    /**
     * Check if this email equals another.
     */
    public function equals(Email $other): bool
    {
        return strtolower($this->value) === strtolower($other->value);
    }

    public function __toString(): string
    {
        return $this->value;
    }
}
