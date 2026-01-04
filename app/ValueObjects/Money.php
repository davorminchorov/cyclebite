<?php

declare(strict_types=1);

namespace App\ValueObjects;

use InvalidArgumentException;

/**
 * Money value object representing monetary amounts.
 *
 * All amounts are stored as integer cents to avoid floating-point issues.
 * Example: 1299 = $12.99
 */
readonly class Money
{
    /**
     * @param int $amountInCents Amount in smallest currency unit (cents)
     * @param string $currency ISO 4217 currency code
     */
    public function __construct(
        public int $amountInCents,
        public string $currency = 'USD',
    ) {
        if ($amountInCents < 0) {
            throw new InvalidArgumentException('Amount cannot be negative');
        }

        if (strlen($currency) !== 3) {
            throw new InvalidArgumentException('Currency must be a 3-letter ISO 4217 code');
        }
    }

    /**
     * Create from a decimal amount (e.g., 12.99).
     */
    public static function fromDecimal(float $amount, string $currency = 'USD'): self
    {
        return new self(
            amountInCents: (int) round($amount * 100),
            currency: $currency,
        );
    }

    /**
     * Create a zero amount.
     */
    public static function zero(string $currency = 'USD'): self
    {
        return new self(amountInCents: 0, currency: $currency);
    }

    /**
     * Get the amount as a decimal.
     */
    public function toDecimal(): float
    {
        return $this->amountInCents / 100;
    }

    /**
     * Format as a display string.
     */
    public function format(): string
    {
        return sprintf('$%.2f', $this->toDecimal());
    }

    /**
     * Add another money amount.
     */
    public function add(Money $other): self
    {
        $this->ensureSameCurrency($other);

        return new self(
            amountInCents: $this->amountInCents + $other->amountInCents,
            currency: $this->currency,
        );
    }

    /**
     * Subtract another money amount.
     */
    public function subtract(Money $other): self
    {
        $this->ensureSameCurrency($other);

        $result = $this->amountInCents - $other->amountInCents;

        if ($result < 0) {
            throw new InvalidArgumentException('Result cannot be negative');
        }

        return new self(
            amountInCents: $result,
            currency: $this->currency,
        );
    }

    /**
     * Multiply by a factor.
     */
    public function multiply(int $factor): self
    {
        return new self(
            amountInCents: $this->amountInCents * $factor,
            currency: $this->currency,
        );
    }

    /**
     * Check if this amount equals another.
     */
    public function equals(Money $other): bool
    {
        return $this->amountInCents === $other->amountInCents
            && $this->currency === $other->currency;
    }

    /**
     * Check if this amount is greater than another.
     */
    public function greaterThan(Money $other): bool
    {
        $this->ensureSameCurrency($other);

        return $this->amountInCents > $other->amountInCents;
    }

    /**
     * Check if this amount is less than another.
     */
    public function lessThan(Money $other): bool
    {
        $this->ensureSameCurrency($other);

        return $this->amountInCents < $other->amountInCents;
    }

    /**
     * Check if this amount is zero.
     */
    public function isZero(): bool
    {
        return $this->amountInCents === 0;
    }

    private function ensureSameCurrency(Money $other): void
    {
        if ($this->currency !== $other->currency) {
            throw new InvalidArgumentException(
                sprintf('Currency mismatch: %s vs %s', $this->currency, $other->currency)
            );
        }
    }
}
