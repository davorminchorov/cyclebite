<?php

declare(strict_types=1);

namespace CycleBite\Identity;

/**
 * Event recorded when a user logs in.
 */
final readonly class UserLoggedIn
{
    public function __construct(
        public string $userId,
        public string $ipAddress,
        public string $userAgent,
        public string $loggedInAt,
    ) {
    }

    public function eventType(): string
    {
        return 'identity.user_logged_in';
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'user_id' => $this->userId,
            'ip_address' => $this->ipAddress,
            'user_agent' => $this->userAgent,
            'logged_in_at' => $this->loggedInAt,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            userId: $payload['user_id'],
            ipAddress: $payload['ip_address'],
            userAgent: $payload['user_agent'],
            loggedInAt: $payload['logged_in_at'],
        );
    }
}
