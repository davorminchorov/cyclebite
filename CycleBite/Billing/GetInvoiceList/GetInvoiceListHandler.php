<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetInvoiceList;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Billing\Invoice;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handler for GetInvoiceListQuery.
 */
final readonly class GetInvoiceListHandler implements QueryHandlerInterface
{
    /**
     * @param  GetInvoiceListQuery  $query
     * @return LengthAwarePaginator<Invoice>
     */
    public function handle(QueryInterface $query): LengthAwarePaginator
    {
        $builder = Invoice::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->with(['customer']);

        if ($query->status !== null) {
            $builder->where('status', $query->status->value);
        }

        if ($query->customerId !== null) {
            $builder->where('customer_id', $query->customerId);
        }

        if ($query->search !== null) {
            $builder->where(function ($q) use ($query) {
                $q->where('invoice_number', 'like', "%{$query->search}%")
                    ->orWhereHas('customer', function ($customerQuery) use ($query) {
                        $customerQuery->where('name', 'like', "%{$query->search}%");
                    });
            });
        }

        return $builder
            ->orderByDesc('created_at')
            ->paginate($query->perPage, ['*'], 'page', $query->page);
    }
}
