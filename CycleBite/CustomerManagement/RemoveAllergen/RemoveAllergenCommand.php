<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\RemoveAllergen;

use App\Contracts\CommandInterface;

/**
 * Command to remove an allergen from a customer's dietary profile.
 */
final readonly class RemoveAllergenCommand implements CommandInterface
{
    public function __construct(
        public string $customerId,
        public string $allergen,
    ) {}
}
