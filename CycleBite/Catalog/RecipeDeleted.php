<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a recipe is soft deleted.
 */
final class RecipeDeleted extends DomainEvent
{
    public function __construct(
        public readonly string $recipeId,
        public readonly string $deletedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            deletedAt: $payload['deleted_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'recipe_id' => $this->recipeId,
            'deleted_at' => $this->deletedAt,
        ];
    }
}
