<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\Projector;
use Carbon\CarbonImmutable;
use EventSauce\EventSourcing\Message;
use Illuminate\Support\Facades\DB;

/**
 * Projector that builds the Order read model from events.
 */
class OrderProjector extends Projector
{
    /**
     * Get the projector name for checkpoint tracking.
     */
    public function projectorName(): string
    {
        return 'order_projector';
    }

    /**
     * Reset the projector by truncating the orders tables.
     */
    public function reset(): void
    {
        DB::table('order_items')->truncate();
        DB::table('orders')->truncate();
    }

    /**
     * Apply OrderPlaced event - create the order and items.
     */
    protected function applyOrderPlaced(OrderPlaced $event, Message $message): void
    {
        $placedAt = CarbonImmutable::parse($event->placedAt);

        Order::create([
            'id' => $event->orderId,
            'tenant_id' => $event->tenantId,
            'customer_id' => $event->customerId,
            'cycle_menu_id' => $event->cycleMenuId,
            'order_date' => $event->orderDate,
            'status' => OrderStatus::Placed->value,
            'subtotal_cents' => $event->subtotalCents,
            'total_cents' => $event->totalCents,
            'notes' => $event->notes,
            'change_request' => null,
            'change_request_status' => null,
            'confirmed_at' => null,
            'preparation_started_at' => null,
            'ready_at' => null,
            'delivered_at' => null,
            'completed_at' => null,
            'cancelled_at' => null,
            'cancelled_by' => null,
            'cancellation_reason' => null,
            'created_at' => $placedAt,
            'updated_at' => $placedAt,
        ]);

        // Create order items
        foreach ($event->items as $item) {
            OrderItem::create([
                'id' => $item['id'],
                'order_id' => $event->orderId,
                'recipe_id' => $item['recipe_id'],
                'meal_period_id' => $item['meal_period_id'] ?? null,
                'quantity' => $item['quantity'],
                'unit_price_cents' => $item['unit_price_cents'],
                'modifiers' => $item['modifiers'] ?? null,
                'modifier_adjustments_cents' => $item['modifier_adjustments_cents'],
                'line_total_cents' => $item['line_total_cents'],
                'created_at' => $placedAt,
                'updated_at' => $placedAt,
            ]);
        }
    }

    /**
     * Apply OrderConfirmed event - update status.
     */
    protected function applyOrderConfirmed(OrderConfirmed $event, Message $message): void
    {
        $order = Order::withoutGlobalScopes()->find($event->orderId);

        if ($order === null) {
            return;
        }

        $order->update([
            'status' => OrderStatus::Confirmed->value,
            'confirmed_at' => CarbonImmutable::parse($event->confirmedAt),
            'updated_at' => CarbonImmutable::parse($event->confirmedAt),
        ]);
    }

    /**
     * Apply PreparationStarted event - update status.
     */
    protected function applyPreparationStarted(PreparationStarted $event, Message $message): void
    {
        $order = Order::withoutGlobalScopes()->find($event->orderId);

        if ($order === null) {
            return;
        }

        $order->update([
            'status' => OrderStatus::InPreparation->value,
            'preparation_started_at' => CarbonImmutable::parse($event->startedAt),
            'updated_at' => CarbonImmutable::parse($event->startedAt),
        ]);
    }

    /**
     * Apply OrderMarkedReady event - update status.
     */
    protected function applyOrderMarkedReady(OrderMarkedReady $event, Message $message): void
    {
        $order = Order::withoutGlobalScopes()->find($event->orderId);

        if ($order === null) {
            return;
        }

        $order->update([
            'status' => OrderStatus::Ready->value,
            'ready_at' => CarbonImmutable::parse($event->readyAt),
            'updated_at' => CarbonImmutable::parse($event->readyAt),
        ]);
    }

    /**
     * Apply OrderDelivered event - update status.
     */
    protected function applyOrderDelivered(OrderDelivered $event, Message $message): void
    {
        $order = Order::withoutGlobalScopes()->find($event->orderId);

        if ($order === null) {
            return;
        }

        $order->update([
            'status' => OrderStatus::Delivered->value,
            'delivered_at' => CarbonImmutable::parse($event->deliveredAt),
            'updated_at' => CarbonImmutable::parse($event->deliveredAt),
        ]);
    }

    /**
     * Apply OrderCompleted event - update status.
     */
    protected function applyOrderCompleted(OrderCompleted $event, Message $message): void
    {
        $order = Order::withoutGlobalScopes()->find($event->orderId);

        if ($order === null) {
            return;
        }

        $order->update([
            'status' => OrderStatus::Completed->value,
            'completed_at' => CarbonImmutable::parse($event->completedAt),
            'updated_at' => CarbonImmutable::parse($event->completedAt),
        ]);
    }

    /**
     * Apply OrderCancelled event - update status.
     */
    protected function applyOrderCancelled(OrderCancelled $event, Message $message): void
    {
        $order = Order::withoutGlobalScopes()->find($event->orderId);

        if ($order === null) {
            return;
        }

        $order->update([
            'status' => OrderStatus::Cancelled->value,
            'cancelled_at' => CarbonImmutable::parse($event->cancelledAt),
            'cancelled_by' => $event->cancelledBy,
            'cancellation_reason' => $event->reason,
            'updated_at' => CarbonImmutable::parse($event->cancelledAt),
        ]);
    }

    /**
     * Apply OrderModificationRequested event - set change request.
     */
    protected function applyOrderModificationRequested(OrderModificationRequested $event, Message $message): void
    {
        $order = Order::withoutGlobalScopes()->find($event->orderId);

        if ($order === null) {
            return;
        }

        $order->update([
            'change_request' => $event->changeRequest,
            'change_request_status' => ChangeRequestStatus::Pending->value,
            'updated_at' => CarbonImmutable::parse($event->requestedAt),
        ]);
    }

    /**
     * Apply OrderModificationApproved event - approve change request.
     */
    protected function applyOrderModificationApproved(OrderModificationApproved $event, Message $message): void
    {
        $order = Order::withoutGlobalScopes()->find($event->orderId);

        if ($order === null) {
            return;
        }

        $order->update([
            'change_request_status' => ChangeRequestStatus::Approved->value,
            'updated_at' => CarbonImmutable::parse($event->approvedAt),
        ]);
    }

    /**
     * Apply OrderModificationRejected event - reject change request.
     */
    protected function applyOrderModificationRejected(OrderModificationRejected $event, Message $message): void
    {
        $order = Order::withoutGlobalScopes()->find($event->orderId);

        if ($order === null) {
            return;
        }

        $order->update([
            'change_request_status' => ChangeRequestStatus::Rejected->value,
            'updated_at' => CarbonImmutable::parse($event->rejectedAt),
        ]);
    }

    /**
     * Apply OrderCancellationRequested event - set cancellation request.
     */
    protected function applyOrderCancellationRequested(OrderCancellationRequested $event, Message $message): void
    {
        $order = Order::withoutGlobalScopes()->find($event->orderId);

        if ($order === null) {
            return;
        }

        $order->update([
            'change_request' => $event->reason,
            'change_request_status' => ChangeRequestStatus::Pending->value,
            'updated_at' => CarbonImmutable::parse($event->requestedAt),
        ]);
    }
}
