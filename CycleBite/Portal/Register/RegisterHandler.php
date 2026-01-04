<?php

declare(strict_types=1);

namespace CycleBite\Portal\Register;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Identity\SnowflakeGenerator;
use App\Support\Result\Result;
use CycleBite\CustomerManagement\Customer;
use Illuminate\Support\Facades\Hash;

/**
 * Handler for customer portal registration.
 *
 * Creates customers directly without event sourcing for simplicity.
 * Portal registration is a self-service flow.
 */
final readonly class RegisterHandler implements CommandHandlerInterface
{
    private const int TOKEN_EXPIRY_MINUTES = 15;

    public function __construct(
        private SnowflakeGenerator $snowflakeGenerator,
    ) {}

    /**
     * Handle the registration command.
     *
     * @param RegisterCommand $command
     * @return Result<array{customer_id: string, token: string, expires_at: string, tenant_id: string}>
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof RegisterCommand);

        // Check if customer already exists with this email in this tenant
        $existingCustomer = Customer::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $command->tenantId)
            ->where('email', $command->email)
            ->first();

        if ($existingCustomer !== null) {
            // If customer exists without password, they can set a password
            if ($existingCustomer->password === null) {
                $existingCustomer->update([
                    'password' => Hash::make($command->password),
                    'name' => $command->name,
                    'phone' => $command->phone,
                ]);

                // Create Sanctum token with expiry
                $expiresAt = now()->addMinutes(self::TOKEN_EXPIRY_MINUTES);
                $token = $existingCustomer->createToken(
                    name: 'portal-auth-token',
                    abilities: ['portal:*'],
                    expiresAt: $expiresAt,
                );

                return Result::success([
                    'customer_id' => $existingCustomer->id,
                    'token' => $token->plainTextToken,
                    'expires_at' => $expiresAt->toIso8601String(),
                    'tenant_id' => $existingCustomer->tenant_id,
                ]);
            }

            return Result::failure('An account with this email already exists. Please login instead.');
        }

        // Create new customer directly
        $customerId = $this->snowflakeGenerator->generate();

        $customer = Customer::create([
            'id' => $customerId,
            'tenant_id' => $command->tenantId,
            'name' => $command->name,
            'email' => $command->email,
            'password' => Hash::make($command->password),
            'phone' => $command->phone,
        ]);

        // Create Sanctum token with expiry
        $expiresAt = now()->addMinutes(self::TOKEN_EXPIRY_MINUTES);
        $token = $customer->createToken(
            name: 'portal-auth-token',
            abilities: ['portal:*'],
            expiresAt: $expiresAt,
        );

        return Result::success([
            'customer_id' => $customerId,
            'token' => $token->plainTextToken,
            'expires_at' => $expiresAt->toIso8601String(),
            'tenant_id' => $command->tenantId,
        ]);
    }
}
