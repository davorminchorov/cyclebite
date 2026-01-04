<?php

declare(strict_types=1);

namespace CycleBite\Billing\CancelInvoice;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use CycleBite\Billing\Invoice;
use CycleBite\Billing\GetInvoiceDetail\InvoiceDetailResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

/**
 * Controller for cancelling an invoice.
 */
class CancelInvoiceController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    /**
     * Cancel an invoice.
     */
    public function __invoke(CancelInvoiceRequest $request, string $invoiceId): JsonResponse
    {
        $invoice = Invoice::find($invoiceId);

        if ($invoice === null) {
            return JsonApiError::notFound('Invoice not found.');
        }

        $command = new CancelInvoiceCommand(
            invoiceId: $invoiceId,
            cancelledBy: (string) Auth::id(),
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
