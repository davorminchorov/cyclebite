<?php

declare(strict_types=1);

namespace CycleBite\Billing\MarkOverdue;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Billing\InvoiceAggregate;
use CycleBite\Billing\InvoiceId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for MarkOverdueCommand.
 */
final readonly class MarkOverdueHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param  MarkOverdueCommand  $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $invoiceId = InvoiceId::fromString($command->invoiceId);

            /** @var InvoiceAggregate $invoice */
            $invoice = $this->repository->retrieve($invoiceId);

            $invoice->markOverdue($command->markedBy);

            $this->repository->persist($invoice);

            return Result::success($command->invoiceId);
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
