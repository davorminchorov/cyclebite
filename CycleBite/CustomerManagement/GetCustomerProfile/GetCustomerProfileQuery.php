<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\GetCustomerProfile;

use App\Contracts\QueryInterface;

/**
 * Query to get full customer profile details.
 */
final readonly class GetCustomerProfileQuery implements QueryInterface
{
    public function __construct(
        public string $customerId,
        public string $tenantId,
    ) {}
}
