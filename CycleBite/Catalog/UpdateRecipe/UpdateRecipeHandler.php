<?php

declare(strict_types=1);

namespace CycleBite\Catalog\UpdateRecipe;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Catalog\RecipeAggregate;
use CycleBite\Catalog\RecipeId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for UpdateRecipeCommand.
 */
final readonly class UpdateRecipeHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param UpdateRecipeCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $recipeId = RecipeId::fromString($command->recipeId);

            /** @var RecipeAggregate $recipe */
            $recipe = $this->repository->retrieve($recipeId);

            $recipe->update(
                categoryId: $command->categoryId,
                name: $command->name,
                description: $command->description,
                basePriceCents: $command->basePriceCents,
                currency: $command->currency,
            );

            $this->repository->persist($recipe);

            return Result::success($recipeId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
