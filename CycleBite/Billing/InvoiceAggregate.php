<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Support\EventSourcing\AggregateRoot;
use Carbon\CarbonImmutable;

/**
 * Invoice aggregate root.
 *
 * Manages invoice lifecycle, payments, and amendments through event sourcing.
 */
class InvoiceAggregate extends AggregateRoot
{
    private string $tenantId = '';

    private string $orderId = '';

    private string $customerId = '';

    private string $invoiceNumber = '';

    /** @var array<array{id: string, recipe_id: string, description: string, quantity: int, unit_price_cents: int, line_total_cents: int}> */
    private array $lineItems = [];

    private int $subtotalCents = 0;

    private int $totalCents = 0;

    private string $currency = 'USD';

    private string $dueDate = '';

    private InvoiceStatus $status = InvoiceStatus::Draft;

    private int $paidAmountCents = 0;

    /** @var array<array{payment_id: string, amount_cents: int, payment_method: string, recorded_at: string}> */
    private array $payments = [];

    /**
     * Generate a new invoice for an order.
     *
     * @param  array<array{id: string, recipe_id: string, description: string, quantity: int, unit_price_cents: int, line_total_cents: int}>  $lineItems
     */
    public static function generate(
        InvoiceId $invoiceId,
        string $tenantId,
        string $orderId,
        string $customerId,
        string $invoiceNumber,
        array $lineItems,
        int $subtotalCents,
        int $totalCents,
        string $currency,
        string $dueDate,
    ): self {
        if (empty($lineItems)) {
            throw new \DomainException('Invoice must contain at least one line item.');
        }

        if ($totalCents <= 0) {
            throw new \DomainException('Invoice total must be greater than zero.');
        }

        $invoice = new self($invoiceId);

        $invoice->recordThat(new InvoiceGenerated(
            invoiceId: $invoiceId->toString(),
            tenantId: $tenantId,
            orderId: $orderId,
            customerId: $customerId,
            invoiceNumber: $invoiceNumber,
            lineItems: $lineItems,
            subtotalCents: $subtotalCents,
            totalCents: $totalCents,
            currency: $currency,
            dueDate: $dueDate,
            generatedAt: CarbonImmutable::now()->toIso8601String(),
        ));

        return $invoice;
    }

    /**
     * Send the invoice to the customer.
     */
    public function send(string $sentBy, ?string $recipientEmail = null): void
    {
        $this->assertCanTransitionTo(InvoiceStatus::Sent);

        $this->recordThat(new InvoiceSent(
            invoiceId: $this->aggregateRootId()->toString(),
            sentBy: $sentBy,
            sentAt: CarbonImmutable::now()->toIso8601String(),
            recipientEmail: $recipientEmail,
        ));
    }

    /**
     * Record a payment against the invoice.
     */
    public function recordPayment(
        string $paymentId,
        int $amountCents,
        string $paymentMethod,
        string $recordedBy,
        ?string $referenceNumber = null,
        ?string $notes = null,
    ): void {
        if (! $this->status->canRecordPayment()) {
            throw new \DomainException(sprintf(
                'Cannot record payment for invoice in %s status.',
                $this->status->value,
            ));
        }

        if ($amountCents <= 0) {
            throw new \DomainException('Payment amount must be greater than zero.');
        }

        $remainingBalance = $this->totalCents - $this->paidAmountCents;

        if ($amountCents > $remainingBalance) {
            throw new \DomainException(sprintf(
                'Payment amount (%d) exceeds remaining balance (%d).',
                $amountCents,
                $remainingBalance,
            ));
        }

        $this->recordThat(new PaymentRecorded(
            invoiceId: $this->aggregateRootId()->toString(),
            paymentId: $paymentId,
            amountCents: $amountCents,
            currency: $this->currency,
            paymentMethod: $paymentMethod,
            referenceNumber: $referenceNumber,
            recordedBy: $recordedBy,
            recordedAt: CarbonImmutable::now()->toIso8601String(),
            notes: $notes,
        ));
    }

    /**
     * Mark the invoice as overdue.
     */
    public function markOverdue(string $markedBy): void
    {
        $this->assertCanTransitionTo(InvoiceStatus::Overdue);

        $dueDate = CarbonImmutable::parse($this->dueDate);
        $now = CarbonImmutable::now();

        if ($now->lessThanOrEqualTo($dueDate)) {
            throw new \DomainException('Cannot mark invoice as overdue before the due date.');
        }

        $daysOverdue = $now->diffInDays($dueDate);

        $this->recordThat(new InvoiceMarkedOverdue(
            invoiceId: $this->aggregateRootId()->toString(),
            markedBy: $markedBy,
            markedAt: $now->toIso8601String(),
            daysOverdue: (int) $daysOverdue,
        ));
    }

