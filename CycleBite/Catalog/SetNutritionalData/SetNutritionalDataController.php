<?php

declare(strict_types=1);

namespace CycleBite\Catalog\SetNutritionalData;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for setting nutritional data.
 */
final readonly class SetNutritionalDataController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(SetNutritionalDataRequest $request, string $recipeId): JsonResponse
    {
        $command = new SetNutritionalDataCommand(
            recipeId: $recipeId,
            calories: $request->validated('calories'),
            proteinGrams: $request->validated('protein_grams') !== null
                ? (float) $request->validated('protein_grams')
                : null,
            carbsGrams: $request->validated('carbs_grams') !== null
                ? (float) $request->validated('carbs_grams')
                : null,
            fatGrams: $request->validated('fat_grams') !== null
                ? (float) $request->validated('fat_grams')
                : null,
            fiberGrams: $request->validated('fiber_grams') !== null
                ? (float) $request->validated('fiber_grams')
                : null,
            sodiumMg: $request->validated('sodium_mg'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to set nutritional data')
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
