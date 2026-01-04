<?php

declare(strict_types=1);

namespace CycleBite\Catalog\CreateCategory;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Catalog\CategoryAggregate;
use CycleBite\Catalog\CategoryId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for CreateCategoryCommand.
 */
final readonly class CreateCategoryHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param CreateCategoryCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        $categoryId = CategoryId::create();

        $category = CategoryAggregate::create(
            categoryId: $categoryId,
            tenantId: $command->tenantId,
            name: $command->name,
            description: $command->description,
            sortOrder: $command->sortOrder,
        );

        $this->repository->persist($category);

        return Result::success($categoryId->toString());
    }
}
