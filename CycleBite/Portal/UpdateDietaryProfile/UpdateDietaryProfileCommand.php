<?php

declare(strict_types=1);

namespace CycleBite\Portal\UpdateDietaryProfile;

use App\Contracts\CommandInterface;

/**
 * Command for updating customer dietary profile through the portal.
 */
final readonly class UpdateDietaryProfileCommand implements CommandInterface
{
    /**
     * @param array<string>|null $allergens
     * @param array<string>|null $dietaryPatterns
     */
    public function __construct(
        public string $customerId,
        public string $tenantId,
        public ?array $allergens = null,
        public ?array $dietaryPatterns = null,
        public ?string $specialInstructions = null,
    ) {}
}
