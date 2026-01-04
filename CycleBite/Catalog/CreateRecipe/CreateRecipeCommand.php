<?php

declare(strict_types=1);

namespace CycleBite\Catalog\CreateRecipe;

use App\Contracts\CommandInterface;

/**
 * Command to create a new recipe.
 */
final readonly class CreateRecipeCommand implements CommandInterface
{
    /**
     * @param array<string> $allergens
     * @param array<string> $dietaryPatterns
     */
    public function __construct(
        public string $tenantId,
        public string $categoryId,
        public string $name,
        public ?string $description = null,
        public int $basePriceCents = 0,
        public string $currency = 'USD',
        public array $allergens = [],
        public array $dietaryPatterns = [],
    ) {}
}
