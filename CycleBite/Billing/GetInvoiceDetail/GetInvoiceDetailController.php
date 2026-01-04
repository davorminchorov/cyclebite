<?php

declare(strict_types=1);

namespace CycleBite\Billing\GetInvoiceDetail;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\QueryBus;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;

/**
 * Controller for getting invoice details.
 */
class GetInvoiceDetailController extends Controller
{
    public function __construct(
        private readonly QueryBus $queryBus,
        private readonly TenantContext $tenantContext,
    ) {}

    /**
     * Get invoice details.
     */
    public function __invoke(string $invoiceId): JsonResponse
    {
        $tenantId = $this->tenantContext->tenantId();

        if ($tenantId === null) {
            return JsonApiError::unauthorized('No tenant context.');
        }

        $query = new GetInvoiceDetailQuery(
            tenantId: $tenantId,
            invoiceId: $invoiceId,
        );

        $invoice = $this->queryBus->dispatch($query);

        if ($invoice === null) {
            return JsonApiError::notFound('Invoice not found.');
        }

        return (new InvoiceDetailResource($invoice))
            ->response()
            ->setStatusCode(200);
    }
}
