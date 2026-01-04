<?php

declare(strict_types=1);

namespace CycleBite\Ordering\GetKitchenDisplay;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Controller for getting kitchen display orders.
 */
final readonly class GetKitchenDisplayController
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

        $query = new GetKitchenDisplayQuery(
            tenantId: $tenantId,
            date: $request->query('date'),
        );

        $ordersByStatus = $this->queryBus->dispatch($query);

        // Transform each status group
        $response = [];
        foreach ($ordersByStatus as $status => $orders) {
            $response[$status] = $orders->map(fn ($order) => (new KitchenDisplayResource($order))->toArray($request))->values()->toArray();
        }

        return response()->json([
            'data' => $response,
            'meta' => [
                'date' => $query->date ?? now()->format('Y-m-d'),
                'total_orders' => collect($ordersByStatus)->flatten()->count(),
            ],
        ]);
    }
}
