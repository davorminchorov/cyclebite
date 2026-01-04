<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetInvoiceDetail;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Billing\Invoice;

/**
 * Handler for GetInvoiceDetailQuery.
 */
final readonly class GetInvoiceDetailHandler implements QueryHandlerInterface
{
    /**
     * @param  GetInvoiceDetailQuery  $query
     */
    public function handle(QueryInterface $query): ?Invoice
    {
        return Invoice::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->with(['customer', 'order', 'payments'])
            ->find($query->invoiceId);
    }
}
