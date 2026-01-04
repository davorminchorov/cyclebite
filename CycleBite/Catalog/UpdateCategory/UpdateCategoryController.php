<?php

declare(strict_types=1);

namespace CycleBite\Catalog\UpdateCategory;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for category updates.
 */
final readonly class UpdateCategoryController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(UpdateCategoryRequest $request, string $categoryId): JsonResponse
    {
        $command = new UpdateCategoryCommand(
            categoryId: $categoryId,
            name: $request->validated('name'),
            description: $request->validated('description'),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to update category')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'categories',
                'id' => $result->getValue(),
            ],
        ], Response::HTTP_OK);
    }
}
