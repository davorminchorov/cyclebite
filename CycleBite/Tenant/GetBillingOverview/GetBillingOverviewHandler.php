<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetBillingOverview;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Tenant\BillingStatus;
use CycleBite\Tenant\Tenant;

/**
 * Handler for GetBillingOverviewQuery.
 *
 * Returns billing overview data for the tenant.
 * In future phases, this will include data from Billing slice.
 */
final readonly class GetBillingOverviewHandler implements QueryHandlerInterface
{
    /**
     * @param GetBillingOverviewQuery $query
     *
     * @return array<string, mixed>|null
     */
    public function handle(QueryInterface $query): ?array
    {
        $tenant = Tenant::find($query->tenantId);

        if ($tenant === null) {
            return null;
        }

        $billingStatus = BillingStatus::tryFrom($tenant->billing_status) ?? BillingStatus::Active;

        // Basic billing data - will be expanded as Billing slice is implemented
        return [
            'tenant_id' => $tenant->id,
            'billing_status' => $tenant->billing_status,
            'can_operate' => $billingStatus->canOperate(),
            'needs_attention' => $billingStatus->needsAttention(),
            'usage' => [
                'staff_members' => 0,    // Will be populated by Identity slice
                'recipes' => 0,          // Will be populated by Catalog slice
                'active_menus' => 0,     // Will be populated by MenuPlanning slice
                'orders_this_month' => 0, // Will be populated by Ordering slice
            ],
            'invoices' => [
                'total_outstanding' => 0, // Will be populated by Billing slice
                'overdue_count' => 0,     // Will be populated by Billing slice
            ],
        ];
    }
}
