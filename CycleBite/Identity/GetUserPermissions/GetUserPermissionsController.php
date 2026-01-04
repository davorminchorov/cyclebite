<?php

declare(strict_types=1);

namespace CycleBite\Identity\GetUserPermissions;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Controller for getting user permissions.
 */
class GetUserPermissionsController extends Controller
{
    public function __construct(
        private readonly QueryBus $queryBus,
    ) {
    }

    /**
     * Handle the user permissions request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user === null) {
            return JsonApiError::unauthorized('Authentication required.');
        }

        $query = new GetUserPermissionsQuery(userId: $user->id);
        $result = $this->queryBus->dispatch($query);

        if ($result === null) {
            return JsonApiError::notFound('User not found.');
        }

        return new JsonResponse([
            'data' => [
                'type' => 'permissions',
                'id' => $result['user_id'],
                'attributes' => [
                    'role' => $result['role'],
                    'role_label' => $result['role_label'],
                    'permissions' => $result['permissions'],
                ],
            ],
        ]);
    }
}
