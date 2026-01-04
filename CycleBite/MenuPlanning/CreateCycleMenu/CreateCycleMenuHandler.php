<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\CreateCycleMenu;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\MenuPlanning\CycleMenuAggregate;
use CycleBite\MenuPlanning\CycleMenuId;
use CycleBite\MenuPlanning\PauseBehavior;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for CreateCycleMenuCommand.
 */
final readonly class CreateCycleMenuHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param CreateCycleMenuCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        $cycleMenuId = CycleMenuId::create();

        $pauseBehavior = PauseBehavior::tryFrom($command->pauseBehavior) ?? PauseBehavior::Skip;

        $cycleMenu = CycleMenuAggregate::create(
            cycleMenuId: $cycleMenuId,
            tenantId: $command->tenantId,
            name: $command->name,
            description: $command->description,
            cycleLengthDays: $command->cycleLengthDays,
            pauseBehavior: $pauseBehavior,
            createdBy: $command->createdBy,
        );

        $this->repository->persist($cycleMenu);

        return Result::success($cycleMenuId->toString());
    }
}
