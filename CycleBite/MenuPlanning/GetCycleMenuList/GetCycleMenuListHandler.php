<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetCycleMenuList;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\MenuPlanning\CycleMenu;
use CycleBite\MenuPlanning\MenuStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handler for GetCycleMenuListQuery.
 */
final readonly class GetCycleMenuListHandler implements QueryHandlerInterface
{
    /**
     * @param GetCycleMenuListQuery $query
     */
    public function handle(QueryInterface $query): LengthAwarePaginator
    {
        $builder = CycleMenu::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->orderBy('created_at', 'desc');

        if ($query->status !== null) {
            $status = MenuStatus::tryFrom($query->status);
            if ($status !== null) {
                $builder->where('status', $status);
            }
        }

        return $builder->paginate($query->perPage, ['*'], 'page', $query->page);
    }
}
