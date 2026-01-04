<?php

declare(strict_types=1);

namespace CycleBite\Portal\Login;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\CustomerManagement\Customer;
use Illuminate\Support\Facades\Hash;

/**
 * Handler for customer portal login.
 */
final class LoginHandler implements CommandHandlerInterface
{
    private const int TOKEN_EXPIRY_MINUTES = 15;

    /**
     * Handle the login command.
     *
     * @param LoginCommand $command
     * @return Result<array{customer_id: string, token: string, expires_at: string, tenant_id: string}>
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof LoginCommand);

        $customer = Customer::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $command->tenantId)
            ->where('email', $command->email)
            ->first();

        if ($customer === null) {
            return Result::failure('Invalid credentials.');
        }

        if ($customer->password === null) {
            return Result::failure('Account not activated. Please register first.');
        }

        if (! Hash::check($command->password, $customer->password)) {
            return Result::failure('Invalid credentials.');
        }

        if ($customer->trashed()) {
            return Result::failure('Your account has been deactivated.');
        }

        // Create Sanctum token with expiry
        $expiresAt = now()->addMinutes(self::TOKEN_EXPIRY_MINUTES);
        $token = $customer->createToken(
            name: 'portal-auth-token',
            abilities: ['portal:*'],
            expiresAt: $expiresAt,
        );

        return Result::success([
            'customer_id' => $customer->id,
            'token' => $token->plainTextToken,
            'expires_at' => $expiresAt->toIso8601String(),
            'tenant_id' => $customer->tenant_id,
        ]);
    }
}
