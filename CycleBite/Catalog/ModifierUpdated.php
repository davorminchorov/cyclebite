<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a modifier is updated.
 */
final class ModifierUpdated extends DomainEvent
{
    public function __construct(
        public readonly string $recipeId,
        public readonly string $modifierId,
        public readonly ?string $name,
        public readonly ?int $priceAdjustmentCents,
        public readonly string $updatedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            modifierId: $payload['modifier_id'],
            name: $payload['name'] ?? null,
            priceAdjustmentCents: $payload['price_adjustment_cents'] ?? null,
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
            'modifier_id' => $this->modifierId,
            'name' => $this->name,
            'price_adjustment_cents' => $this->priceAdjustmentCents,
            'updated_at' => $this->updatedAt,
        ];
    }
}
