<?php

declare(strict_types=1);

namespace CycleBite\Catalog\DeleteCategory;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Catalog\CategoryAggregate;
use CycleBite\Catalog\CategoryId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for DeleteCategoryCommand.
 */
final readonly class DeleteCategoryHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param DeleteCategoryCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $categoryId = CategoryId::fromString($command->categoryId);

            /** @var CategoryAggregate $category */
            $category = $this->repository->retrieve($categoryId);

            $category->delete();

            $this->repository->persist($category);

            return Result::success($categoryId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
