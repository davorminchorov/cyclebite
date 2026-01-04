<?php

declare(strict_types=1);

namespace CycleBite\Catalog\CreateRecipe;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Catalog\RecipeAggregate;
use CycleBite\Catalog\RecipeId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for CreateRecipeCommand.
 */
final readonly class CreateRecipeHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param CreateRecipeCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        $recipeId = RecipeId::create();

        $recipe = RecipeAggregate::create(
            recipeId: $recipeId,
            tenantId: $command->tenantId,
            categoryId: $command->categoryId,
            name: $command->name,
            description: $command->description,
            basePriceCents: $command->basePriceCents,
            currency: $command->currency,
            allergens: $command->allergens,
            dietaryPatterns: $command->dietaryPatterns,
        );

        $this->repository->persist($recipe);

        return Result::success($recipeId->toString());
    }
}
