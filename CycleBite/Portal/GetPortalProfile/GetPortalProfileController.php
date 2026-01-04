<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalProfile;

use App\Http\Controllers\Controller;
use App\Support\Bus\QueryBus;
use CycleBite\CustomerManagement\Customer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Controller for getting customer portal profile.
 */
class GetPortalProfileController extends Controller
{
    public function __construct(
        private readonly QueryBus $queryBus,
    ) {}

    public function __invoke(Request $request): JsonResponse|PortalProfileResource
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

        $query = new GetPortalProfileQuery(
            customerId: $customer->id,
            tenantId: $customer->tenant_id,
        );

        $result = $this->queryBus->dispatch($query);

        if ($result === null) {
            return response()->json([
                'errors' => [
                    [
                        'status' => '404',
                        'title' => 'Not Found',
                        'detail' => 'Profile not found.',
                    ],
                ],
            ], 404);
        }

        return new PortalProfileResource($result);
    }
}
