<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Models\User;
use App\Support\Identity\SnowflakeGenerator;
use CycleBite\Tenant\Tenant;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Factory for creating CycleMenu instances in tests and seeders.
 *
 * @extends Factory<CycleMenu>
 */
class CycleMenuFactory extends Factory
{
    /**
     * The name of the factory's corresponding model.
     *
     * @var class-string<CycleMenu>
     */
    protected $model = CycleMenu::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => app(SnowflakeGenerator::class)->generate(),
            'tenant_id' => Tenant::factory(),
            'name' => fake()->randomElement([
                'Weekly Lunch Menu',
                'Monthly Dinner Menu',
                'Corporate Catering Menu',
                'School Lunch Program',
                'Senior Care Menu',
                'Hospital Patient Menu',
                'Summer Camp Menu',
                'Wellness Program Menu',
            ]),
            'description' => fake()->optional(0.7)->paragraph(),
            'cycle_length_days' => fake()->randomElement([7, 14, 21, 28]),
            'status' => MenuStatus::Draft->value,
            'starts_on' => null,
            'pause_behavior' => PauseBehavior::Skip->value,
            'created_by' => User::factory(),
            'approved_by' => null,
            'published_at' => null,
        ];
    }

    /**
     * Set the tenant for the menu.
     */
    public function forTenant(Tenant|string $tenant): static
    {
        $tenantId = $tenant instanceof Tenant ? $tenant->id : $tenant;

        return $this->state(fn (array $attributes) => [
            'tenant_id' => $tenantId,
        ]);
    }

    /**
     * Set the creator for the menu.
     */
    public function createdBy(User|string $user): static
    {
        $userId = $user instanceof User ? $user->id : $user;

        return $this->state(fn (array $attributes) => [
            'created_by' => $userId,
        ]);
    }

    /**
     * Set the cycle length.
     */
    public function withCycleLength(int $days): static
    {
        return $this->state(fn (array $attributes) => [
            'cycle_length_days' => $days,
        ]);
    }

    /**
     * Create a draft menu.
     */
    public function draft(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MenuStatus::Draft->value,
        ]);
    }

    /**
     * Create a menu pending review.
     */
    public function pendingReview(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MenuStatus::PendingReview->value,
        ]);
    }

    /**
     * Create an approved menu.
     */
    public function approved(User|string|null $approver = null): static
    {
        return $this->state(function (array $attributes) use ($approver) {
            $approverId = null;
            if ($approver instanceof User) {
                $approverId = $approver->id;
            } elseif (is_string($approver)) {
                $approverId = $approver;
            }

            return [
                'status' => MenuStatus::Approved->value,
                'approved_by' => $approverId ?? User::factory(),
            ];
        });
    }

    /**
     * Create a published menu.
     */
    public function published(User|string|null $approver = null): static
    {
        return $this->state(function (array $attributes) use ($approver) {
            $approverId = null;
            if ($approver instanceof User) {
                $approverId = $approver->id;
            } elseif (is_string($approver)) {
                $approverId = $approver;
            }

            return [
                'status' => MenuStatus::Published->value,
                'approved_by' => $approverId ?? User::factory(),
                'published_at' => now(),
                'starts_on' => now()->addDays(fake()->numberBetween(1, 7)),
            ];
        });
    }

    /**
     * Create a paused menu.
     */
    public function paused(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MenuStatus::Paused->value,
            'approved_by' => User::factory(),
            'published_at' => now()->subDays(fake()->numberBetween(1, 30)),
            'starts_on' => now()->subDays(fake()->numberBetween(1, 30)),
        ]);
    }

    /**
     * Create an archived menu.
     */
    public function archived(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => MenuStatus::Archived->value,
            'approved_by' => User::factory(),
            'published_at' => now()->subDays(fake()->numberBetween(30, 90)),
            'starts_on' => now()->subDays(fake()->numberBetween(30, 90)),
        ]);
    }

    /**
     * Set the pause behavior.
     */
    public function withPauseBehavior(PauseBehavior $behavior): static
    {
        return $this->state(fn (array $attributes) => [
            'pause_behavior' => $behavior->value,
        ]);
    }

    /**
     * Set the start date.
     */
    public function startsOn(\DateTimeInterface|string $date): static
    {
        return $this->state(fn (array $attributes) => [
            'starts_on' => $date,
        ]);
    }

    /**
     * Mark the menu as deleted.
     */
    public function deleted(): static
    {
        return $this->state(fn (array $attributes) => [
            'deleted_at' => now(),
        ]);
    }
}
