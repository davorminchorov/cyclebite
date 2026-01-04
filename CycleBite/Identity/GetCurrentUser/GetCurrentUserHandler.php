<?php

declare(strict_types=1);

namespace CycleBite\Identity\GetCurrentUser;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use App\Models\User;

/**
 * Handler for getting the current authenticated user.
 */
final class GetCurrentUserHandler implements QueryHandlerInterface
{
    /**
     * Handle the get current user query.
     *
     * @param  GetCurrentUserQuery  $query
     * @return array{id: string, name: string, email: string, role: string, tenant_id: string|null}|null
     */
    public function handle(QueryInterface $query): mixed
    {
        assert($query instanceof GetCurrentUserQuery);

        $user = User::query()
            ->withoutTenant()
            ->find($query->userId);

        if ($user === null) {
            return null;
        }

        return [
            'id' => $user->id,
            'name' => $user->name,
            'email' => $user->email,
            'role' => $user->role->value,
            'tenant_id' => $user->tenant_id,
        ];
    }
}
