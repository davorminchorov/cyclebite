<?php

declare(strict_types=1);

namespace CycleBite\Catalog\CreateRecipe;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for recipe creation.
 */
final readonly class CreateRecipeController
{
    public function __construct(
        private CommandBus $commandBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(CreateRecipeRequest $request): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $command = new CreateRecipeCommand(
            tenantId: $tenantId,
            categoryId: $request->validated('category_id'),
            name: $request->validated('name'),
            description: $request->validated('description'),
            basePriceCents: (int) $request->validated('base_price_cents', 0),
            currency: $request->validated('currency', 'USD'),
            allergens: $request->validated('allergens', []),
            dietaryPatterns: $request->validated('dietary_patterns', []),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to create recipe')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'recipes',
                'id' => $result->getValue(),
            ],
        ], Response::HTTP_CREATED);
    }
}
