<?php

declare(strict_types=1);

namespace CycleBite\Ordering\RejectModification;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Ordering\OrderAggregate;
use CycleBite\Ordering\OrderId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for RejectModificationCommand.
 */
final readonly class RejectModificationHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param  RejectModificationCommand  $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $orderId = OrderId::fromString($command->orderId);
            $order = $this->repository->retrieve($orderId);

            $order->rejectModification($command->rejectedBy, $command->reason);

            $this->repository->persist($order);

            return Result::success($orderId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
