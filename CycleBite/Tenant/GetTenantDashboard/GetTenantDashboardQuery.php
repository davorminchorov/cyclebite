<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetTenantDashboard;

use App\Contracts\QueryInterface;

/**
 * Query to get tenant dashboard data.
 */
final readonly class GetTenantDashboardQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
    ) {}
}
