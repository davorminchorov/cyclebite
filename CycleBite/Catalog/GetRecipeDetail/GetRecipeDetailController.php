<?php

declare(strict_types=1);

namespace CycleBite\Catalog\GetRecipeDetail;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting recipe details.
 */
final readonly class GetRecipeDetailController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(string $recipeId): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $query = new GetRecipeDetailQuery(
            recipeId: $recipeId,
            tenantId: $tenantId,
        );

        $recipe = $this->queryBus->dispatch($query);

        if ($recipe === null) {
            return JsonApiError::fromMessage('Recipe not found')
                ->toResponse()
                ->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        return (new RecipeResource($recipe))->toResponse();
    }
}
