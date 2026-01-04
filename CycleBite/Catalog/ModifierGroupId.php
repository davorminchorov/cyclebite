<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\Identity\SnowflakeGenerator;

/**
 * Modifier Group identifier.
 *
 * Not an aggregate root ID - modifier groups belong to recipes.
 */
readonly class ModifierGroupId
{
    private function __construct(
        private string $id,
    ) {}

    /**
     * Create a new modifier group ID.
     */
    public static function create(): self
    {
        $generator = app(SnowflakeGenerator::class);

        return new self($generator->generate());
    }

    /**
     * Create from an existing ID string.
     */
    public static function fromString(string $id): self
    {
        return new self($id);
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
    public function equals(self $other): bool
    {
        return $this->id === $other->id;
    }

    public function __toString(): string
    {
        return $this->id;
    }
}
