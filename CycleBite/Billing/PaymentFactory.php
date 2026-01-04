<?php

declare(strict_types=1);

namespace CycleBite\Billing;

use App\Support\Identity\SnowflakeGenerator;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<Payment>
     */
    protected $model = Payment::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => app(SnowflakeGenerator::class)->generate(),
            'invoice_id' => Invoice::factory(),
            'amount_cents' => $this->faker->numberBetween(1000, 50000),
            'currency' => 'USD',
            'payment_method' => $this->faker->randomElement(['cash', 'check', 'bank_transfer', 'credit_card']),
            'reference_number' => $this->faker->optional()->numerify('REF-######'),
            'recorded_by' => (string) $this->faker->numberBetween(1, 1000),
            'notes' => $this->faker->optional()->sentence(),
        ];
    }

    /**
     * Set the payment method to cash.
     */
    public function cash(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'cash',
        ]);
    }

    /**
     * Set the payment method to check.
     */
    public function check(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'check',
            'reference_number' => 'CHK-' . $this->faker->numerify('######'),
        ]);
    }

    /**
     * Set the payment method to bank transfer.
     */
    public function bankTransfer(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'bank_transfer',
            'reference_number' => 'TRF-' . $this->faker->numerify('######'),
        ]);
    }

    /**
     * Set the payment method to credit card.
     */
    public function creditCard(): static
    {
        return $this->state(fn (array $attributes) => [
            'payment_method' => 'credit_card',
            'reference_number' => 'CC-' . $this->faker->numerify('####'),
        ]);
    }
}
