<?php

declare(strict_types=1);

namespace CycleBite\Tenant\GetBillingOverview;

use App\Contracts\QueryInterface;

/**
 * Query to get tenant billing overview.
 */
final readonly class GetBillingOverviewQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
    ) {}
}
