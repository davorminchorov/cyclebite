<?php

declare(strict_types=1);

namespace CycleBite\Identity\RefreshToken;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Models\User;
use App\Support\Result\Result;
use CycleBite\Identity\UserStatus;

/**
 * Handler for token refresh.
 */
final class RefreshTokenHandler implements CommandHandlerInterface
{
    private const int TOKEN_EXPIRY_MINUTES = 15;

    /**
     * Handle the refresh token command.
     *
     * @param RefreshTokenCommand $command
     * @return Result<array{token: string, expires_at: string}>
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof RefreshTokenCommand);
        $user = User::query()
            ->withoutTenant()
            ->find($command->userId);

        if ($user === null) {
            return Result::failure('User not found.');
        }

        if ($user->status !== UserStatus::Active) {
            return Result::failure('Your account is not active.');
        }

        // Delete current tokens and create new one
        $user->tokens()->delete();

        $expiresAt = now()->addMinutes(self::TOKEN_EXPIRY_MINUTES);
        $token = $user->createToken(
            name: 'auth-token',
            abilities: ['*'],
            expiresAt: $expiresAt,
        );

        return Result::success([
            'token' => $token->plainTextToken,
            'expires_at' => $expiresAt->toIso8601String(),
        ]);
    }
}
