<?php

declare(strict_types=1);

namespace CycleBite\Billing\GenerateInvoice;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use Carbon\CarbonImmutable;
use CycleBite\Billing\Invoice;
use CycleBite\Billing\InvoiceAggregate;
use CycleBite\Billing\InvoiceId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for GenerateInvoiceCommand.
 */
final readonly class GenerateInvoiceHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param  GenerateInvoiceCommand  $command
     */
    public function handle(CommandInterface $command): Result
    {
        // Check if invoice already exists for this order (idempotency)
        $existingInvoice = Invoice::withoutGlobalScopes()
            ->where('order_id', $command->orderId)
            ->first();

        if ($existingInvoice !== null) {
            return Result::success($existingInvoice->id);
        }

        // Generate invoice number
        $invoiceNumber = $this->generateInvoiceNumber($command->tenantId);

        // Calculate due date
        $dueDate = CarbonImmutable::now()
            ->addDays($command->dueDays ?? 30)
            ->format('Y-m-d');

        $invoiceId = InvoiceId::create();

        $invoice = InvoiceAggregate::generate(
            invoiceId: $invoiceId,
            tenantId: $command->tenantId,
            orderId: $command->orderId,
            customerId: $command->customerId,
            invoiceNumber: $invoiceNumber,
            lineItems: $command->lineItems,
            subtotalCents: $command->subtotalCents,
            totalCents: $command->totalCents,
            currency: $command->currency,
            dueDate: $dueDate,
        );

        $this->repository->persist($invoice);

        return Result::success($invoiceId->toString());
    }

    /**
     * Generate a unique invoice number for the tenant.
     */
    private function generateInvoiceNumber(string $tenantId): string
    {
        $prefix = 'INV';
        $year = date('Y');
        $month = date('m');

        // Count existing invoices for this tenant in the current month
        $count = Invoice::withoutGlobalScopes()
            ->where('tenant_id', $tenantId)
            ->whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->count();

        $sequence = str_pad((string) ($count + 1), 4, '0', STR_PAD_LEFT);

        return "{$prefix}-{$year}{$month}-{$sequence}";
    }
}
