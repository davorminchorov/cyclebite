<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use PHPUnit\Framework\TestCase;

/**
 * Unit tests for InvoiceAggregate.
 */
class InvoiceAggregateTest extends TestCase
{
    /**
     * Test generating an invoice.
     */
    public function testGenerateInvoice(): void
    {
        $invoiceId = InvoiceId::create();
        $lineItems = [
            [
                'id' => 'item-1',
                'recipe_id' => 'recipe-1',
                'description' => 'Chicken Salad',
                'quantity' => 2,
                'unit_price_cents' => 1500,
                'line_total_cents' => 3000,
            ],
        ];

        $invoice = InvoiceAggregate::generate(
            invoiceId: $invoiceId,
            tenantId: 'tenant-1',
            orderId: 'order-1',
            customerId: 'customer-1',
            invoiceNumber: 'INV-202601-0001',
            lineItems: $lineItems,
            subtotalCents: 3000,
            totalCents: 3000,
            currency: 'USD',
            dueDate: '2026-02-04',
        );

        $this->assertEquals($invoiceId->toString(), $invoice->aggregateRootId()->toString());
        $this->assertEquals('tenant-1', $invoice->tenantId());
        $this->assertEquals('order-1', $invoice->getOrderId());
        $this->assertEquals('customer-1', $invoice->getCustomerId());
        $this->assertEquals('INV-202601-0001', $invoice->getInvoiceNumber());
        $this->assertEquals(InvoiceStatus::Draft, $invoice->getStatus());
        $this->assertEquals(3000, $invoice->getTotalCents());
        $this->assertEquals(0, $invoice->getPaidAmountCents());
    }

    /**
     * Test generating an invoice fails with empty line items.
     */
    public function testGenerateInvoiceFailsWithEmptyLineItems(): void
    {
        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Invoice must contain at least one line item.');

        InvoiceAggregate::generate(
            invoiceId: InvoiceId::create(),
            tenantId: 'tenant-1',
            orderId: 'order-1',
            customerId: 'customer-1',
            invoiceNumber: 'INV-202601-0001',
            lineItems: [],
            subtotalCents: 0,
            totalCents: 0,
            currency: 'USD',
            dueDate: '2026-02-04',
        );
    }

    /**
     * Test generating an invoice fails with zero total.
     */
    public function testGenerateInvoiceFailsWithZeroTotal(): void
    {
        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Invoice total must be greater than zero.');

        $lineItems = [
            [
                'id' => 'item-1',
                'recipe_id' => 'recipe-1',
                'description' => 'Free Item',
                'quantity' => 1,
                'unit_price_cents' => 0,
                'line_total_cents' => 0,
            ],
        ];

        InvoiceAggregate::generate(
            invoiceId: InvoiceId::create(),
            tenantId: 'tenant-1',
            orderId: 'order-1',
            customerId: 'customer-1',
            invoiceNumber: 'INV-202601-0001',
            lineItems: $lineItems,
            subtotalCents: 0,
            totalCents: 0,
            currency: 'USD',
            dueDate: '2026-02-04',
        );
    }

    /**
     * Test sending an invoice.
     */
    public function testSendInvoice(): void
    {
        $invoice = $this->createInvoice();

        $invoice->send('user-1', 'test@example.com');

        $this->assertEquals(InvoiceStatus::Sent, $invoice->getStatus());
    }

    /**
     * Test sending an invoice that is already paid fails.
     */
    public function testSendInvoiceFailsWhenAlreadyPaid(): void
    {
        $invoice = $this->createInvoice();
        $invoice->send('user-1');

        // Pay the full amount
        $invoice->recordPayment(
            paymentId: PaymentId::create()->toString(),
            amountCents: 3000,
            paymentMethod: 'cash',
            recordedBy: 'user-1',
        );

        $this->assertEquals(InvoiceStatus::Paid, $invoice->getStatus());

        // Try to send again should fail
        $this->expectException(\DomainException::class);
        $invoice->send('user-1');
    }

    /**
     * Test recording a payment.
     */
    public function testRecordPayment(): void
    {
        $invoice = $this->createInvoice();
        $invoice->send('user-1');

        $invoice->recordPayment(
            paymentId: 'payment-1',
            amountCents: 1000,
            paymentMethod: 'cash',
            recordedBy: 'user-1',
        );

        $this->assertEquals(1000, $invoice->getPaidAmountCents());
        $this->assertEquals(2000, $invoice->getRemainingBalanceCents());
        $this->assertEquals(InvoiceStatus::Sent, $invoice->getStatus());
    }

    /**
     * Test full payment marks invoice as paid.
     */
    public function testFullPaymentMarksInvoiceAsPaid(): void
    {
        $invoice = $this->createInvoice();
        $invoice->send('user-1');

        $invoice->recordPayment(
            paymentId: 'payment-1',
            amountCents: 3000,
            paymentMethod: 'cash',
            recordedBy: 'user-1',
        );

        $this->assertEquals(3000, $invoice->getPaidAmountCents());
        $this->assertEquals(0, $invoice->getRemainingBalanceCents());
        $this->assertEquals(InvoiceStatus::Paid, $invoice->getStatus());
    }

