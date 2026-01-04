<?php

declare(strict_types=1);

namespace CycleBite\Catalog\ReorderCategories;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for category reordering.
 */
final readonly class ReorderCategoriesController
{
    public function __construct(
        private CommandBus $commandBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(ReorderCategoriesRequest $request): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $command = new ReorderCategoriesCommand(
            tenantId: $tenantId,
            categoryOrder: $request->toCategoryOrder(),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to reorder categories')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'categories',
                'reordered' => $result->getValue(),
            ],
        ], Response::HTTP_OK);
    }
}
