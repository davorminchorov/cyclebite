<?php

declare(strict_types=1);

namespace CycleBite\Catalog\TagDietaryPatterns;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for tagging dietary patterns.
 */
final readonly class TagDietaryPatternsController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(TagDietaryPatternsRequest $request, string $recipeId): JsonResponse
    {
        $command = new TagDietaryPatternsCommand(
            recipeId: $recipeId,
            dietaryPatterns: $request->validated('dietary_patterns'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to tag dietary patterns')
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
