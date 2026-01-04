<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\SubmitForReview;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\MenuPlanning\CycleMenuAggregate;
use CycleBite\MenuPlanning\CycleMenuId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for SubmitForReviewCommand.
 */
final readonly class SubmitForReviewHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param SubmitForReviewCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $cycleMenuId = CycleMenuId::fromString($command->cycleMenuId);

            /** @var CycleMenuAggregate $cycleMenu */
            $cycleMenu = $this->repository->retrieve($cycleMenuId);

            $cycleMenu->submitForReview($command->submittedBy);

            $this->repository->persist($cycleMenu);

            return Result::success($cycleMenuId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
