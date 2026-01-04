<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\AddAllergen;

use App\Contracts\CommandInterface;

/**
 * Command to add an allergen to a customer's dietary profile.
 */
final readonly class AddAllergenCommand implements CommandInterface
{
    public function __construct(
        public string $customerId,
        public string $allergen,
    ) {}
}
