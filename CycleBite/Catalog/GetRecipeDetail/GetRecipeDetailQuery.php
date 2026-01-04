<?php

declare(strict_types=1);

namespace CycleBite\Catalog\GetRecipeDetail;

use App\Contracts\QueryInterface;

/**
 * Query to get recipe details.
 */
final readonly class GetRecipeDetailQuery implements QueryInterface
{
    public function __construct(
        public string $recipeId,
        public string $tenantId,
    ) {}
}
