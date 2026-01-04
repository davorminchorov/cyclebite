<?php

declare(strict_types=1);

namespace CycleBite\Catalog\TagDietaryPatterns;

use App\Contracts\CommandInterface;

/**
 * Command to tag dietary patterns on a recipe.
 */
final readonly class TagDietaryPatternsCommand implements CommandInterface
{
    /**
     * @param array<string> $dietaryPatterns
     */
    public function __construct(
        public string $recipeId,
        public array $dietaryPatterns,
    ) {}
}
