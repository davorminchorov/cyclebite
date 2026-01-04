<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Support\EventSourcing\Projector;
use Carbon\CarbonImmutable;
use EventSauce\EventSourcing\Message;
use Illuminate\Support\Facades\DB;

/**
 * Projector that builds the Invoice and Payment read models from events.
 */
class InvoiceProjector extends Projector
{
    /**
     * Get the projector name for checkpoint tracking.
     */
    public function projectorName(): string
    {
        return 'invoice_projector';
    }

    /**
     * Reset the projector by truncating the invoices and payments tables.
     */
    public function reset(): void
    {
        DB::table('payments')->truncate();
        DB::table('invoices')->truncate();
    }

    /**
     * Apply InvoiceGenerated event - create the invoice.
     */
    protected function applyInvoiceGenerated(InvoiceGenerated $event, Message $message): void
    {
        $generatedAt = CarbonImmutable::parse($event->generatedAt);

        Invoice::create([
            'id' => $event->invoiceId,
            'tenant_id' => $event->tenantId,
            'order_id' => $event->orderId,
            'customer_id' => $event->customerId,
            'invoice_number' => $event->invoiceNumber,
            'line_items' => $event->lineItems,
            'subtotal_cents' => $event->subtotalCents,
            'total_cents' => $event->totalCents,
            'currency' => $event->currency,
            'status' => InvoiceStatus::Draft->value,
            'due_date' => $event->dueDate,
            'paid_amount_cents' => 0,
            'sent_at' => null,
            'paid_at' => null,
            'cancelled_at' => null,
            'cancellation_reason' => null,
            'created_at' => $generatedAt,
            'updated_at' => $generatedAt,
        ]);
    }

    /**
     * Apply InvoiceSent event - update status and sent_at.
     */
    protected function applyInvoiceSent(InvoiceSent $event, Message $message): void
    {
        $invoice = Invoice::withoutGlobalScopes()->find($event->invoiceId);

        if ($invoice === null) {
            return;
        }

        $sentAt = CarbonImmutable::parse($event->sentAt);

        $invoice->update([
            'status' => InvoiceStatus::Sent->value,
            'sent_at' => $sentAt,
            'updated_at' => $sentAt,
        ]);
    }

    /**
     * Apply PaymentRecorded event - create payment and update invoice.
     */
    protected function applyPaymentRecorded(PaymentRecorded $event, Message $message): void
    {
        $invoice = Invoice::withoutGlobalScopes()->find($event->invoiceId);

        if ($invoice === null) {
            return;
        }

        $recordedAt = CarbonImmutable::parse($event->recordedAt);

        // Create the payment record
        Payment::create([
            'id' => $event->paymentId,
            'invoice_id' => $event->invoiceId,
            'amount_cents' => $event->amountCents,
            'currency' => $event->currency,
            'payment_method' => $event->paymentMethod,
            'reference_number' => $event->referenceNumber,
            'recorded_by' => $event->recordedBy,
            'notes' => $event->notes,
            'created_at' => $recordedAt,
            'updated_at' => $recordedAt,
        ]);

        // Update the invoice
        $newPaidAmount = $invoice->paid_amount_cents + $event->amountCents;
        $isPaid = $newPaidAmount >= $invoice->total_cents;

        $invoice->update([
            'paid_amount_cents' => $newPaidAmount,
            'status' => $isPaid ? InvoiceStatus::Paid->value : $invoice->status->value,
            'paid_at' => $isPaid ? $recordedAt : $invoice->paid_at,
            'updated_at' => $recordedAt,
        ]);
    }

    /**
     * Apply InvoiceMarkedOverdue event - update status.
     */
    protected function applyInvoiceMarkedOverdue(InvoiceMarkedOverdue $event, Message $message): void
    {
        $invoice = Invoice::withoutGlobalScopes()->find($event->invoiceId);

        if ($invoice === null) {
            return;
        }

        $markedAt = CarbonImmutable::parse($event->markedAt);

        $invoice->update([
            'status' => InvoiceStatus::Overdue->value,
            'updated_at' => $markedAt,
        ]);
    }

    /**
     * Apply InvoiceCancelled event - update status.
     */
    protected function applyInvoiceCancelled(InvoiceCancelled $event, Message $message): void
    {
        $invoice = Invoice::withoutGlobalScopes()->find($event->invoiceId);

        if ($invoice === null) {
            return;
        }

        $cancelledAt = CarbonImmutable::parse($event->cancelledAt);

        $invoice->update([
            'status' => InvoiceStatus::Cancelled->value,
            'cancelled_at' => $cancelledAt,
            'cancellation_reason' => $event->reason,
            'updated_at' => $cancelledAt,
        ]);
    }

    /**
     * Apply InvoiceAmended event - update line items and totals.
     */
    protected function applyInvoiceAmended(InvoiceAmended $event, Message $message): void
    {
        $invoice = Invoice::withoutGlobalScopes()->find($event->invoiceId);

        if ($invoice === null) {
            return;
        }

        $amendedAt = CarbonImmutable::parse($event->amendedAt);

        $invoice->update([
            'line_items' => $event->lineItems,
            'subtotal_cents' => $event->newSubtotalCents,
            'total_cents' => $event->newTotalCents,
            'updated_at' => $amendedAt,
        ]);
    }
}
