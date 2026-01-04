<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\EventSourcing\AggregateRoot;
use Carbon\CarbonImmutable;

/**
 * Order aggregate root.
 *
 * Manages order lifecycle, status transitions, modification requests,
 * and cancellations through event sourcing.
 */
class OrderAggregate extends AggregateRoot
{
    private string $tenantId = '';

    private string $customerId = '';

    private ?string $cycleMenuId = null;

    private string $orderDate = '';

    private OrderStatus $status = OrderStatus::Placed;

    /** @var array<array{id: string, recipe_id: string, meal_period_id: string|null, quantity: int, unit_price_cents: int, modifiers: array|null, modifier_adjustments_cents: int, line_total_cents: int}> */
    private array $items = [];

    private int $subtotalCents = 0;

    private int $totalCents = 0;

    private ?string $notes = null;

    private ?string $changeRequest = null;

    private ?ChangeRequestStatus $changeRequestStatus = null;

    /**
     * Place a new order.
     *
     * @param  array<array{id: string, recipe_id: string, meal_period_id: string|null, quantity: int, unit_price_cents: int, modifiers: array|null, modifier_adjustments_cents: int, line_total_cents: int}>  $items
     */
    public static function place(
        OrderId $orderId,
        string $tenantId,
        string $customerId,
        ?string $cycleMenuId,
        string $orderDate,
        array $items,
        int $subtotalCents,
        int $totalCents,
        ?string $notes = null,
    ): self {
        if (empty($items)) {
            throw new \DomainException('Order must contain at least one item.');
        }

        $order = new self($orderId);

        $order->recordThat(new OrderPlaced(
            orderId: $orderId->toString(),
            tenantId: $tenantId,
            customerId: $customerId,
            cycleMenuId: $cycleMenuId,
            orderDate: $orderDate,
            items: $items,
            subtotalCents: $subtotalCents,
            totalCents: $totalCents,
            notes: $notes,
            placedAt: CarbonImmutable::now()->toIso8601String(),
        ));

        return $order;
    }

