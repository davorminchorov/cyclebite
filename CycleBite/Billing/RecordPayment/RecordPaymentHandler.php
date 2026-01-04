<?php

declare(strict_types=1);

namespace CycleBite\Billing\RecordPayment;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Billing\InvoiceAggregate;
use CycleBite\Billing\InvoiceId;
use CycleBite\Billing\PaymentId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for RecordPaymentCommand.
 */
final readonly class RecordPaymentHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param  RecordPaymentCommand  $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $invoiceId = InvoiceId::fromString($command->invoiceId);

            /** @var InvoiceAggregate $invoice */
            $invoice = $this->repository->retrieve($invoiceId);

            $paymentId = PaymentId::create();

            $invoice->recordPayment(
                paymentId: $paymentId->toString(),
                amountCents: $command->amountCents,
                paymentMethod: $command->paymentMethod,
                recordedBy: $command->recordedBy,
                referenceNumber: $command->referenceNumber,
                notes: $command->notes,
            );

            $this->repository->persist($invoice);

            return Result::success($paymentId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
