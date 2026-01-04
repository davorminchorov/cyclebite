<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerDietaryProfile;

use App\Contracts\QueryInterface;

/**
 * Query to get a customer's dietary profile.
 */
final readonly class GetCustomerDietaryProfileQuery implements QueryInterface
{
    public function __construct(
        public string $customerId,
        public string $tenantId,
    ) {}
}
