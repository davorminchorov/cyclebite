<?php

declare(strict_types=1);

namespace CycleBite\Catalog\TagAllergens;

use App\Contracts\CommandInterface;

/**
 * Command to tag allergens on a recipe.
 */
final readonly class TagAllergensCommand implements CommandInterface
{
    /**
     * @param array<string> $allergens
     */
    public function __construct(
        public string $recipeId,
        public array $allergens,
    ) {}
}
