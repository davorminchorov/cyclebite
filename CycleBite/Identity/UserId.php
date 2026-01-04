<?php

declare(strict_types=1);

namespace CycleBite\Identity;

use App\Support\Identity\SnowflakeGenerator;
use EventSauce\EventSourcing\AggregateRootId;

/**
 * User aggregate root ID.
 *
 * Uses Snowflake IDs for globally unique, sortable identifiers.
 */
final readonly class UserId implements AggregateRootId
{
    private function __construct(
        private string $id,
    ) {
    }

    /**
     * Generate a new UserId.
     */
    public static function generate(): self
    {
        $generator = app(SnowflakeGenerator::class);

        return new self($generator->generate());
    }

    /**
     * Create a UserId from an existing string.
     */
    public static function fromString(string $id): static
    {
        return new self($id);
    }

    /**
     * Get the ID as a string.
     */
    public function toString(): string
    {
        return $this->id;
    }

    /**
     * String representation.
     */
    public function __toString(): string
    {
        return $this->id;
    }
}
