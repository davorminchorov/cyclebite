<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when allergens are tagged on a recipe.
 */
final class AllergensTagged extends DomainEvent
{
    /**
     * @param array<string> $allergens Binary allergen flags (e.g., 'gluten', 'dairy', 'nuts')
     */
    public function __construct(
        public readonly string $recipeId,
        public readonly array $allergens,
        public readonly string $taggedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            allergens: $payload['allergens'],
            taggedAt: $payload['tagged_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'recipe_id' => $this->recipeId,
            'allergens' => $this->allergens,
            'tagged_at' => $this->taggedAt,
        ];
    }
}
