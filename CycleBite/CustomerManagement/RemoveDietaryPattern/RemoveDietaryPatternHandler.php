<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\RemoveDietaryPattern;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\CustomerManagement\CustomerAggregate;
use CycleBite\CustomerManagement\CustomerId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for RemoveDietaryPatternCommand.
 */
final readonly class RemoveDietaryPatternHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param  RemoveDietaryPatternCommand  $command
     */
    public function handle(CommandInterface $command): Result
    {
        $customerId = CustomerId::fromString($command->customerId);

        /** @var CustomerAggregate $customer */
        $customer = $this->repository->retrieve($customerId);

        try {
            $customer->removeDietaryPattern($command->dietaryPattern);
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }

        $this->repository->persist($customer);

        return Result::success($customerId->toString());
    }
}
