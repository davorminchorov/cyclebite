<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\RemoveDietaryPattern;

use App\Contracts\CommandInterface;

/**
 * Command to remove a dietary pattern from a customer's profile.
 */
final readonly class RemoveDietaryPatternCommand implements CommandInterface
{
    public function __construct(
        public string $customerId,
        public string $dietaryPattern,
    ) {}
}
