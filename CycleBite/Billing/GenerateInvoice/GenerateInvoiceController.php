<?php

declare(strict_types=1);

namespace CycleBite\Billing\GenerateInvoice;

use App\Http\Resources\JsonApiError;
use App\Scopes\TenantContext;
use App\Support\Bus\CommandBus;
use CycleBite\Billing\Invoice;
use CycleBite\Billing\GetInvoiceDetail\InvoiceDetailResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

/**
 * Controller for manually generating an invoice.
 *
 * Note: Invoices are typically auto-generated via the OrderPlaced listener,
 * but this endpoint allows manual invoice generation when needed.
 */
class GenerateInvoiceController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
        private readonly TenantContext $tenantContext,
    ) {}

    /**
     * Generate an invoice for an order.
     */
    public function __invoke(GenerateInvoiceRequest $request): JsonResponse
    {
        $tenantId = $this->tenantContext->tenantId();

        if ($tenantId === null) {
            return JsonApiError::unauthorized('No tenant context.');
        }

        $command = new GenerateInvoiceCommand(
            tenantId: $tenantId,
            orderId: $request->validated('order_id'),
            customerId: $request->validated('customer_id'),
            lineItems: $request->validated('line_items'),
            subtotalCents: $request->validated('subtotal_cents'),
            totalCents: $request->validated('total_cents'),
            currency: $request->validated('currency', 'USD'),
            dueDays: $request->validated('due_days', 30),
        );

        $result = $this->commandBus->dispatch($command);

        if (! $result->isSuccess()) {
            return JsonApiError::badRequest($result->getError());
        }

        $invoice = Invoice::find($result->getValue());

        return (new InvoiceDetailResource($invoice))
            ->response()
            ->setStatusCode(201);
    }
}
