<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\DomainEvent;

/**
 * Event emitted when menu items are reordered.
 */
final class MenuItemsReordered extends DomainEvent
{
    /**
     * @param array<string, int> $itemOrder Map of menu_item_id => sort_order
     */
    public function __construct(
        public readonly string $cycleMenuId,
        public readonly string $menuDayId,
        public readonly string $mealPeriodId,
        public readonly array $itemOrder,
        public readonly string $reorderedAt,
    ) {}

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            cycleMenuId: $payload['cycle_menu_id'],
            menuDayId: $payload['menu_day_id'],
            mealPeriodId: $payload['meal_period_id'],
            itemOrder: $payload['item_order'],
            reorderedAt: $payload['reordered_at'],
        );
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'cycle_menu_id' => $this->cycleMenuId,
            'menu_day_id' => $this->menuDayId,
            'meal_period_id' => $this->mealPeriodId,
            'item_order' => $this->itemOrder,
            'reordered_at' => $this->reorderedAt,
        ];
    }
}
