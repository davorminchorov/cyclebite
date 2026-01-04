<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetPaymentHistory;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\Billing\Payment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

/**
 * Handler for GetPaymentHistoryQuery.
 */
final readonly class GetPaymentHistoryHandler implements QueryHandlerInterface
{
    /**
     * @param  GetPaymentHistoryQuery  $query
     * @return LengthAwarePaginator<Payment>
     */
    public function handle(QueryInterface $query): LengthAwarePaginator
    {
        $builder = Payment::query()
            ->with(['invoice', 'invoice.customer'])
            ->whereHas('invoice', function ($q) use ($query) {
                $q->where('tenant_id', $query->tenantId);
            });

        if ($query->invoiceId !== null) {
            $builder->where('invoice_id', $query->invoiceId);
        }

        if ($query->customerId !== null) {
            $builder->whereHas('invoice', function ($q) use ($query) {
                $q->where('customer_id', $query->customerId);
            });
        }

        return $builder
            ->orderByDesc('created_at')
            ->paginate($query->perPage, ['*'], 'page', $query->page);
    }
}
