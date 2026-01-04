<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a recipe is duplicated.
 */
final class RecipeDuplicated extends DomainEvent
{
    public function __construct(
        public readonly string $recipeId,
        public readonly string $sourceRecipeId,
        public readonly string $name,
        public readonly string $duplicatedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            sourceRecipeId: $payload['source_recipe_id'],
            name: $payload['name'],
            duplicatedAt: $payload['duplicated_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'recipe_id' => $this->recipeId,
            'source_recipe_id' => $this->sourceRecipeId,
            'name' => $this->name,
            'duplicated_at' => $this->duplicatedAt,
        ];
    }
}
