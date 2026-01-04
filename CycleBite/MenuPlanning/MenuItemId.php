<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\Identity\SnowflakeGenerator;

/**
 * Menu item ID.
 */
readonly class MenuItemId
{
    private function __construct(
        private string $id,
    ) {}

    /**
     * Create a new menu item ID.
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
