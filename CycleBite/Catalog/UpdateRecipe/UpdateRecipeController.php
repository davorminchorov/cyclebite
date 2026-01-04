<?php

declare(strict_types=1);

namespace CycleBite\Catalog\UpdateRecipe;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for recipe updates.
 */
final readonly class UpdateRecipeController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(UpdateRecipeRequest $request, string $recipeId): JsonResponse
    {
        $command = new UpdateRecipeCommand(
            recipeId: $recipeId,
            categoryId: $request->validated('category_id'),
            name: $request->validated('name'),
            description: $request->validated('description'),
            basePriceCents: $request->has('base_price_cents')
                ? (int) $request->validated('base_price_cents')
                : null,
            currency: $request->validated('currency'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to update recipe')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'recipes',
                'id' => $result->getValue(),
            ],
        ], Response::HTTP_OK);
    }
}
