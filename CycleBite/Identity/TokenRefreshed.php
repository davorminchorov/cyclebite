<?php

declare(strict_types=1);

namespace CycleBite\Identity;

/**
 * Event recorded when a user's authentication token is refreshed.
 */
final readonly class TokenRefreshed
{
    public function __construct(
        public string $userId,
        public string $refreshedAt,
    ) {
    }

    public function eventType(): string
    {
        return 'identity.token_refreshed';
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'user_id' => $this->userId,
            'refreshed_at' => $this->refreshedAt,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            userId: $payload['user_id'],
            refreshedAt: $payload['refreshed_at'],
        );
    }
}
