<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a modifier group is created for a recipe.
 */
final class ModifierGroupCreated extends DomainEvent
{
    public function __construct(
        public readonly string $recipeId,
        public readonly string $modifierGroupId,
        public readonly string $name,
        public readonly bool $isRequired,
        public readonly int $sortOrder,
        public readonly string $createdAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            modifierGroupId: $payload['modifier_group_id'],
            name: $payload['name'],
            isRequired: $payload['is_required'],
            sortOrder: $payload['sort_order'],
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
            'modifier_group_id' => $this->modifierGroupId,
            'name' => $this->name,
            'is_required' => $this->isRequired,
            'sort_order' => $this->sortOrder,
            'created_at' => $this->createdAt,
        ];
    }
}
