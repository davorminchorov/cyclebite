<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetPaymentHistory;

use App\Http\Resources\JsonApiCollection;
use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Controller for listing payment history.
 */
class GetPaymentHistoryController extends Controller
{
    public function __construct(
        private readonly QueryBus $queryBus,
        private readonly TenantContext $tenantContext,
    ) {}

    /**
     * Get a paginated list of payments.
     */
    public function __invoke(Request $request): JsonResponse
    {
        $tenantId = $this->tenantContext->tenantId();

        if ($tenantId === null) {
            return JsonApiError::unauthorized('No tenant context.');
        }

        $query = new GetPaymentHistoryQuery(
            tenantId: $tenantId,
            invoiceId: $request->get('invoice_id'),
            customerId: $request->get('customer_id'),
            page: (int) $request->get('page', 1),
            perPage: (int) $request->get('per_page', 15),
        );

        $payments = $this->queryBus->dispatch($query);

        return (new JsonApiCollection($payments, PaymentHistoryResource::class))
            ->response()
            ->setStatusCode(200);
    }
}
