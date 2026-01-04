<?php

declare(strict_types=1);

namespace CycleBite\Catalog\SearchRecipes;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Catalog\Recipe;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handler for SearchRecipesQuery.
 *
 * Uses Meilisearch when search term is provided, otherwise uses Eloquent.
 */
final readonly class SearchRecipesHandler implements QueryHandlerInterface
{
    /**
     * @param SearchRecipesQuery $query
     * @return LengthAwarePaginator<Recipe>
     */
    public function handle(QueryInterface $query): LengthAwarePaginator
    {
        // If search term is provided, use Scout/Meilisearch
        if ($query->search !== null && $query->search !== '') {
            return $this->searchWithMeilisearch($query);
        }

        // Otherwise, use Eloquent
        return $this->searchWithEloquent($query);
    }

    /**
     * @return LengthAwarePaginator<Recipe>
     */
    private function searchWithMeilisearch(SearchRecipesQuery $query): LengthAwarePaginator
    {
        $builder = Recipe::search($query->search);

        // Apply filters via Meilisearch
        $builder->where('tenant_id', $query->tenantId);

        if ($query->categoryId !== null) {
            $builder->where('category_id', $query->categoryId);
        }

        return $builder->paginate($query->perPage, 'page', $query->page);
    }

    /**
     * @return LengthAwarePaginator<Recipe>
     */
    private function searchWithEloquent(SearchRecipesQuery $query): LengthAwarePaginator
    {
        $builder = Recipe::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->with('category');

        if ($query->categoryId !== null) {
            $builder->inCategory($query->categoryId);
        }

        if ($query->allergenExclusions !== null) {
            foreach ($query->allergenExclusions as $allergen) {
                $builder->withoutAllergen($allergen);
            }
        }

        if ($query->dietaryPatterns !== null) {
            foreach ($query->dietaryPatterns as $pattern) {
                $builder->matchingDiet($pattern);
            }
        }

        if ($query->minPriceCents !== null && $query->maxPriceCents !== null) {
            $builder->priceRange($query->minPriceCents, $query->maxPriceCents);
        } elseif ($query->minPriceCents !== null) {
            $builder->where('base_price_cents', '>=', $query->minPriceCents);
        } elseif ($query->maxPriceCents !== null) {
            $builder->where('base_price_cents', '<=', $query->maxPriceCents);
        }

        return $builder->latest()->paginate($query->perPage, ['*'], 'page', $query->page);
    }
}
