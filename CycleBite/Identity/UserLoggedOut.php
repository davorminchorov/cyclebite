<?php

declare(strict_types=1);

namespace CycleBite\Identity;

/**
 * Event recorded when a user logs out.
 */
final readonly class UserLoggedOut
{
    public function __construct(
        public string $userId,
        public string $loggedOutAt,
    ) {
    }

    public function eventType(): string
    {
        return 'identity.user_logged_out';
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'user_id' => $this->userId,
            'logged_out_at' => $this->loggedOutAt,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            userId: $payload['user_id'],
            loggedOutAt: $payload['logged_out_at'],
        );
    }
}
