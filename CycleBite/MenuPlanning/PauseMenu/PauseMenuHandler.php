<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\PauseMenu;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\MenuPlanning\CycleMenuAggregate;
use CycleBite\MenuPlanning\CycleMenuId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for PauseMenuCommand.
 */
final readonly class PauseMenuHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param PauseMenuCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $cycleMenuId = CycleMenuId::fromString($command->cycleMenuId);

            /** @var CycleMenuAggregate $cycleMenu */
            $cycleMenu = $this->repository->retrieve($cycleMenuId);

            $cycleMenu->pause($command->pausedBy, $command->reason);

            $this->repository->persist($cycleMenu);

            return Result::success($cycleMenuId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
