<?php

declare(strict_types=1);

namespace CycleBite\Catalog\DeleteCategory;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for category deletion.
 */
final readonly class DeleteCategoryController
{
    public function __construct(
        private CommandBus $commandBus,
    ) {}

    public function __invoke(string $categoryId): JsonResponse
    {
        $command = new DeleteCategoryCommand(
            categoryId: $categoryId,
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to delete category')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json(null, Response::HTTP_NO_CONTENT);
    }
}
