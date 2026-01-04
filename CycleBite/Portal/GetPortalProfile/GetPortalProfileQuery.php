<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalProfile;

use App\Contracts\QueryInterface;

/**
 * Query to get the authenticated customer's profile.
 */
final readonly class GetPortalProfileQuery implements QueryInterface
{
    public function __construct(
        public string $customerId,
        public string $tenantId,
    ) {}
}
