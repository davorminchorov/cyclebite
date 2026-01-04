<?php

declare(strict_types=1);

namespace CycleBite\Billing\AmendInvoice;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Billing\InvoiceAggregate;
use CycleBite\Billing\InvoiceId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for AmendInvoiceCommand.
 */
final readonly class AmendInvoiceHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param  AmendInvoiceCommand  $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $invoiceId = InvoiceId::fromString($command->invoiceId);

            /** @var InvoiceAggregate $invoice */
            $invoice = $this->repository->retrieve($invoiceId);

            $invoice->amend(
                lineItems: $command->lineItems,
                subtotalCents: $command->subtotalCents,
                totalCents: $command->totalCents,
                amendedBy: $command->amendedBy,
                reason: $command->reason,
            );

            $this->repository->persist($invoice);

            return Result::success($command->invoiceId);
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
