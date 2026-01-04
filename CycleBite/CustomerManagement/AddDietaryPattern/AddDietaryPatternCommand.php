<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\AddDietaryPattern;

use App\Contracts\CommandInterface;

/**
 * Command to add a dietary pattern to a customer's profile.
 */
final readonly class AddDietaryPatternCommand implements CommandInterface
{
    public function __construct(
        public string $customerId,
        public string $dietaryPattern,
    ) {}
}
