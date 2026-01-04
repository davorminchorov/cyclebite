<?php

declare(strict_types=1);

namespace CycleBite\Identity\RefreshToken;

use App\Contracts\CommandInterface;

/**
 * Command to refresh an authentication token.
 */
final readonly class RefreshTokenCommand implements CommandInterface
{
    public function __construct(
        public string $userId,
    ) {
    }
}
