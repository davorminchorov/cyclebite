<?php

declare(strict_types=1);

namespace CycleBite\Catalog\GetRecipeDetail;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Catalog\Recipe;

/**
 * Handler for GetRecipeDetailQuery.
 */
final readonly class GetRecipeDetailHandler implements QueryHandlerInterface
{
    /**
     * @param GetRecipeDetailQuery $query
     */
    public function handle(QueryInterface $query): ?Recipe
    {
        return Recipe::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->where('id', $query->recipeId)
            ->with(['category', 'modifierGroups.modifiers'])
            ->first();
    }
}
