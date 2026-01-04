<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\SetDietaryProfile;

use App\Contracts\CommandInterface;

/**
 * Command to set a customer's complete dietary profile.
 */
final readonly class SetDietaryProfileCommand implements CommandInterface
{
    /**
     * @param  array<string>  $allergens
     * @param  array<string>  $dietaryPatterns
     */
    public function __construct(
        public string $customerId,
        public array $allergens = [],
        public array $dietaryPatterns = [],
        public ?string $specialInstructions = null,
    ) {}
}
