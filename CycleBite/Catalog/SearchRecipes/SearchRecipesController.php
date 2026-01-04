<?php

declare(strict_types=1);

namespace CycleBite\Catalog\SearchRecipes;

use App\Http\Resources\JsonApiCollection;
use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use CycleBite\Catalog\GetRecipeDetail\RecipeResource;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for searching recipes.
 */
final readonly class SearchRecipesController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(SearchRecipesRequest $request): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $query = new SearchRecipesQuery(
            tenantId: $tenantId,
            search: $request->validated('search'),
            categoryId: $request->validated('category_id'),
            allergenExclusions: $request->validated('exclude_allergens'),
            dietaryPatterns: $request->validated('dietary_patterns'),
            minPriceCents: $request->validated('min_price_cents'),
            maxPriceCents: $request->validated('max_price_cents'),
            page: (int) $request->validated('page', 1),
            perPage: (int) $request->validated('per_page', 20),
        );

        $recipes = $this->queryBus->dispatch($query);

        return JsonApiCollection::make($recipes, RecipeResource::class)
            ->toResponse();
    }
}
