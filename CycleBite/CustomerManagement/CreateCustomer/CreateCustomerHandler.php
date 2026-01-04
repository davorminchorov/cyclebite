<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\CreateCustomer;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\CustomerManagement\CustomerAggregate;
use CycleBite\CustomerManagement\CustomerId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for CreateCustomerCommand.
 */
final readonly class CreateCustomerHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param  CreateCustomerCommand  $command
     */
    public function handle(CommandInterface $command): Result
    {
        $customerId = CustomerId::create();

        $customer = CustomerAggregate::create(
            customerId: $customerId,
            tenantId: $command->tenantId,
            name: $command->name,
            email: $command->email,
            phone: $command->phone,
            address: $command->address,
            notes: $command->notes,
            tags: $command->tags,
        );

        $this->repository->persist($customer);

        return Result::success($customerId->toString());
    }
}
