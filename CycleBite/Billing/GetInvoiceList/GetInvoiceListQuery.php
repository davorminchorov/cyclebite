<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetInvoiceList;

use App\Contracts\QueryInterface;
use CycleBite\Billing\InvoiceStatus;

/**
 * Query to get a list of invoices.
 */
final readonly class GetInvoiceListQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public ?InvoiceStatus $status = null,
        public ?string $customerId = null,
        public ?string $search = null,
        public int $page = 1,
        public int $perPage = 15,
    ) {}
}
