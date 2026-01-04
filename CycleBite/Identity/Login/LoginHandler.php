<?php

declare(strict_types=1);

namespace CycleBite\Identity\Login;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Models\User;
use App\Support\Result\Result;
use CycleBite\Identity\UserStatus;
use Illuminate\Support\Facades\Hash;

/**
 * Handler for user login.
 */
final class LoginHandler implements CommandHandlerInterface
{
    private const int TOKEN_EXPIRY_MINUTES = 15;

    /**
     * Handle the login command.
     *
     * @param LoginCommand $command
     * @return Result<array{user_id: string, token: string, expires_at: string}>
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof LoginCommand);
        $user = User::query()
            ->withoutTenant()
            ->where('email', $command->email)
            ->first();

        if ($user === null) {
            return Result::failure('Invalid credentials.');
        }

        if (! Hash::check($command->password, $user->password)) {
            return Result::failure('Invalid credentials.');
        }

        if ($user->status !== UserStatus::Active) {
            return Result::failure('Your account is not active.');
        }

        if ($user->trashed()) {
            return Result::failure('Your account has been deactivated.');
        }

        // Create Sanctum token with expiry
        $expiresAt = now()->addMinutes(self::TOKEN_EXPIRY_MINUTES);
        $token = $user->createToken(
            name: 'auth-token',
            abilities: ['*'],
            expiresAt: $expiresAt,
        );

        return Result::success([
            'user_id' => $user->id,
            'token' => $token->plainTextToken,
            'expires_at' => $expiresAt->toIso8601String(),
            'tenant_id' => $user->tenant_id,
        ]);
    }
}
