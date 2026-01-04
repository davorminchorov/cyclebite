<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a new recipe is created.
 */
final class RecipeCreated extends DomainEvent
{
    /**
     * @param array<string> $allergens
     * @param array<string> $dietaryPatterns
     */
    public function __construct(
        public readonly string $recipeId,
        public readonly string $tenantId,
        public readonly string $categoryId,
        public readonly string $name,
        public readonly ?string $description,
        public readonly int $basePriceCents,
        public readonly string $currency,
        public readonly array $allergens,
        public readonly array $dietaryPatterns,
        public readonly string $createdAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            tenantId: $payload['tenant_id'],
            categoryId: $payload['category_id'],
            name: $payload['name'],
            description: $payload['description'] ?? null,
            basePriceCents: $payload['base_price_cents'],
            currency: $payload['currency'],
            allergens: $payload['allergens'] ?? [],
            dietaryPatterns: $payload['dietary_patterns'] ?? [],
            createdAt: $payload['created_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'recipe_id' => $this->recipeId,
            'tenant_id' => $this->tenantId,
            'category_id' => $this->categoryId,
            'name' => $this->name,
            'description' => $this->description,
            'base_price_cents' => $this->basePriceCents,
            'currency' => $this->currency,
            'allergens' => $this->allergens,
            'dietary_patterns' => $this->dietaryPatterns,
            'created_at' => $this->createdAt,
        ];
    }
}
