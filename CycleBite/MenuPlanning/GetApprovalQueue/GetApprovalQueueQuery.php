<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetApprovalQueue;

use App\Contracts\QueryInterface;

/**
 * Query to get menus pending approval.
 */
final readonly class GetApprovalQueueQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public int $page = 1,
        public int $perPage = 20,
    ) {}
}
