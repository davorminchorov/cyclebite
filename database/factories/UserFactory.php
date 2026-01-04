<?php

declare(strict_types=1);

namespace Database\Factories;

use App\Models\User;
use App\Support\Identity\SnowflakeGenerator;
use CycleBite\Identity\UserRole;
use CycleBite\Identity\UserStatus;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\User>
 */
class UserFactory extends Factory
{
    /**
     * The current password being used by the factory.
     */
    protected static ?string $password;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'id' => app(SnowflakeGenerator::class)->generate(),
            'name' => fake()->name(),
            'email' => fake()->unique()->safeEmail(),
            'email_verified_at' => now(),
            'password' => static::$password ??= Hash::make('password'),
            'role' => UserRole::KitchenStaff,
            'status' => UserStatus::Active,
            'remember_token' => Str::random(10),
        ];
    }

    /**
     * Indicate that the model's email address should be unverified.
     */
    public function unverified(): static
    {
        return $this->state(fn (array $attributes) => [
            'email_verified_at' => null,
        ]);
    }

    /**
     * Set the user as an admin.
     */
    public function admin(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::Admin,
        ]);
    }

    /**
     * Set the user as a menu manager.
     */
    public function menuManager(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::MenuManager,
        ]);
    }

    /**
     * Set the user as a sales manager.
     */
    public function salesManager(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::SalesManager,
        ]);
    }

    /**
     * Set the user as kitchen staff.
     */
    public function kitchenStaff(): static
    {
        return $this->state(fn (array $attributes) => [
            'role' => UserRole::KitchenStaff,
        ]);
    }

    /**
     * Set the user as having a pending invitation.
     */
    public function pending(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => UserStatus::Pending,
            'password' => null,
            'email_verified_at' => null,
            'invitation_token' => Str::random(64),
            'invitation_expires_at' => now()->addDays(7),
        ]);
    }

    /**
     * Set the user as deactivated.
     */
    public function deactivated(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => UserStatus::Deactivated,
            'deleted_at' => now(),
        ]);
    }

    /**
     * Set the tenant for this user.
     */
    public function forTenant(\CycleBite\Tenant\Tenant|string $tenant): static
    {
        $tenantId = $tenant instanceof \CycleBite\Tenant\Tenant ? $tenant->id : $tenant;

        return $this->state(fn (array $attributes) => [
            'tenant_id' => $tenantId,
        ]);
    }

    /**
     * Set the inviter for this user.
     */
    public function invitedBy(User|string $inviter): static
    {
        $inviterId = $inviter instanceof User ? $inviter->id : $inviter;

        return $this->state(fn (array $attributes) => [
            'invited_by' => $inviterId,
        ]);
    }
}
