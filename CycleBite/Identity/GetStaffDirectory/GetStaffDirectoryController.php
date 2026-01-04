<?php

declare(strict_types=1);

namespace CycleBite\Identity\GetStaffDirectory;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Controller for getting the staff directory.
 */
class GetStaffDirectoryController extends Controller
{
    public function __construct(
        private readonly QueryBus $queryBus,
    ) {
    }

    /**
     * Handle the staff directory request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user === null || $user->tenant_id === null) {
            return JsonApiError::unauthorized('Authentication required.');
        }

        $query = new GetStaffDirectoryQuery(
            tenantId: $user->tenant_id,
            roleFilter: $request->query('filter.role'),
            search: $request->query('filter.search'),
            page: (int) $request->query('page.number', 1),
            perPage: (int) $request->query('page.size', 20),
        );

        $result = $this->queryBus->dispatch($query);

        return new JsonResponse([
            'data' => $result->map(fn ($user) => [
                'type' => 'users',
                'id' => $user->id,
                'attributes' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role->value,
                    'role_label' => $user->role->label(),
                    'status' => $user->status->value,
                    'created_at' => $user->created_at->toIso8601String(),
                ],
            ])->toArray(),
            'meta' => [
                'current_page' => $result->currentPage(),
                'last_page' => $result->lastPage(),
                'per_page' => $result->perPage(),
                'total' => $result->total(),
            ],
        ]);
    }
}
