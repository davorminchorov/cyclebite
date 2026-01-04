<?php

declare(strict_types=1);

namespace CycleBite\Catalog\CreateCategory;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\CommandBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for category creation.
 */
final readonly class CreateCategoryController
{
    public function __construct(
        private CommandBus $commandBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(CreateCategoryRequest $request): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $command = new CreateCategoryCommand(
            tenantId: $tenantId,
            name: $request->validated('name'),
            description: $request->validated('description'),
            sortOrder: (int) $request->validated('sort_order', 0),
        );

        $result = $this->commandBus->dispatch($command);

        if ($result->isFailure()) {
            return JsonApiError::fromMessage($result->getError() ?? 'Failed to create category')
                ->toResponse()
                ->setStatusCode(Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json([
            'data' => [
                'type' => 'categories',
                'id' => $result->getValue(),
            ],
        ], Response::HTTP_CREATED);
    }
}
