<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when modifiers within a group are reordered.
 */
final class ModifiersReordered extends DomainEvent
{
    /**
     * @param array<string, int> $modifierOrder Map of modifier_id => sort_order
     */
    public function __construct(
        public readonly string $recipeId,
        public readonly string $modifierGroupId,
        public readonly array $modifierOrder,
        public readonly string $reorderedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            modifierGroupId: $payload['modifier_group_id'],
            modifierOrder: $payload['modifier_order'],
            reorderedAt: $payload['reordered_at'],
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
            'modifier_order' => $this->modifierOrder,
            'reordered_at' => $this->reorderedAt,
        ];
    }
}
