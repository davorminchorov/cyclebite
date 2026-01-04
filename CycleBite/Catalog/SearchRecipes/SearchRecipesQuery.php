<?php

declare(strict_types=1);

namespace CycleBite\Catalog\SearchRecipes;

use App\Contracts\QueryInterface;

/**
 * Query to search recipes.
 */
final readonly class SearchRecipesQuery implements QueryInterface
{
    /**
     * @param array<string>|null $allergenExclusions
     * @param array<string>|null $dietaryPatterns
     */
    public function __construct(
        public string $tenantId,
        public ?string $search = null,
        public ?string $categoryId = null,
        public ?array $allergenExclusions = null,
        public ?array $dietaryPatterns = null,
        public ?int $minPriceCents = null,
        public ?int $maxPriceCents = null,
        public int $page = 1,
        public int $perPage = 20,
    ) {}
}
