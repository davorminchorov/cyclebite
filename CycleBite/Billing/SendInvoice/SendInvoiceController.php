<?php

declare(strict_types=1);

namespace CycleBite\Billing\SendInvoice;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use CycleBite\Billing\Invoice;
use CycleBite\Billing\GetInvoiceDetail\InvoiceDetailResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

/**
 * Controller for sending an invoice.
 */
class SendInvoiceController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    /**
     * Send an invoice to the customer.
     */
    public function __invoke(string $invoiceId): JsonResponse
    {
        $invoice = Invoice::find($invoiceId);

        if ($invoice === null) {
            return JsonApiError::notFound('Invoice not found.');
        }

        $customer = $invoice->customer;
        $recipientEmail = $customer?->email;

        $command = new SendInvoiceCommand(
            invoiceId: $invoiceId,
            sentBy: (string) Auth::id(),
            recipientEmail: $recipientEmail,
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
