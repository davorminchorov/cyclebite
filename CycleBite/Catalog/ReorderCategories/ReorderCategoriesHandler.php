<?php

declare(strict_types=1);

namespace CycleBite\Catalog\ReorderCategories;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Catalog\CategoryAggregate;
use CycleBite\Catalog\CategoryId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for ReorderCategoriesCommand.
 */
final readonly class ReorderCategoriesHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param ReorderCategoriesCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            foreach ($command->categoryOrder as $categoryIdString => $sortOrder) {
                $categoryId = CategoryId::fromString($categoryIdString);

                /** @var CategoryAggregate $category */
                $category = $this->repository->retrieve($categoryId);

                $category->reorder($sortOrder);

                $this->repository->persist($category);
            }

            return Result::success(array_keys($command->categoryOrder));
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
