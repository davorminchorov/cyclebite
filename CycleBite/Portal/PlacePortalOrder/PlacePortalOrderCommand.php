<?php

declare(strict_types=1);

namespace CycleBite\Portal\PlacePortalOrder;

use App\Contracts\CommandInterface;

/**
 * Command for placing an order through the customer portal.
 *
 * Note: Cart state is session-only (not persisted). This command receives
 * the complete cart contents from the frontend.
 */
final readonly class PlacePortalOrderCommand implements CommandInterface
{
    /**
     * @param array<array{recipe_id: string, meal_period_id: string|null, quantity: int, modifiers: array<array{modifier_group_id: string, modifier_id: string}>|null}> $items
     */
    public function __construct(
        public string $customerId,
        public string $tenantId,
        public ?string $cycleMenuId,
        public string $orderDate,
        public array $items,
        public ?string $notes = null,
    ) {}
}
