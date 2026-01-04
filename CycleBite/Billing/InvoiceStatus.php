<?php

declare(strict_types=1);

namespace CycleBite\Billing;

/**
 * Invoice status enum with state machine logic.
 *
 * States: draft, sent, paid, overdue, cancelled
 */
enum InvoiceStatus: string
{
    case Draft = 'draft';
    case Sent = 'sent';
    case Paid = 'paid';
    case Overdue = 'overdue';
    case Cancelled = 'cancelled';

    /**
     * Get the allowed transitions from this status.
     *
     * @return array<InvoiceStatus>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::Draft => [self::Sent, self::Cancelled],
            self::Sent => [self::Paid, self::Overdue, self::Cancelled],
            self::Overdue => [self::Paid, self::Cancelled],
            self::Paid => [], // Terminal state
            self::Cancelled => [], // Terminal state
        };
    }

    /**
     * Check if the invoice can transition to the given status.
     */
    public function canTransitionTo(self $newStatus): bool
    {
        return in_array($newStatus, $this->allowedTransitions(), true);
    }

    /**
     * Check if this is a terminal (final) state.
     */
    public function isTerminal(): bool
    {
        return in_array($this, [self::Paid, self::Cancelled], true);
    }

    /**
     * Check if the invoice is outstanding (unpaid and not cancelled).
     */
    public function isOutstanding(): bool
    {
        return in_array($this, [self::Draft, self::Sent, self::Overdue], true);
    }

    /**
     * Check if the invoice can be amended.
     */
    public function canBeAmended(): bool
    {
        return in_array($this, [self::Draft, self::Sent, self::Overdue], true);
    }

    /**
     * Check if a payment can be recorded against this invoice.
     */
    public function canRecordPayment(): bool
    {
        return in_array($this, [self::Sent, self::Overdue], true);
    }

    /**
     * Get a human-readable label for the status.
     */
    public function label(): string
    {
        return match ($this) {
            self::Draft => 'Draft',
            self::Sent => 'Sent',
            self::Paid => 'Paid',
            self::Overdue => 'Overdue',
            self::Cancelled => 'Cancelled',
        };
    }
}
