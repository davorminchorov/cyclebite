<?php

declare(strict_types=1);

namespace CycleBite\Billing\MarkOverdue;

use App\Http\Resources\JsonApiError;
use App\Support\Bus\CommandBus;
use CycleBite\Billing\Invoice;
use CycleBite\Billing\GetInvoiceDetail\InvoiceDetailResource;
use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Auth;

/**
 * Controller for marking an invoice as overdue.
 */
class MarkOverdueController extends Controller
{
    public function __construct(
        private readonly CommandBus $commandBus,
    ) {}

    /**
     * Mark an invoice as overdue.
     */
    public function __invoke(string $invoiceId): JsonResponse
    {
        $invoice = Invoice::find($invoiceId);

        if ($invoice === null) {
            return JsonApiError::notFound('Invoice not found.');
        }

        $command = new MarkOverdueCommand(
            invoiceId: $invoiceId,
            markedBy: (string) Auth::id(),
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
