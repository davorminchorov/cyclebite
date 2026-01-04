<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\AddAllergen;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\CustomerManagement\CustomerAggregate;
use CycleBite\CustomerManagement\CustomerId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for AddAllergenCommand.
 */
final readonly class AddAllergenHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param  AddAllergenCommand  $command
     */
    public function handle(CommandInterface $command): Result
    {
        $customerId = CustomerId::fromString($command->customerId);

        /** @var CustomerAggregate $customer */
        $customer = $this->repository->retrieve($customerId);

        try {
            $customer->addAllergen($command->allergen);
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }

        $this->repository->persist($customer);

        return Result::success($customerId->toString());
    }
}
