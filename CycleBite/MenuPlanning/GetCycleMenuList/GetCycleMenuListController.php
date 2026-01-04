<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetCycleMenuList;

use App\Http\Resources\JsonApiCollection;
use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for listing cycle menus.
 */
final readonly class GetCycleMenuListController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $query = new GetCycleMenuListQuery(
            tenantId: $tenantId,
            status: $request->query('filter.status'),
            page: (int) $request->query('page.number', 1),
            perPage: (int) $request->query('page.size', 20),
        );

        $menus = $this->queryBus->dispatch($query);

        return (new JsonApiCollection($menus, CycleMenuListResource::class))->toResponse();
    }
}
