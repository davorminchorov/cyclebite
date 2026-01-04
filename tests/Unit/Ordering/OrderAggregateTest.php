<?php

declare(strict_types=1);

namespace Tests\Unit\Ordering;

use CycleBite\Ordering\ChangeRequestStatus;
use CycleBite\Ordering\OrderAggregate;
use CycleBite\Ordering\OrderCancelled;
use CycleBite\Ordering\OrderCompleted;
use CycleBite\Ordering\OrderConfirmed;
use CycleBite\Ordering\OrderDelivered;
use CycleBite\Ordering\OrderId;
use CycleBite\Ordering\OrderMarkedReady;
use CycleBite\Ordering\OrderModificationApproved;
use CycleBite\Ordering\OrderModificationRejected;
use CycleBite\Ordering\OrderModificationRequested;
use CycleBite\Ordering\OrderPlaced;
use CycleBite\Ordering\OrderStatus;
use CycleBite\Ordering\PreparationStarted;
use DomainException;
use EventSauce\EventSourcing\Message;
use PHPUnit\Framework\TestCase;

class OrderAggregateTest extends TestCase
{
    private function createOrderId(): OrderId
    {
        return OrderId::fromString('order-123');
    }

    /**
     * Extract event payloads from Message objects.
     *
     * @param array<Message> $messages
     * @return array<object>
     */
    private function extractEvents(array $messages): array
    {
        return array_map(fn (Message $msg) => $msg->payload(), $messages);
    }

    private function sampleItems(): array
    {
        return [
            [
                'id' => 'item-1',
                'recipe_id' => 'recipe-1',
                'meal_period_id' => 'period-1',
                'quantity' => 2,
                'unit_price_cents' => 1000,
                'modifiers' => null,
                'modifier_adjustments_cents' => 0,
                'line_total_cents' => 2000,
            ],
        ];
    }

    private function placeOrder(?OrderId $orderId = null): OrderAggregate
    {
        return OrderAggregate::place(
            orderId: $orderId ?? $this->createOrderId(),
            tenantId: 'tenant-1',
            customerId: 'customer-1',
            cycleMenuId: 'menu-1',
            orderDate: '2026-01-04',
            items: $this->sampleItems(),
            subtotalCents: 2000,
            totalCents: 2000,
            notes: 'Test order',
        );
    }

    // Place Order Tests

    public function test_place_creates_order_with_placed_status(): void
    {
        $order = $this->placeOrder();

        $this->assertEquals(OrderStatus::Placed, $order->getStatus());
        $this->assertEquals('tenant-1', $order->tenantId());
        $this->assertEquals('customer-1', $order->getCustomerId());
        $this->assertEquals('menu-1', $order->getCycleMenuId());
        $this->assertEquals('2026-01-04', $order->getOrderDate());
        $this->assertCount(1, $order->getItems());
        $this->assertEquals(2000, $order->getSubtotalCents());
        $this->assertEquals(2000, $order->getTotalCents());
        $this->assertEquals('Test order', $order->getNotes());
    }

    public function test_place_records_order_placed_event(): void
    {
        $order = $this->placeOrder();

        $events = $this->extractEvents($order->releaseEvents());
        $this->assertCount(1, $events);
        $this->assertInstanceOf(OrderPlaced::class, $events[0]);
    }

    public function test_place_fails_with_empty_items(): void
    {
        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Order must contain at least one item.');

        OrderAggregate::place(
            orderId: $this->createOrderId(),
            tenantId: 'tenant-1',
            customerId: 'customer-1',
            cycleMenuId: null,
            orderDate: '2026-01-04',
            items: [],
            subtotalCents: 0,
            totalCents: 0,
        );
    }

    // Confirm Order Tests

    public function test_confirm_transitions_from_placed_to_confirmed(): void
    {
        $order = $this->placeOrder();
        $order->releaseEvents(); // Clear placement event

        $order->confirm('staff-1');

        $this->assertEquals(OrderStatus::Confirmed, $order->getStatus());
    }

