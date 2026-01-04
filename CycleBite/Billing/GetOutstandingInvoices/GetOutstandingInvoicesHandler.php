<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetOutstandingInvoices;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Billing\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handler for GetOutstandingInvoicesQuery.
 */
final readonly class GetOutstandingInvoicesHandler implements QueryHandlerInterface
{
    /**
     * @param  GetOutstandingInvoicesQuery  $query
     * @return LengthAwarePaginator<Invoice>
     */
    public function handle(QueryInterface $query): LengthAwarePaginator
    {
        $builder = Invoice::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->outstanding()
            ->with(['customer']);

        if ($query->customerId !== null) {
            $builder->where('customer_id', $query->customerId);
        }

        return $builder
            ->orderBy('due_date')
            ->paginate($query->perPage, ['*'], 'page', $query->page);
    }
}
