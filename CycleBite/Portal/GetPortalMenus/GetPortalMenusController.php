<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalMenus;

use App\Http\Controllers\Controller;
use App\Support\Bus\QueryBus;
use CycleBite\CustomerManagement\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for getting available menus in the customer portal.
 */
class GetPortalMenusController extends Controller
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

        $query = new GetPortalMenusQuery(
            customerId: $customer->id,
            tenantId: $customer->tenant_id,
        );

        $result = $this->queryBus->dispatch($query);

        return response()->json([
            'data' => [
                'subscribed_menu' => $result['subscribed_menu'] !== null
                    ? (new PortalMenuResource($result['subscribed_menu']))->resolve($request)
                    : null,
                'available_menus' => PortalMenuResource::collection($result['available_menus'])->resolve($request),
            ],
        ]);
    }
}