    /**
     * Test recording payment fails when exceeding balance.
     */
    public function testRecordPaymentFailsWhenExceedingBalance(): void
    {
        $invoice = $this->createInvoice();
        $invoice->send('user-1');

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('exceeds remaining balance');

        $invoice->recordPayment(
            paymentId: 'payment-1',
            amountCents: 5000,
            paymentMethod: 'cash',
            recordedBy: 'user-1',
        );
    }

    /**
     * Test recording payment on draft invoice fails.
     */
    public function testRecordPaymentFailsOnDraftInvoice(): void
    {
        $invoice = $this->createInvoice();

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Cannot record payment for invoice in draft status.');

        $invoice->recordPayment(
            paymentId: 'payment-1',
            amountCents: 1000,
            paymentMethod: 'cash',
            recordedBy: 'user-1',
        );
    }

    /**
     * Test cancelling an invoice.
     */
    public function testCancelInvoice(): void
    {
        $invoice = $this->createInvoice();

        $invoice->cancel('user-1', 'Order was cancelled');

        $this->assertEquals(InvoiceStatus::Cancelled, $invoice->getStatus());
    }

    /**
     * Test cancelling invoice with payments fails.
     */
    public function testCancelInvoiceWithPaymentsFails(): void
    {
        $invoice = $this->createInvoice();
        $invoice->send('user-1');
        $invoice->recordPayment(
            paymentId: 'payment-1',
            amountCents: 1000,
            paymentMethod: 'cash',
            recordedBy: 'user-1',
        );

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Cannot cancel invoice with recorded payments.');

        $invoice->cancel('user-1', 'Want to cancel');
    }

    /**
     * Test amending an invoice.
     */
    public function testAmendInvoice(): void
    {
        $invoice = $this->createInvoice();

        $newLineItems = [
            [
                'id' => 'item-1',
                'recipe_id' => 'recipe-1',
                'description' => 'Updated Item',
                'quantity' => 3,
                'unit_price_cents' => 1500,
                'line_total_cents' => 4500,
            ],
        ];

        $invoice->amend(
            lineItems: $newLineItems,
            subtotalCents: 4500,
            totalCents: 4500,
            amendedBy: 'user-1',
            reason: 'Quantity adjustment',
        );

        $this->assertEquals(4500, $invoice->getTotalCents());
        $this->assertCount(1, $invoice->getLineItems());
    }

    /**
     * Test amending paid invoice fails.
     */
    public function testAmendPaidInvoiceFails(): void
    {
        $invoice = $this->createInvoice();
        $invoice->send('user-1');
        $invoice->recordPayment(
            paymentId: 'payment-1',
            amountCents: 3000,
            paymentMethod: 'cash',
            recordedBy: 'user-1',
        );

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Cannot amend invoice in paid status.');

        $invoice->amend(
            lineItems: $invoice->getLineItems(),
            subtotalCents: 2000,
            totalCents: 2000,
            amendedBy: 'user-1',
        );
    }

    /**
     * Test amending below paid amount fails.
     */
    public function testAmendBelowPaidAmountFails(): void
    {
        $invoice = $this->createInvoice();
        $invoice->send('user-1');
        $invoice->recordPayment(
            paymentId: 'payment-1',
            amountCents: 2000,
            paymentMethod: 'cash',
            recordedBy: 'user-1',
        );

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('New total cannot be less than the amount already paid.');

        $newLineItems = [
            [
                'id' => 'item-1',
                'recipe_id' => 'recipe-1',
                'description' => 'Reduced Item',
                'quantity' => 1,
                'unit_price_cents' => 1000,
                'line_total_cents' => 1000,
            ],
        ];

        $invoice->amend(
            lineItems: $newLineItems,
            subtotalCents: 1000,
            totalCents: 1000,
            amendedBy: 'user-1',
        );
    }

    /**
     * Helper to create a test invoice.
     */
    private function createInvoice(): InvoiceAggregate
    {
        $lineItems = [
            [
                'id' => 'item-1',
                'recipe_id' => 'recipe-1',
                'description' => 'Chicken Salad',
                'quantity' => 2,
                'unit_price_cents' => 1500,
                'line_total_cents' => 3000,
            ],
        ];

        return InvoiceAggregate::generate(
            invoiceId: InvoiceId::create(),
            tenantId: 'tenant-1',
            orderId: 'order-1',
            customerId: 'customer-1',
            invoiceNumber: 'INV-202601-0001',
            lineItems: $lineItems,
            subtotalCents: 3000,
            totalCents: 3000,
            currency: 'USD',
            dueDate: '2026-02-04',
        );
    }
}
