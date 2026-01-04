<?php

declare(strict_types=1);

namespace CycleBite\Catalog\DeleteRecipe;

use App\Contracts\CommandInterface;

/**
 * Command to soft delete a recipe.
 */
final readonly class DeleteRecipeCommand implements CommandInterface
{
    public function __construct(
        public string $recipeId,
    ) {}
}
