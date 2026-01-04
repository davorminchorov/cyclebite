<?php

declare(strict_types=1);

namespace CycleBite\Catalog\TagAllergens;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for tagging allergens.
 */
final readonly class TagAllergensController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(TagAllergensRequest $request, string $recipeId): JsonResponse
    {
        $command = new TagAllergensCommand(
            recipeId: $recipeId,
            allergens: $request->validated('allergens'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to tag allergens')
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
