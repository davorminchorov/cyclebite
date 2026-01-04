<?php

declare(strict_types=1);

namespace CycleBite\Catalog\GetCategoryList;

use App\Http\Resources\JsonApiCollection;
use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting the category list.
 */
final readonly class GetCategoryListController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $query = new GetCategoryListQuery(tenantId: $tenantId);

        $categories = $this->queryBus->dispatch($query);

        return JsonApiCollection::make($categories, CategoryResource::class)
            ->toResponse();
    }
}
