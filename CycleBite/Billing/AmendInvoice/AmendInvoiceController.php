<?php

declare(strict_types=1);

namespace CycleBite\Billing\AmendInvoice;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use CycleBite\Billing\Invoice;
use CycleBite\Billing\GetInvoiceDetail\InvoiceDetailResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

/**
 * Controller for amending an invoice.
 */
class AmendInvoiceController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    /**
     * Amend an invoice.
     */
    public function __invoke(AmendInvoiceRequest $request, string $invoiceId): JsonResponse
    {
        $invoice = Invoice::find($invoiceId);

        if ($invoice === null) {
            return JsonApiError::notFound('Invoice not found.');
        }

        $command = new AmendInvoiceCommand(
            invoiceId: $invoiceId,
            lineItems: $request->validated('line_items'),
            subtotalCents: $request->validated('subtotal_cents'),
            totalCents: $request->validated('total_cents'),
            amendedBy: (string) Auth::id(),
            reason: $request->validated('reason'),
        );

        $result = $this->commandBus->dispatch($command);

        if (! $result->isSuccess()) {
            return JsonApiError::badRequest($result->getError());
        }

        $invoice->refresh();

        return (new InvoiceDetailResource($invoice))
            ->response()
            ->setStatusCode(200);
    }
}
