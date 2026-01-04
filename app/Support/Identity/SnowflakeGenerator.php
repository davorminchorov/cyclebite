<?php

declare(strict_types=1);

namespace App\Support\Identity;

use Godruoyi\Snowflake\Snowflake;

/**
 * Twitter Snowflake ID generator.
 *
 * Generates distributed unique IDs that are:
 * - Time-ordered (sortable by creation time)
 * - Globally unique across all instances
 * - 64-bit integers stored as strings to avoid JS precision issues
 */
class SnowflakeGenerator
{
    private Snowflake $snowflake;

    public function __construct()
    {
        $this->snowflake = new Snowflake;
    }

    /**
     * Generate a new Snowflake ID.
     */
    public function generate(): string
    {
        return $this->snowflake->id();
    }

    /**
     * Generate a new Snowflake ID as an integer.
     */
    public function generateInt(): int
    {
        return (int) $this->snowflake->id();
    }
}
