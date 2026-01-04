<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetPaymentHistory;

use App\Contracts\QueryInterface;

/**
 * Query to get payment history.
 */
final readonly class GetPaymentHistoryQuery implements QueryInterface
{
    public function __construct(
        public string $tenantId,
        public ?string $invoiceId = null,
        public ?string $customerId = null,
        public int $page = 1,
        public int $perPage = 15,
    ) {}
}
