<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Support\Identity\SnowflakeGenerator;
use CycleBite\CustomerManagement\Customer;
use CycleBite\Ordering\Order;
use CycleBite\Tenant\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Invoice>
     */
    protected $model = Invoice::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotalCents = $this->faker->numberBetween(1000, 50000);
        $totalCents = $subtotalCents; // No tax in this system

        return [
            'id' => app(SnowflakeGenerator::class)->generate(),
            'tenant_id' => Tenant::factory(),
            'order_id' => Order::factory(),
            'customer_id' => Customer::factory(),
            'invoice_number' => 'INV-' . $this->faker->unique()->numerify('######'),
            'line_items' => [
                [
                    'id' => app(SnowflakeGenerator::class)->generate(),
                    'recipe_id' => app(SnowflakeGenerator::class)->generate(),
                    'description' => $this->faker->sentence(3),
                    'quantity' => $this->faker->numberBetween(1, 5),
                    'unit_price_cents' => $this->faker->numberBetween(500, 2000),
                    'line_total_cents' => $subtotalCents,
                ],
            ],
            'subtotal_cents' => $subtotalCents,
            'total_cents' => $totalCents,
            'currency' => 'USD',
            'status' => InvoiceStatus::Draft,
            'due_date' => $this->faker->dateTimeBetween('now', '+30 days')->format('Y-m-d'),
            'paid_amount_cents' => 0,
            'sent_at' => null,
            'paid_at' => null,
            'cancelled_at' => null,
            'cancellation_reason' => null,
        ];
    }

    /**
     * Indicate that the invoice is sent.
     */
    public function sent(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => InvoiceStatus::Sent,
            'sent_at' => now(),
        ]);
    }

    /**
     * Indicate that the invoice is paid.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => InvoiceStatus::Paid,
            'sent_at' => now()->subDays(7),
            'paid_at' => now(),
            'paid_amount_cents' => $attributes['total_cents'],
        ]);
    }

    /**
     * Indicate that the invoice is overdue.
     */
    public function overdue(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => InvoiceStatus::Overdue,
            'sent_at' => now()->subDays(45),
            'due_date' => now()->subDays(15)->format('Y-m-d'),
        ]);
    }

    /**
     * Indicate that the invoice is cancelled.
     */
    public function cancelled(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => InvoiceStatus::Cancelled,
            'cancelled_at' => now(),
            'cancellation_reason' => 'Order was cancelled',
        ]);
    }

    /**
     * Indicate that the invoice is partially paid.
     */
    public function partiallyPaid(int $paidAmountCents = null): static
    {
        return $this->state(function (array $attributes) use ($paidAmountCents) {
            $paid = $paidAmountCents ?? (int) ($attributes['total_cents'] / 2);

            return [
                'status' => InvoiceStatus::Sent,
                'sent_at' => now()->subDays(7),
                'paid_amount_cents' => $paid,
            ];
        });
    }
}
