<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerProfile;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\CustomerManagement\Customer;

/**
 * Handler for GetCustomerProfileQuery.
 */
final readonly class GetCustomerProfileHandler implements QueryHandlerInterface
{
    /**
     * @param  GetCustomerProfileQuery  $query
     */
    public function handle(QueryInterface $query): ?Customer
    {
        return Customer::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->where('id', $query->customerId)
            ->first();
    }
}