    /**
     * Cancel the invoice.
     */
    public function cancel(string $cancelledBy, ?string $reason = null): void
    {
        $this->assertCanTransitionTo(InvoiceStatus::Cancelled);

        if ($this->paidAmountCents > 0) {
            throw new \DomainException('Cannot cancel invoice with recorded payments.');
        }

        $this->recordThat(new InvoiceCancelled(
            invoiceId: $this->aggregateRootId()->toString(),
            cancelledBy: $cancelledBy,
            cancelledAt: CarbonImmutable::now()->toIso8601String(),
            reason: $reason,
        ));
    }

    /**
     * Amend the invoice line items.
     *
     * @param  array<array{id: string, recipe_id: string, description: string, quantity: int, unit_price_cents: int, line_total_cents: int}>  $lineItems
     */
    public function amend(
        array $lineItems,
        int $subtotalCents,
        int $totalCents,
        string $amendedBy,
        ?string $reason = null,
    ): void {
        if (! $this->status->canBeAmended()) {
            throw new \DomainException(sprintf(
                'Cannot amend invoice in %s status.',
                $this->status->value,
            ));
        }

        if (empty($lineItems)) {
            throw new \DomainException('Invoice must contain at least one line item.');
        }

        if ($totalCents <= 0) {
            throw new \DomainException('Invoice total must be greater than zero.');
        }

        if ($totalCents < $this->paidAmountCents) {
            throw new \DomainException('New total cannot be less than the amount already paid.');
        }

        $this->recordThat(new InvoiceAmended(
            invoiceId: $this->aggregateRootId()->toString(),
            lineItems: $lineItems,
            previousSubtotalCents: $this->subtotalCents,
            newSubtotalCents: $subtotalCents,
            previousTotalCents: $this->totalCents,
            newTotalCents: $totalCents,
            amendedBy: $amendedBy,
            amendedAt: CarbonImmutable::now()->toIso8601String(),
            reason: $reason,
        ));
    }

    // Getters

    public function tenantId(): ?string
    {
        return $this->tenantId;
    }

    public function getOrderId(): string
    {
        return $this->orderId;
    }

    public function getCustomerId(): string
    {
        return $this->customerId;
    }

    public function getInvoiceNumber(): string
    {
        return $this->invoiceNumber;
    }

    /**
     * @return array<array{id: string, recipe_id: string, description: string, quantity: int, unit_price_cents: int, line_total_cents: int}>
     */
    public function getLineItems(): array
    {
        return $this->lineItems;
    }

    public function getSubtotalCents(): int
    {
        return $this->subtotalCents;
    }

    public function getTotalCents(): int
    {
        return $this->totalCents;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getDueDate(): string
    {
        return $this->dueDate;
    }

    public function getStatus(): InvoiceStatus
    {
        return $this->status;
    }

    public function getPaidAmountCents(): int
    {
        return $this->paidAmountCents;
    }

    public function getRemainingBalanceCents(): int
    {
        return $this->totalCents - $this->paidAmountCents;
    }

    /**
     * @return array<array{payment_id: string, amount_cents: int, payment_method: string, recorded_at: string}>
     */
    public function getPayments(): array
    {
        return $this->payments;
    }

    // Apply methods

    protected function applyInvoiceGenerated(InvoiceGenerated $event): void
    {
        $this->tenantId = $event->tenantId;
        $this->orderId = $event->orderId;
        $this->customerId = $event->customerId;
        $this->invoiceNumber = $event->invoiceNumber;
        $this->lineItems = $event->lineItems;
        $this->subtotalCents = $event->subtotalCents;
        $this->totalCents = $event->totalCents;
        $this->currency = $event->currency;
        $this->dueDate = $event->dueDate;
        $this->status = InvoiceStatus::Draft;
    }

    protected function applyInvoiceSent(InvoiceSent $event): void
    {
        $this->status = InvoiceStatus::Sent;
    }

    protected function applyPaymentRecorded(PaymentRecorded $event): void
    {
        $this->paidAmountCents += $event->amountCents;
        $this->payments[] = [
            'payment_id' => $event->paymentId,
            'amount_cents' => $event->amountCents,
            'payment_method' => $event->paymentMethod,
            'recorded_at' => $event->recordedAt,
        ];

        // Automatically mark as paid when fully paid
        if ($this->paidAmountCents >= $this->totalCents) {
            $this->status = InvoiceStatus::Paid;
        }
    }

    protected function applyInvoiceMarkedOverdue(InvoiceMarkedOverdue $event): void
    {
        $this->status = InvoiceStatus::Overdue;
    }

    protected function applyInvoiceCancelled(InvoiceCancelled $event): void
    {
        $this->status = InvoiceStatus::Cancelled;
    }

    protected function applyInvoiceAmended(InvoiceAmended $event): void
    {
        $this->lineItems = $event->lineItems;
        $this->subtotalCents = $event->newSubtotalCents;
        $this->totalCents = $event->newTotalCents;
    }

    // Assertions

    private function assertCanTransitionTo(InvoiceStatus $newStatus): void
    {
        if (! $this->status->canTransitionTo($newStatus)) {
            throw new \DomainException(sprintf(
                'Cannot transition invoice from %s to %s.',
                $this->status->value,
                $newStatus->value,
            ));
        }
    }
}
