<?php

declare(strict_types=1);

namespace App\Support\EventSourcing;

use App\Support\Identity\SnowflakeGenerator;
use EventSauce\EventSourcing\AggregateRootId;

/**
 * Snowflake-based aggregate root ID.
 */
readonly class AggregateId implements AggregateRootId
{
    protected function __construct(
        private string $id,
    ) {
    }

    /**
     * Create a new aggregate ID.
     */
    public static function create(): static
    {
        $generator = app(SnowflakeGenerator::class);

        return new static($generator->generate());
    }

    /**
     * Create from an existing ID string.
     */
    public static function fromString(string $aggregateRootId): static
    {
        return new static($aggregateRootId);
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