    public function test_confirm_records_order_confirmed_event(): void
    {
        $order = $this->placeOrder();
        $order->releaseEvents();

        $order->confirm('staff-1');

        $events = $this->extractEvents($order->releaseEvents());
        $this->assertCount(1, $events);
        $this->assertInstanceOf(OrderConfirmed::class, $events[0]);
        $this->assertEquals('staff-1', $events[0]->confirmedBy);
    }

    public function test_confirm_fails_when_not_in_placed_status(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->releaseEvents();

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Cannot transition order from confirmed to confirmed.');

        $order->confirm('staff-1');
    }

    // Start Preparation Tests

    public function test_start_preparation_transitions_from_confirmed(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->releaseEvents();

        $order->startPreparation('chef-1');

        $this->assertEquals(OrderStatus::InPreparation, $order->getStatus());
    }

    public function test_start_preparation_records_event(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->releaseEvents();

        $order->startPreparation('chef-1');

        $events = $this->extractEvents($order->releaseEvents());
        $this->assertCount(1, $events);
        $this->assertInstanceOf(PreparationStarted::class, $events[0]);
        $this->assertEquals('chef-1', $events[0]->startedBy);
    }

    public function test_start_preparation_fails_when_not_confirmed(): void
    {
        $order = $this->placeOrder();

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Cannot transition order from placed to in_preparation.');

        $order->startPreparation('chef-1');
    }

    // Mark Ready Tests

    public function test_mark_ready_transitions_from_in_preparation(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->releaseEvents();

        $order->markReady('chef-1');

        $this->assertEquals(OrderStatus::Ready, $order->getStatus());
    }

    public function test_mark_ready_records_event(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->releaseEvents();

        $order->markReady('chef-1');

        $events = $this->extractEvents($order->releaseEvents());
        $this->assertCount(1, $events);
        $this->assertInstanceOf(OrderMarkedReady::class, $events[0]);
    }

    public function test_mark_ready_fails_when_not_in_preparation(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Cannot transition order from confirmed to ready.');

        $order->markReady('chef-1');
    }

    // Mark Delivered Tests

    public function test_mark_delivered_transitions_from_ready(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->markReady('chef-1');
        $order->releaseEvents();

        $order->markDelivered('delivery-1');

        $this->assertEquals(OrderStatus::Delivered, $order->getStatus());
    }

    public function test_mark_delivered_records_event(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->markReady('chef-1');
        $order->releaseEvents();

        $order->markDelivered('delivery-1');

        $events = $this->extractEvents($order->releaseEvents());
        $this->assertCount(1, $events);
        $this->assertInstanceOf(OrderDelivered::class, $events[0]);
        $this->assertEquals('delivery-1', $events[0]->deliveredBy);
    }

    public function test_mark_delivered_fails_when_not_ready(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Cannot transition order from in_preparation to delivered.');

        $order->markDelivered('delivery-1');
    }

    // Complete Order Tests

    public function test_complete_transitions_from_delivered(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->markReady('chef-1');
        $order->markDelivered('delivery-1');
        $order->releaseEvents();

        $order->complete('staff-1');

        $this->assertEquals(OrderStatus::Completed, $order->getStatus());
    }

    public function test_complete_records_event(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->markReady('chef-1');
        $order->markDelivered('delivery-1');
        $order->releaseEvents();

        $order->complete('staff-1');

        $events = $this->extractEvents($order->releaseEvents());
        $this->assertCount(1, $events);
        $this->assertInstanceOf(OrderCompleted::class, $events[0]);
    }

    public function test_complete_fails_when_not_delivered(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->markReady('chef-1');

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Cannot transition order from ready to completed.');

        $order->complete('staff-1');
    }

    // Cancel Order Tests

    public function test_cancel_from_placed_status(): void
    {
        $order = $this->placeOrder();
        $order->releaseEvents();

        $order->cancel('staff-1', 'Customer requested');

        $this->assertEquals(OrderStatus::Cancelled, $order->getStatus());
    }

    public function test_cancel_from_confirmed_status(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->releaseEvents();

        $order->cancel('staff-1', 'Out of stock');

        $this->assertEquals(OrderStatus::Cancelled, $order->getStatus());
    }

