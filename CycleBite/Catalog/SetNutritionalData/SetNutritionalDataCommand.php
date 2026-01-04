<?php

declare(strict_types=1);

namespace CycleBite\Catalog\SetNutritionalData;

use App\Contracts\CommandInterface;

/**
 * Command to set nutritional data for a recipe.
 */
final readonly class SetNutritionalDataCommand implements CommandInterface
{
    public function __construct(
        public string $recipeId,
        public ?int $calories = null,
        public ?float $proteinGrams = null,
        public ?float $carbsGrams = null,
        public ?float $fatGrams = null,
        public ?float $fiberGrams = null,
        public ?int $sodiumMg = null,
    ) {}
}
