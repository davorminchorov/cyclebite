<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\RemoveRecipeFromSlot;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\MenuPlanning\CycleMenuAggregate;
use CycleBite\MenuPlanning\CycleMenuId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for RemoveRecipeFromSlotCommand.
 */
final readonly class RemoveRecipeFromSlotHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param RemoveRecipeFromSlotCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $cycleMenuId = CycleMenuId::fromString($command->cycleMenuId);

            /** @var CycleMenuAggregate $cycleMenu */
            $cycleMenu = $this->repository->retrieve($cycleMenuId);

            $cycleMenu->removeRecipeFromSlot($command->menuItemId);

            $this->repository->persist($cycleMenu);

            return Result::success($command->menuItemId);
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
