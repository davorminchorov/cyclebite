<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\Identity\SnowflakeGenerator;
use EventSauce\EventSourcing\AggregateRootId;

/**
 * Order aggregate root ID.
 */
readonly class OrderId implements AggregateRootId
{
    private function __construct(
        private string $id,
    ) {}

    /**
     * Create a new order ID.
     */
    public static function create(): self
    {
        $generator = app(SnowflakeGenerator::class);

        return new self($generator->generate());
    }

    /**
     * Create from an existing ID string.
     */
    public static function fromString(string $aggregateRootId): static
    {
        return new self($aggregateRootId);
    }

    /**
     * Convert to string.
     */
    public function toString(): string
    {
        return $this->id;
    }

    /**
     * Check equality with another ID.
     */
    public function equals(AggregateRootId $other): bool
    {
        return $this->toString() === $other->toString();
    }

    public function __toString(): string
    {
        return $this->id;
    }
}
