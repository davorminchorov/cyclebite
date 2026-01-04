<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetInvoiceDetail;

use App\Contracts\QueryInterface;

/**
 * Query to get invoice details.
 */
final readonly class GetInvoiceDetailQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public string $invoiceId,
    ) {}
}
