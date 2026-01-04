<?php

declare(strict_types=1);

namespace CycleBite\Catalog\DeleteRecipe;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Catalog\RecipeAggregate;
use CycleBite\Catalog\RecipeId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for DeleteRecipeCommand.
 */
final readonly class DeleteRecipeHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param DeleteRecipeCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $recipeId = RecipeId::fromString($command->recipeId);

            /** @var RecipeAggregate $recipe */
            $recipe = $this->repository->retrieve($recipeId);

            $recipe->delete();

            $this->repository->persist($recipe);

            return Result::success($recipeId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
