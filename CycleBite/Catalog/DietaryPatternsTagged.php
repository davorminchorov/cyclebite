<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when dietary patterns are tagged on a recipe.
 */
final class DietaryPatternsTagged extends DomainEvent
{
    /**
     * @param array<string> $dietaryPatterns e.g., 'vegetarian', 'vegan', 'keto', 'halal'
     */
    public function __construct(
        public readonly string $recipeId,
        public readonly array $dietaryPatterns,
        public readonly string $taggedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            dietaryPatterns: $payload['dietary_patterns'],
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
            'dietary_patterns' => $this->dietaryPatterns,
            'tagged_at' => $this->taggedAt,
        ];
    }
}