    public function test_cancel_from_in_preparation_status(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->releaseEvents();

        $order->cancel('staff-1', 'Kitchen fire');

        $this->assertEquals(OrderStatus::Cancelled, $order->getStatus());
    }

    public function test_cancel_records_event(): void
    {
        $order = $this->placeOrder();
        $order->releaseEvents();

        $order->cancel('staff-1', 'Customer requested');

        $events = $this->extractEvents($order->releaseEvents());
        $this->assertCount(1, $events);
        $this->assertInstanceOf(OrderCancelled::class, $events[0]);
        $this->assertEquals('staff-1', $events[0]->cancelledBy);
        $this->assertEquals('Customer requested', $events[0]->reason);
    }

    public function test_cancel_from_ready_status(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->markReady('chef-1');
        $order->releaseEvents();

        $order->cancel('staff-1', 'Customer no-show');

        $this->assertEquals(OrderStatus::Cancelled, $order->getStatus());
    }

    public function test_cancel_from_delivered_status(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->markReady('chef-1');
        $order->markDelivered('delivery-1');
        $order->releaseEvents();

        $order->cancel('staff-1', 'Issue with delivery');

        $this->assertEquals(OrderStatus::Cancelled, $order->getStatus());
    }

    public function test_cancel_fails_when_completed(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->markReady('chef-1');
        $order->markDelivered('delivery-1');
        $order->complete('staff-1');

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Cannot cancel order in completed status.');

        $order->cancel('staff-1', 'Cannot cancel');
    }

    // Modification Request Tests

    public function test_request_modification_on_placed_order(): void
    {
        $order = $this->placeOrder();
        $order->releaseEvents();

        $order->requestModification('customer-1', 'Add extra sauce');

        $this->assertEquals('Add extra sauce', $order->getChangeRequest());
        $this->assertEquals(ChangeRequestStatus::Pending, $order->getChangeRequestStatus());
    }

    public function test_request_modification_on_confirmed_order(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->releaseEvents();

        $order->requestModification('customer-1', 'No onions');

        $this->assertEquals('No onions', $order->getChangeRequest());
        $this->assertEquals(ChangeRequestStatus::Pending, $order->getChangeRequestStatus());
    }

    public function test_request_modification_records_event(): void
    {
        $order = $this->placeOrder();
        $order->releaseEvents();

        $order->requestModification('customer-1', 'Extra large portion');

        $events = $this->extractEvents($order->releaseEvents());
        $this->assertCount(1, $events);
        $this->assertInstanceOf(OrderModificationRequested::class, $events[0]);
        $this->assertEquals('customer-1', $events[0]->requestedBy);
        $this->assertEquals('Extra large portion', $events[0]->changeRequest);
    }

    public function test_request_modification_fails_when_already_pending(): void
    {
        $order = $this->placeOrder();
        $order->requestModification('customer-1', 'First request');

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('A modification request is already pending.');

        $order->requestModification('customer-1', 'Second request');
    }

    public function test_request_modification_fails_on_non_modifiable_status(): void
    {
        $order = $this->placeOrder();
        $order->confirm('staff-1');
        $order->startPreparation('chef-1');
        $order->markReady('chef-1');

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('Cannot modify order in ready status.');

        $order->requestModification('customer-1', 'Too late');
    }

    // Approve Modification Tests

    public function test_approve_modification(): void
    {
        $order = $this->placeOrder();
        $order->requestModification('customer-1', 'Extra sauce');
        $order->releaseEvents();

        $order->approveModification('staff-1');

        $this->assertEquals(ChangeRequestStatus::Approved, $order->getChangeRequestStatus());
    }

    public function test_approve_modification_records_event(): void
    {
        $order = $this->placeOrder();
        $order->requestModification('customer-1', 'Extra sauce');
        $order->releaseEvents();

        $order->approveModification('staff-1');

        $events = $this->extractEvents($order->releaseEvents());
        $this->assertCount(1, $events);
        $this->assertInstanceOf(OrderModificationApproved::class, $events[0]);
        $this->assertEquals('staff-1', $events[0]->approvedBy);
    }

    public function test_approve_modification_fails_without_pending_request(): void
    {
        $order = $this->placeOrder();

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('No pending modification request.');

        $order->approveModification('staff-1');
    }

