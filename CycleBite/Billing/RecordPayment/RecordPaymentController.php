<?php

declare(strict_types=1);

namespace CycleBite\Billing\RecordPayment;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use CycleBite\Billing\Invoice;
use CycleBite\Billing\GetInvoiceDetail\InvoiceDetailResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

/**
 * Controller for recording a payment.
 */
class RecordPaymentController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    /**
     * Record a payment against an invoice.
     */
    public function __invoke(RecordPaymentRequest $request, string $invoiceId): JsonResponse
    {
        $invoice = Invoice::find($invoiceId);

        if ($invoice === null) {
            return JsonApiError::notFound('Invoice not found.');
        }

        $command = new RecordPaymentCommand(
            invoiceId: $invoiceId,
            amountCents: $request->validated('amount_cents'),
            paymentMethod: $request->validated('payment_method'),
            recordedBy: (string) Auth::id(),
            referenceNumber: $request->validated('reference_number'),
            notes: $request->validated('notes'),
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
