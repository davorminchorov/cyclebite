<?php

declare(strict_types=1);

namespace CycleBite\Identity\GetCurrentUser;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Controller for getting the current authenticated user.
 */
class GetCurrentUserController extends Controller
{
    public function __construct(
        private readonly QueryBus $queryBus,
    ) {
    }

    /**
     * Handle the get current user request.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user === null) {
            return JsonApiError::unauthorized('Authentication required.');
        }

        $query = new GetCurrentUserQuery(userId: $user->id);
        $result = $this->queryBus->dispatch($query);

        if ($result === null) {
            return JsonApiError::notFound('User not found.');
        }

        return new JsonResponse([
            'data' => [
                'type' => 'users',
                'id' => $result['id'],
                'attributes' => [
                    'name' => $result['name'],
                    'email' => $result['email'],
                    'role' => $result['role'],
                    'tenant_id' => $result['tenant_id'],
                ],
            ],
        ]);
    }
}
