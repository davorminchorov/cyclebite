<?php

declare(strict_types=1);

namespace CycleBite\Catalog;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a modifier group is deleted.
 */
final class ModifierGroupDeleted extends DomainEvent
{
    public function __construct(
        public readonly string $recipeId,
        public readonly string $modifierGroupId,
        public readonly string $deletedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            recipeId: $payload['recipe_id'],
            modifierGroupId: $payload['modifier_group_id'],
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
            'modifier_group_id' => $this->modifierGroupId,
            'deleted_at' => $this->deletedAt,
        ];
    }
}
