<?php

declare(strict_types=1);

namespace CycleBite\Catalog\DeleteRecipe;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for recipe deletion.
 */
final readonly class DeleteRecipeController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(string $recipeId): JsonResponse
    {
        $command = new DeleteRecipeCommand(
            recipeId: $recipeId,
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to delete recipe')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
