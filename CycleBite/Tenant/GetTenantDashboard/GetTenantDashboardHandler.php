<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetTenantDashboard;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Tenant\Tenant;

/**
 * Handler for GetTenantDashboardQuery.
 *
 * Returns aggregated dashboard data for the tenant.
 * In future phases, this will include metrics from other slices.
 */
final readonly class GetTenantDashboardHandler implements QueryHandlerInterface
{
    /**
     * @param GetTenantDashboardQuery $query
     *
     * @return array<string, mixed>|null
     */
    public function handle(QueryInterface $query): ?array
    {
        $tenant = Tenant::find($query->tenantId);

        if ($tenant === null) {
            return null;
        }

        // Basic dashboard data - will be expanded as other slices are implemented
        return [
            'tenant' => $tenant,
            'stats' => [
                'total_recipes' => 0, // Will be populated by Catalog slice
                'total_menus' => 0,   // Will be populated by MenuPlanning slice
                'total_customers' => 0, // Will be populated by CustomerManagement slice
                'active_orders' => 0,   // Will be populated by Ordering slice
            ],
            'recent_activity' => [],    // Will be populated by Auditing slice
        ];
    }
}
