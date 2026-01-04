<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetCycleMenuDetail;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting cycle menu details.
 */
final readonly class GetCycleMenuDetailController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(string $cycleMenu): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $query = new GetCycleMenuDetailQuery(
            cycleMenuId: $cycleMenu,
            tenantId: $tenantId,
        );

        $menu = $this->queryBus->dispatch($query);

        if ($menu === null) {
            return JsonApiError::fromMessage('Cycle menu not found')
                ->toResponse()
                ->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        return (new CycleMenuResource($menu))->toResponse();
    }
}
