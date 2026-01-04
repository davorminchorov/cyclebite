<?php

declare(strict_types=1);

namespace CycleBite\Ordering;

use App\Support\Identity\SnowflakeGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for Order model.
 *
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    protected $model = Order::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $generator = app(SnowflakeGenerator::class);

        $subtotalCents = fake()->numberBetween(1000, 10000);
        $totalCents = $subtotalCents; // No tax in system

        return [
            'id' => $generator->generate(),
            'tenant_id' => $generator->generate(),
            'customer_id' => $generator->generate(),
            'cycle_menu_id' => null,
            'order_date' => fake()->dateTimeBetween('-1 week', '+1 week')->format('Y-m-d'),
            'status' => OrderStatus::Placed->value,
            'subtotal_cents' => $subtotalCents,
            'total_cents' => $totalCents,
            'notes' => fake()->optional()->sentence(),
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
        ];
    }

    /**
     * Set the order's tenant.
     */
    public function forTenant(string $tenantId): static
    {
        return $this->state(fn () => [
            'tenant_id' => $tenantId,
        ]);
    }

    /**
     * Set the order's customer.
     */
    public function forCustomer(string $customerId): static
    {
        return $this->state(fn () => [
            'customer_id' => $customerId,
        ]);
    }

    /**
     * Set the order's cycle menu.
     */
    public function forMenu(int $cycleMenuId): static
    {
        return $this->state(fn () => [
            'cycle_menu_id' => $cycleMenuId,
        ]);
    }

    /**
     * Set the order date.
     */
    public function forDate(string $date): static
    {
        return $this->state(fn () => [
            'order_date' => $date,
        ]);
    }

    /**
     * Set the order status.
     */
    public function withStatus(OrderStatus $status): static
    {
        $timestamps = [];

        // Set appropriate timestamps based on status
        if (in_array($status, [OrderStatus::Confirmed, OrderStatus::InPreparation, OrderStatus::Ready, OrderStatus::Delivered, OrderStatus::Completed])) {
            $timestamps['confirmed_at'] = now()->subHours(2);
        }

        if (in_array($status, [OrderStatus::InPreparation, OrderStatus::Ready, OrderStatus::Delivered, OrderStatus::Completed])) {
            $timestamps['preparation_started_at'] = now()->subHours(1);
        }

        if (in_array($status, [OrderStatus::Ready, OrderStatus::Delivered, OrderStatus::Completed])) {
            $timestamps['ready_at'] = now()->subMinutes(30);
        }

        if (in_array($status, [OrderStatus::Delivered, OrderStatus::Completed])) {
            $timestamps['delivered_at'] = now()->subMinutes(15);
        }

        if ($status === OrderStatus::Completed) {
            $timestamps['completed_at'] = now();
        }

        if ($status === OrderStatus::Cancelled) {
            $timestamps['cancelled_at'] = now();
            $timestamps['cancellation_reason'] = fake()->sentence();
        }

        return $this->state(fn () => array_merge([
            'status' => $status->value,
        ], $timestamps));
    }

    /**
     * Create a placed order.
     */
    public function placed(): static
    {
        return $this->withStatus(OrderStatus::Placed);
    }

    /**
     * Create a confirmed order.
     */
    public function confirmed(): static
    {
        return $this->withStatus(OrderStatus::Confirmed);
    }

    /**
     * Create an order in preparation.
     */
    public function inPreparation(): static
    {
        return $this->withStatus(OrderStatus::InPreparation);
    }

    /**
     * Create a ready order.
     */
    public function ready(): static
    {
        return $this->withStatus(OrderStatus::Ready);
    }

    /**
     * Create a delivered order.
     */
    public function delivered(): static
    {
        return $this->withStatus(OrderStatus::Delivered);
    }

    /**
     * Create a completed order.
     */
    public function completed(): static
    {
        return $this->withStatus(OrderStatus::Completed);
    }

    /**
     * Create a cancelled order.
     */
    public function cancelled(): static
    {
        return $this->withStatus(OrderStatus::Cancelled);
    }

    /**
     * Set order totals.
     */
    public function withTotals(int $subtotalCents, int $totalCents): static
    {
        return $this->state(fn () => [
            'subtotal_cents' => $subtotalCents,
            'total_cents' => $totalCents,
        ]);
    }

    /**
     * Add notes to the order.
     */
    public function withNotes(string $notes): static
    {
        return $this->state(fn () => [
            'notes' => $notes,
        ]);
    }

    /**
     * Add a pending modification request.
     */
    public function withPendingModification(string $request): static
    {
        return $this->state(fn () => [
            'change_request' => $request,
            'change_request_status' => ChangeRequestStatus::Pending->value,
        ]);
    }

    /**
     * Add an approved modification request.
     */
    public function withApprovedModification(string $request): static
    {
        return $this->state(fn () => [
            'change_request' => $request,
            'change_request_status' => ChangeRequestStatus::Approved->value,
        ]);
    }

    /**
     * Add a rejected modification request.
     */
    public function withRejectedModification(string $request): static
    {
        return $this->state(fn () => [
            'change_request' => $request,
            'change_request_status' => ChangeRequestStatus::Rejected->value,
        ]);
    }
}
