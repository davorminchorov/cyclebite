<?php

declare(strict_types=1);

namespace CycleBite\Catalog\TagAllergens;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\Catalog\RecipeAggregate;
use CycleBite\Catalog\RecipeId;
use EventSauce\EventSourcing\AggregateRootRepository;

/**
 * Handler for TagAllergensCommand.
 */
final readonly class TagAllergensHandler implements CommandHandlerInterface
{
    public function __construct(
        private AggregateRootRepository $repository,
    ) {}

    /**
     * @param TagAllergensCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        try {
            $recipeId = RecipeId::fromString($command->recipeId);

            /** @var RecipeAggregate $recipe */
            $recipe = $this->repository->retrieve($recipeId);

            $recipe->tagAllergens($command->allergens);

            $this->repository->persist($recipe);

            return Result::success($recipeId->toString());
        } catch (\DomainException $e) {
            return Result::failure($e->getMessage());
        }
    }
}
