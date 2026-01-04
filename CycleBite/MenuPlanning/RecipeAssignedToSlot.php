<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when a recipe is assigned to a menu slot.
 */
final class RecipeAssignedToSlot extends DomainEvent
{
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $menuItemId,
        public readonly string $menuDayId,
        public readonly string $mealPeriodId,
        public readonly string $recipeId,
        public readonly int $sortOrder,
        public readonly string $assignedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            menuItemId: $payload['menu_item_id'],
            menuDayId: $payload['menu_day_id'],
            mealPeriodId: $payload['meal_period_id'],
            recipeId: $payload['recipe_id'],
            sortOrder: $payload['sort_order'],
            assignedAt: $payload['assigned_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'menu_item_id' => $this->menuItemId,
            'menu_day_id' => $this->menuDayId,
            'meal_period_id' => $this->mealPeriodId,
            'recipe_id' => $this->recipeId,
            'sort_order' => $this->sortOrder,
            'assigned_at' => $this->assignedAt,
        ];
    }
}
