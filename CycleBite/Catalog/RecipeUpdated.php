<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a recipe is updated.
 */
final class RecipeUpdated extends DomainEvent
{
    public function __construct(
        public readonly string $recipeId,
        public readonly ?string $categoryId,
        public readonly ?string $name,
        public readonly ?string $description,
        public readonly ?int $basePriceCents,
        public readonly ?string $currency,
        public readonly string $updatedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            categoryId: $payload['category_id'] ?? null,
            name: $payload['name'] ?? null,
            description: $payload['description'] ?? null,
            basePriceCents: $payload['base_price_cents'] ?? null,
            currency: $payload['currency'] ?? null,
            updatedAt: $payload['updated_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'recipe_id' => $this->recipeId,
            'category_id' => $this->categoryId,
            'name' => $this->name,
            'description' => $this->description,
            'base_price_cents' => $this->basePriceCents,
            'currency' => $this->currency,
            'updated_at' => $this->updatedAt,
        ];
    }
}
