<?php

declare(strict_types=1);

namespace CycleBite\Identity\GetUserPermissions;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use App\Models\User;

/**
 * Handler for getting user permissions.
 */
final class GetUserPermissionsHandler implements QueryHandlerInterface
{
    /**
     * Handle the get user permissions query.
     *
     * @param GetUserPermissionsQuery $query
     * @return array{user_id: string, role: string, permissions: array<string>}|null
     */
    public function handle(QueryInterface $query): mixed
    {
        assert($query instanceof GetUserPermissionsQuery);
        $user = User::query()
            ->withoutTenant()
            ->find($query->userId);

        if ($user === null) {
            return null;
        }

        return [
            'user_id' => $user->id,
            'role' => $user->role->value,
            'role_label' => $user->role->label(),
            'permissions' => $user->getPermissions(),
        ];
    }
}
