<?php

declare(strict_types=1);

namespace CycleBite\Ordering\PlaceOrder;

use App\Contracts\CommandInterface;

/**
 * Command to place a new order.
 */
final readonly class PlaceOrderCommand implements CommandInterface
{
    /**
     * @param  array<array{recipe_id: string, meal_period_id: string|null, quantity: int, modifiers: array<array{modifier_group_id: string, modifier_id: string}>|null}>  $items
     */
    public function __construct(
        public string $tenantId,
        public string $customerId,
        public ?string $cycleMenuId,
        public string $orderDate,
        public array $items,
        public ?string $notes = null,
    ) {}
}
