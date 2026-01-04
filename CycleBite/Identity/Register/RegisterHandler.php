<?php

declare(strict_types=1);

namespace CycleBite\Identity\Register;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Models\User;
use App\Support\Identity\SnowflakeGenerator;
use App\Support\Result\Result;
use CycleBite\Identity\UserRole;
use CycleBite\Identity\UserStatus;
use CycleBite\Tenant\BillingStatus;
use CycleBite\Tenant\Tenant;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

/**
 * Handler for user and tenant registration.
 */
final class RegisterHandler implements CommandHandlerInterface
{
    private const int TOKEN_EXPIRY_MINUTES = 15;

    public function __construct(
        private readonly SnowflakeGenerator $snowflakeGenerator,
    ) {}

    /**
     * Handle the registration command.
     *
     * @param RegisterCommand $command
     * @return Result<array{user_id: string, tenant_id: string, token: string, expires_at: string}>
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof RegisterCommand);

        // Check if email already exists
        $existingUser = User::query()
            ->withoutGlobalScopes()
            ->where('email', $command->email)
            ->exists();

        if ($existingUser) {
            return Result::failure('An account with this email already exists.');
        }

        try {
            return DB::transaction(function () use ($command): Result {
                $tenantId = $this->snowflakeGenerator->generate();
                $userId = $this->snowflakeGenerator->generate();

                // Create the tenant with trial status
                $tenant = Tenant::query()->create([
                    'id' => $tenantId,
                    'name' => $this->generateTenantName($command->name),
                    'timezone' => 'UTC',
                    'locale' => 'en',
                    'settings' => [],
                    'billing_status' => BillingStatus::Trial->value,
                ]);

                // Create the admin user for this tenant
                $user = User::query()->withoutGlobalScopes()->create([
                    'id' => $userId,
                    'tenant_id' => $tenant->id,
                    'name' => $command->name,
                    'email' => $command->email,
                    'password' => Hash::make($command->password),
                    'role' => UserRole::Admin,
                    'status' => UserStatus::Active,
                    'email_verified_at' => now(),
                ]);

                // Create Sanctum token with expiry
                $expiresAt = now()->addMinutes(self::TOKEN_EXPIRY_MINUTES);
                $token = $user->createToken(
                    name: 'auth-token',
                    abilities: ['*'],
                    expiresAt: $expiresAt,
                );

                return Result::success([
                    'user_id' => $user->id,
                    'tenant_id' => $tenant->id,
                    'token' => $token->plainTextToken,
                    'expires_at' => $expiresAt->toIso8601String(),
                ]);
            });
        } catch (\Throwable $e) {
            return Result::failure('Registration failed. Please try again.');
        }
    }

    /**
     * Generate a default tenant name from the user's name.
     */
    private function generateTenantName(string $userName): string
    {
        $parts = explode(' ', trim($userName));
        $lastName = end($parts);

        return $lastName . "'s Organization";
    }
}
