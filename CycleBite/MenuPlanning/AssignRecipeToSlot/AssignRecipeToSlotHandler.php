<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\AssignRecipeToSlot;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\MenuPlanning\CycleMenuAggregate;
use CycleBite\MenuPlanning\CycleMenuId;
use CycleBite\MenuPlanning\MenuItemId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for AssignRecipeToSlotCommand.
 */
final readonly class AssignRecipeToSlotHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param AssignRecipeToSlotCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $cycleMenuId = CycleMenuId::fromString($command->cycleMenuId);
            $menuItemId = MenuItemId::create();

            /** @var CycleMenuAggregate $cycleMenu */
            $cycleMenu = $this->repository->retrieve($cycleMenuId);

            $cycleMenu->assignRecipeToSlot(
                menuItemId: $menuItemId,
                menuDayId: $command->menuDayId,
                mealPeriodId: $command->mealPeriodId,
                recipeId: $command->recipeId,
                sortOrder: $command->sortOrder,
            );

            $this->repository->persist($cycleMenu);

            return Result::success($menuItemId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
