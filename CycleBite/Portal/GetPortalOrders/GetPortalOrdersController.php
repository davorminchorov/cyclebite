<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalOrders;

use App\Http\Controllers\Controller;
use App\Support\Bus\QueryBus;
use CycleBite\CustomerManagement\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for getting customer's order history in the portal.
 */
class GetPortalOrdersController extends Controller
{
    public function __construct(
        private readonly QueryBus $queryBus,
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        /** @var Customer $customer */
        $customer = $request->user('sanctum');

        if ($customer === null) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '401',
                        'title' => 'Unauthorized',
                        'detail' => 'Not authenticated.',
                    ],
                ],
            ], 401);
        }

        $query = new GetPortalOrdersQuery(
            customerId: $customer->id,
            tenantId: $customer->tenant_id,
            page: (int) $request->query('page', 1),
            perPage: (int) $request->query('per_page', 15),
        );

        $result = $this->queryBus->dispatch($query);

        return response()->json([
            'data' => PortalOrderResource::collection($result)->resolve($request),
            'meta' => [
                'current_page' => $result->currentPage(),
                'last_page' => $result->lastPage(),
                'per_page' => $result->perPage(),
                'total' => $result->total(),
            ],
            'links' => [
                'first' => $result->url(1),
                'last' => $result->url($result->lastPage()),
                'prev' => $result->previousPageUrl(),
                'next' => $result->nextPageUrl(),
            ],
        ]);
    }
}
