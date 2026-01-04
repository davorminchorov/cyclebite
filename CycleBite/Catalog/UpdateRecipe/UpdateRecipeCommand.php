<?php

declare(strict_types=1);

namespace CycleBite\Catalog\UpdateRecipe;

use App\Contracts\CommandInterface;

/**
 * Command to update an existing recipe.
 */
final readonly class UpdateRecipeCommand implements CommandInterface
{
    public function __construct(
        public string $recipeId,
        public ?string $categoryId = null,
        public ?string $name = null,
        public ?string $description = null,
        public ?int $basePriceCents = null,
        public ?string $currency = null,
    ) {}
}
