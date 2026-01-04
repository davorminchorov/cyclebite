<?php

declare(strict_types=1);

namespace CycleBite\Identity\GetStaffDirectory;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use App\Models\User;
use CycleBite\Identity\UserRole;
use CycleBite\Identity\UserStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handler for getting the staff directory.
 */
final class GetStaffDirectoryHandler implements QueryHandlerInterface
{
    /**
     * Handle the get staff directory query.
     *
     * @param GetStaffDirectoryQuery $query
     * @return LengthAwarePaginator<User>
     */
    public function handle(QueryInterface $query): mixed
    {
        assert($query instanceof GetStaffDirectoryQuery);
        $builder = User::query()
            ->withoutTenant()
            ->where('tenant_id', $query->tenantId)
            ->where('status', '!=', UserStatus::Deactivated)
            ->whereNull('deleted_at');

        if ($query->roleFilter !== null) {
            $role = UserRole::tryFrom($query->roleFilter);
            if ($role !== null) {
                $builder->where('role', $role);
            }
        }

        if ($query->search !== null && $query->search !== '') {
            $builder->where(function ($q) use ($query) {
                $q->where('name', 'like', "%{$query->search}%")
                    ->orWhere('email', 'like', "%{$query->search}%");
            });
        }

        return $builder
            ->orderBy('name')
            ->paginate($query->perPage, ['*'], 'page', $query->page);
    }
}
