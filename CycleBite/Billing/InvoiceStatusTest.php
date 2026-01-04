<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use PHPUnit\Framework\TestCase;

/**
 * Unit tests for InvoiceStatus enum.
 */
class InvoiceStatusTest extends TestCase
{
    /**
     * Test draft can transition to sent.
     */
    public function testDraftCanTransitionToSent(): void
    {
        $this->assertTrue(InvoiceStatus::Draft->canTransitionTo(InvoiceStatus::Sent));
    }

    /**
     * Test draft can transition to cancelled.
     */
    public function testDraftCanTransitionToCancelled(): void
    {
        $this->assertTrue(InvoiceStatus::Draft->canTransitionTo(InvoiceStatus::Cancelled));
    }

    /**
     * Test draft cannot transition to paid directly.
     */
    public function testDraftCannotTransitionToPaid(): void
    {
        $this->assertFalse(InvoiceStatus::Draft->canTransitionTo(InvoiceStatus::Paid));
    }

    /**
     * Test sent can transition to paid.
     */
    public function testSentCanTransitionToPaid(): void
    {
        $this->assertTrue(InvoiceStatus::Sent->canTransitionTo(InvoiceStatus::Paid));
    }

    /**
     * Test sent can transition to overdue.
     */
    public function testSentCanTransitionToOverdue(): void
    {
        $this->assertTrue(InvoiceStatus::Sent->canTransitionTo(InvoiceStatus::Overdue));
    }

    /**
     * Test sent can transition to cancelled.
     */
    public function testSentCanTransitionToCancelled(): void
    {
        $this->assertTrue(InvoiceStatus::Sent->canTransitionTo(InvoiceStatus::Cancelled));
    }

    /**
     * Test overdue can transition to paid.
     */
    public function testOverdueCanTransitionToPaid(): void
    {
        $this->assertTrue(InvoiceStatus::Overdue->canTransitionTo(InvoiceStatus::Paid));
    }

    /**
     * Test overdue can transition to cancelled.
     */
    public function testOverdueCanTransitionToCancelled(): void
    {
        $this->assertTrue(InvoiceStatus::Overdue->canTransitionTo(InvoiceStatus::Cancelled));
    }

    /**
     * Test paid is terminal status.
     */
    public function testPaidIsTerminal(): void
    {
        $this->assertTrue(InvoiceStatus::Paid->isTerminal());
        $this->assertEmpty(InvoiceStatus::Paid->allowedTransitions());
    }

    /**
     * Test cancelled is terminal status.
     */
    public function testCancelledIsTerminal(): void
    {
        $this->assertTrue(InvoiceStatus::Cancelled->isTerminal());
        $this->assertEmpty(InvoiceStatus::Cancelled->allowedTransitions());
    }

    /**
     * Test outstanding status check.
     */
    public function testIsOutstanding(): void
    {
        $this->assertTrue(InvoiceStatus::Draft->isOutstanding());
        $this->assertTrue(InvoiceStatus::Sent->isOutstanding());
        $this->assertTrue(InvoiceStatus::Overdue->isOutstanding());
        $this->assertFalse(InvoiceStatus::Paid->isOutstanding());
        $this->assertFalse(InvoiceStatus::Cancelled->isOutstanding());
    }

    /**
     * Test can be amended check.
     */
    public function testCanBeAmended(): void
    {
        $this->assertTrue(InvoiceStatus::Draft->canBeAmended());
        $this->assertTrue(InvoiceStatus::Sent->canBeAmended());
        $this->assertTrue(InvoiceStatus::Overdue->canBeAmended());
        $this->assertFalse(InvoiceStatus::Paid->canBeAmended());
        $this->assertFalse(InvoiceStatus::Cancelled->canBeAmended());
    }

    /**
     * Test can record payment check.
     */
    public function testCanRecordPayment(): void
    {
        $this->assertFalse(InvoiceStatus::Draft->canRecordPayment());
        $this->assertTrue(InvoiceStatus::Sent->canRecordPayment());
        $this->assertTrue(InvoiceStatus::Overdue->canRecordPayment());
        $this->assertFalse(InvoiceStatus::Paid->canRecordPayment());
        $this->assertFalse(InvoiceStatus::Cancelled->canRecordPayment());
    }

    /**
     * Test labels are correct.
     */
    public function testLabels(): void
    {
        $this->assertEquals('Draft', InvoiceStatus::Draft->label());
        $this->assertEquals('Sent', InvoiceStatus::Sent->label());
        $this->assertEquals('Paid', InvoiceStatus::Paid->label());
        $this->assertEquals('Overdue', InvoiceStatus::Overdue->label());
        $this->assertEquals('Cancelled', InvoiceStatus::Cancelled->label());
    }
}
