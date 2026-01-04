<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetOutstandingInvoices;

use App\Contracts\QueryInterface;

/**
 * Query to get outstanding (unpaid) invoices.
 */
final readonly class GetOutstandingInvoicesQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public ?string $customerId = null,
        public int $page = 1,
        public int $perPage = 15,
    ) {}
}