    /**
     * Confirm the order.
     */
    public function confirm(string $confirmedBy): void
    {
        $this->assertCanTransitionTo(OrderStatus::Confirmed);

        $this->recordThat(new OrderConfirmed(
            orderId: $this->aggregateRootId()->toString(),
            confirmedBy: $confirmedBy,
            confirmedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Start order preparation.
     */
    public function startPreparation(string $startedBy): void
    {
        $this->assertCanTransitionTo(OrderStatus::InPreparation);

        $this->recordThat(new PreparationStarted(
            orderId: $this->aggregateRootId()->toString(),
            startedBy: $startedBy,
            startedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Mark the order as ready.
     */
    public function markReady(string $readyBy): void
    {
        $this->assertCanTransitionTo(OrderStatus::Ready);

        $this->recordThat(new OrderMarkedReady(
            orderId: $this->aggregateRootId()->toString(),
            readyBy: $readyBy,
            readyAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Mark the order as delivered.
     */
    public function markDelivered(string $deliveredBy): void
    {
        $this->assertCanTransitionTo(OrderStatus::Delivered);

        $this->recordThat(new OrderDelivered(
            orderId: $this->aggregateRootId()->toString(),
            deliveredBy: $deliveredBy,
            deliveredAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Complete the order.
     */
    public function complete(string $completedBy): void
    {
        $this->assertCanTransitionTo(OrderStatus::Completed);

        $this->recordThat(new OrderCompleted(
            orderId: $this->aggregateRootId()->toString(),
            completedBy: $completedBy,
            completedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Cancel the order.
     */
    public function cancel(string $cancelledBy, ?string $reason = null): void
    {
        $this->assertCancellable();

        $this->recordThat(new OrderCancelled(
            orderId: $this->aggregateRootId()->toString(),
            cancelledBy: $cancelledBy,
            reason: $reason,
            cancelledAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Request an order modification.
     */
    public function requestModification(string $requestedBy, string $changeRequest): void
    {
        $this->assertModifiable();

        if ($this->changeRequestStatus === ChangeRequestStatus::Pending) {
            throw new \DomainException('A modification request is already pending.');
        }

        $this->recordThat(new OrderModificationRequested(
            orderId: $this->aggregateRootId()->toString(),
            requestedBy: $requestedBy,
            changeRequest: $changeRequest,
            requestedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Approve the modification request.
     */
    public function approveModification(string $approvedBy): void
    {
        $this->assertHasPendingModification();

        $this->recordThat(new OrderModificationApproved(
            orderId: $this->aggregateRootId()->toString(),
            approvedBy: $approvedBy,
            approvedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Reject the modification request.
     */
    public function rejectModification(string $rejectedBy, ?string $reason = null): void
    {
        $this->assertHasPendingModification();

        $this->recordThat(new OrderModificationRejected(
            orderId: $this->aggregateRootId()->toString(),
            rejectedBy: $rejectedBy,
            reason: $reason,
            rejectedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Request order cancellation (by customer).
     */
    public function requestCancellation(string $requestedBy, ?string $reason = null): void
    {
        $this->assertModifiable();

        if ($this->changeRequestStatus === ChangeRequestStatus::Pending) {
            throw new \DomainException('A change request is already pending.');
        }

        $this->recordThat(new OrderCancellationRequested(
            orderId: $this->aggregateRootId()->toString(),
            requestedBy: $requestedBy,
            reason: $reason,
            requestedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    // Getters

    public function tenantId(): ?string
    {
        return $this->tenantId;
    }

    public function getCustomerId(): string
    {
        return $this->customerId;
    }

    public function getCycleMenuId(): ?string
    {
        return $this->cycleMenuId;
    }

    public function getOrderDate(): string
    {
        return $this->orderDate;
    }

    public function getStatus(): OrderStatus
    {
        return $this->status;
    }

    /**
     * @return array<array{id: string, recipe_id: string, meal_period_id: string|null, quantity: int, unit_price_cents: int, modifiers: array|null, modifier_adjustments_cents: int, line_total_cents: int}>
     */
    public function getItems(): array
    {
        return $this->items;
    }

    public function getSubtotalCents(): int
    {
        return $this->subtotalCents;
    }

    public function getTotalCents(): int
    {
        return $this->totalCents;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function getChangeRequest(): ?string
    {
        return $this->changeRequest;
    }

    public function getChangeRequestStatus(): ?ChangeRequestStatus
    {
        return $this->changeRequestStatus;
    }

    // Apply methods

    protected function applyOrderPlaced(OrderPlaced $event): void
    {
        $this->tenantId = $event->tenantId;
        $this->customerId = $event->customerId;
        $this->cycleMenuId = $event->cycleMenuId;
        $this->orderDate = $event->orderDate;
        $this->items = $event->items;
        $this->subtotalCents = $event->subtotalCents;
        $this->totalCents = $event->totalCents;
        $this->notes = $event->notes;
        $this->status = OrderStatus::Placed;
    }

    protected function applyOrderConfirmed(OrderConfirmed $event): void
    {
        $this->status = OrderStatus::Confirmed;
    }

    protected function applyPreparationStarted(PreparationStarted $event): void
    {
        $this->status = OrderStatus::InPreparation;
    }

    protected function applyOrderMarkedReady(OrderMarkedReady $event): void
    {
        $this->status = OrderStatus::Ready;
    }

    protected function applyOrderDelivered(OrderDelivered $event): void
    {
        $this->status = OrderStatus::Delivered;
    }

    protected function applyOrderCompleted(OrderCompleted $event): void
    {
        $this->status = OrderStatus::Completed;
    }

    protected function applyOrderCancelled(OrderCancelled $event): void
    {
        $this->status = OrderStatus::Cancelled;
    }

    protected function applyOrderModificationRequested(OrderModificationRequested $event): void
    {
        $this->changeRequest = $event->changeRequest;
        $this->changeRequestStatus = ChangeRequestStatus::Pending;
    }

    protected function applyOrderModificationApproved(OrderModificationApproved $event): void
    {
        $this->changeRequestStatus = ChangeRequestStatus::Approved;
    }

    protected function applyOrderModificationRejected(OrderModificationRejected $event): void
    {
        $this->changeRequestStatus = ChangeRequestStatus::Rejected;
    }

    protected function applyOrderCancellationRequested(OrderCancellationRequested $event): void
    {
        $this->changeRequest = $event->reason;
        $this->changeRequestStatus = ChangeRequestStatus::Pending;
    }

    // Assertions

    private function assertCanTransitionTo(OrderStatus $newStatus): void
    {
        if (! $this->status->canTransitionTo($newStatus)) {
            throw new \DomainException(sprintf(
                'Cannot transition order from %s to %s.',
                $this->status->value,
                $newStatus->value,
            ));
        }
    }

    private function assertCancellable(): void
    {
        if (! $this->status->isCancellable()) {
            throw new \DomainException(sprintf(
                'Cannot cancel order in %s status.',
                $this->status->value,
            ));
        }
    }

    private function assertModifiable(): void
    {
        if (! $this->status->isModifiable()) {
            throw new \DomainException(sprintf(
                'Cannot modify order in %s status.',
                $this->status->value,
            ));
        }
    }

    private function assertHasPendingModification(): void
    {
        if ($this->changeRequestStatus !== ChangeRequestStatus::Pending) {
            throw new \DomainException('No pending modification request.');
        }
    }
}
