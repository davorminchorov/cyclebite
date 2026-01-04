<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a modifier is added to a modifier group.
 */
final class ModifierAdded extends DomainEvent
{
    public function __construct(
        public readonly string $recipeId,
        public readonly string $modifierGroupId,
        public readonly string $modifierId,
        public readonly string $name,
        public readonly int $priceAdjustmentCents,
        public readonly int $sortOrder,
        public readonly string $addedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            modifierGroupId: $payload['modifier_group_id'],
            modifierId: $payload['modifier_id'],
            name: $payload['name'],
            priceAdjustmentCents: $payload['price_adjustment_cents'],
            sortOrder: $payload['sort_order'],
            addedAt: $payload['added_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'recipe_id' => $this->recipeId,
            'modifier_group_id' => $this->modifierGroupId,
            'modifier_id' => $this->modifierId,
            'name' => $this->name,
            'price_adjustment_cents' => $this->priceAdjustmentCents,
            'sort_order' => $this->sortOrder,
            'added_at' => $this->addedAt,
        ];
    }
}
