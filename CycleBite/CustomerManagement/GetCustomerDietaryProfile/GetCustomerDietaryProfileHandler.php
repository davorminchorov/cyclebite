<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerDietaryProfile;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\CustomerManagement\Customer;

/**
 * Handler for GetCustomerDietaryProfileQuery.
 */
final readonly class GetCustomerDietaryProfileHandler implements QueryHandlerInterface
{
    /**
     * @param  GetCustomerDietaryProfileQuery  $query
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
