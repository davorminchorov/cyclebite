<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetApprovalQueue;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\MenuPlanning\CycleMenu;
use CycleBite\MenuPlanning\MenuStatus;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handler for GetApprovalQueueQuery.
 */
final readonly class GetApprovalQueueHandler implements QueryHandlerInterface
{
    /**
     * @param GetApprovalQueueQuery $query
     */
    public function handle(QueryInterface $query): LengthAwarePaginator
    {
        return CycleMenu::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->where('status', MenuStatus::PendingReview)
            ->orderBy('updated_at', 'asc')
            ->paginate($query->perPage, ['*'], 'page', $query->page);
    }
}
