<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetOrderDetail;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting order details.
 */
final readonly class GetOrderDetailController
{
    public function __construct(
        private QueryBus $queryBus,
        private TenantContext $tenantContext,
    ) {}

    public function __invoke(string $orderId): JsonResponse
    {
        $tenantId = $this->tenantContext->getTenantId();

        if ($tenantId === null) {
            return JsonApiError::fromMessage('Tenant context is required')
                ->toResponse()
                ->setStatusCode(Response::HTTP_FORBIDDEN);
        }

        $query = new GetOrderDetailQuery(
            tenantId: $tenantId,
            orderId: $orderId,
        );

        $order = $this->queryBus->dispatch($query);

        if ($order === null) {
            return JsonApiError::fromMessage('Order not found')
                ->toResponse()
                ->setStatusCode(Response::HTTP_NOT_FOUND);
        }

        return (new OrderDetailResource($order))->toResponse(request());
    }
}