    // Reject Modification Tests

    public function test_reject_modification(): void
    {
        $order = $this->placeOrder();
        $order->requestModification('customer-1', 'Extra sauce');
        $order->releaseEvents();

        $order->rejectModification('staff-1', 'Cannot accommodate');

        $this->assertEquals(ChangeRequestStatus::Rejected, $order->getChangeRequestStatus());
    }

    public function test_reject_modification_records_event(): void
    {
        $order = $this->placeOrder();
        $order->requestModification('customer-1', 'Extra sauce');
        $order->releaseEvents();

        $order->rejectModification('staff-1', 'Cannot accommodate');

        $events = $this->extractEvents($order->releaseEvents());
        $this->assertCount(1, $events);
        $this->assertInstanceOf(OrderModificationRejected::class, $events[0]);
        $this->assertEquals('staff-1', $events[0]->rejectedBy);
        $this->assertEquals('Cannot accommodate', $events[0]->reason);
    }

    public function test_reject_modification_fails_without_pending_request(): void
    {
        $order = $this->placeOrder();

        $this->expectException(DomainException::class);
        $this->expectExceptionMessage('No pending modification request.');

        $order->rejectModification('staff-1', 'No pending request');
    }

    // Full Lifecycle Tests

    public function test_full_order_lifecycle_happy_path(): void
    {
        $order = $this->placeOrder();
        $this->assertEquals(OrderStatus::Placed, $order->getStatus());

        $order->confirm('staff-1');
        $this->assertEquals(OrderStatus::Confirmed, $order->getStatus());

        $order->startPreparation('chef-1');
        $this->assertEquals(OrderStatus::InPreparation, $order->getStatus());

        $order->markReady('chef-1');
        $this->assertEquals(OrderStatus::Ready, $order->getStatus());

        $order->markDelivered('delivery-1');
        $this->assertEquals(OrderStatus::Delivered, $order->getStatus());

        $order->complete('staff-1');
        $this->assertEquals(OrderStatus::Completed, $order->getStatus());

        // Verify all events were recorded
        $events = $this->extractEvents($order->releaseEvents());
        $this->assertCount(6, $events);
        $this->assertInstanceOf(OrderPlaced::class, $events[0]);
        $this->assertInstanceOf(OrderConfirmed::class, $events[1]);
        $this->assertInstanceOf(PreparationStarted::class, $events[2]);
        $this->assertInstanceOf(OrderMarkedReady::class, $events[3]);
        $this->assertInstanceOf(OrderDelivered::class, $events[4]);
        $this->assertInstanceOf(OrderCompleted::class, $events[5]);
    }

    public function test_order_with_modification_request_lifecycle(): void
    {
        $order = $this->placeOrder();
        $order->requestModification('customer-1', 'Extra sauce');
        $this->assertEquals(ChangeRequestStatus::Pending, $order->getChangeRequestStatus());

        $order->approveModification('staff-1');
        $this->assertEquals(ChangeRequestStatus::Approved, $order->getChangeRequestStatus());

        // Can still continue with order fulfillment
        $order->confirm('staff-1');
        $this->assertEquals(OrderStatus::Confirmed, $order->getStatus());
    }

    public function test_new_modification_request_after_rejection(): void
    {
        $order = $this->placeOrder();
        $order->requestModification('customer-1', 'First request');
        $order->rejectModification('staff-1', 'Cannot accommodate');

        // Should be able to request again after rejection
        $order->requestModification('customer-1', 'Second request');
        $this->assertEquals('Second request', $order->getChangeRequest());
        $this->assertEquals(ChangeRequestStatus::Pending, $order->getChangeRequestStatus());
    }

    public function test_new_modification_request_after_approval(): void
    {
        $order = $this->placeOrder();
        $order->requestModification('customer-1', 'First request');
        $order->approveModification('staff-1');

        // Should be able to request again after approval
        $order->requestModification('customer-1', 'Second request');
        $this->assertEquals('Second request', $order->getChangeRequest());
        $this->assertEquals(ChangeRequestStatus::Pending, $order->getChangeRequestStatus());
    }
}
