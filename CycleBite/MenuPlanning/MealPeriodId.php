<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\Identity\SnowflakeGenerator;

/**
 * Meal period ID.
 */
readonly class MealPeriodId
{
    private function __construct(
        private string $id,
    ) {}

    /**
     * Create a new meal period ID.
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

    public function __toString(): string
    {
        return $this->id;
    }
}
