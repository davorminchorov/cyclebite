<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\AddMenuDay;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\MenuPlanning\CycleMenuAggregate;
use CycleBite\MenuPlanning\CycleMenuId;
use CycleBite\MenuPlanning\MenuDayId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for AddMenuDayCommand.
 */
final readonly class AddMenuDayHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param AddMenuDayCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $cycleMenuId = CycleMenuId::fromString($command->cycleMenuId);
            $menuDayId = MenuDayId::create();

            /** @var CycleMenuAggregate $cycleMenu */
            $cycleMenu = $this->repository->retrieve($cycleMenuId);

            $cycleMenu->addMenuDay(
                menuDayId: $menuDayId,
                dayNumber: $command->dayNumber,
            );

            $this->repository->persist($cycleMenu);

            return Result::success($menuDayId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
