<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

/**
 * Order status enum with state transition logic.
 *
 * Flow: Placed -> Confirmed -> InPreparation -> Ready -> Delivered -> Completed
 *                                                              |
 *                                                          Cancelled (from any state except Completed)
 */
enum OrderStatus: string
{
    case Placed = 'placed';
    case Confirmed = 'confirmed';
    case InPreparation = 'in_preparation';
    case Ready = 'ready';
    case Delivered = 'delivered';
    case Completed = 'completed';
    case Cancelled = 'cancelled';

    /**
     * Get valid transitions from current status.
     *
     * @return array<self>
     */
    public function validTransitions(): array
    {
        return match ($this) {
            self::Placed => [self::Confirmed, self::Cancelled],
            self::Confirmed => [self::InPreparation, self::Cancelled],
            self::InPreparation => [self::Ready, self::Cancelled],
            self::Ready => [self::Delivered, self::Cancelled],
            self::Delivered => [self::Completed, self::Cancelled],
            self::Completed, self::Cancelled => [],
        };
    }

    /**
     * Check if a transition to the given status is valid.
     */
    public function canTransitionTo(self $status): bool
    {
        return in_array($status, $this->validTransitions(), true);
    }

    /**
     * Check if the order can be modified.
     */
    public function isModifiable(): bool
    {
        return in_array($this, [
            self::Placed,
            self::Confirmed,
        ], true);
    }

    /**
     * Check if the order is cancellable.
     */
    public function isCancellable(): bool
    {
        return ! in_array($this, [
            self::Completed,
            self::Cancelled,
        ], true);
    }

    /**
     * Check if the order is in a terminal state.
     */
    public function isTerminal(): bool
    {
        return in_array($this, [
            self::Completed,
            self::Cancelled,
        ], true);
    }

    /**
     * Check if the order is active (not completed or cancelled).
     */
    public function isActive(): bool
    {
        return ! $this->isTerminal();
    }

    /**
     * Get the display label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Placed => 'Placed',
            self::Confirmed => 'Confirmed',
            self::InPreparation => 'In Preparation',
            self::Ready => 'Ready',
            self::Delivered => 'Delivered',
            self::Completed => 'Completed',
            self::Cancelled => 'Cancelled',
        };
    }
}
