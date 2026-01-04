<?php

declare(strict_types=1);

namespace CycleBite\Identity;

/**
 * Event recorded when a user is deactivated.
 */
final readonly class UserDeactivated
{
    public function __construct(
        public string $userId,
        public ?string $reason,
        public string $deactivatedBy,
        public string $deactivatedAt,
    ) {
    }

    public function eventType(): string
    {
        return 'identity.user_deactivated';
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'user_id' => $this->userId,
            'reason' => $this->reason,
            'deactivated_by' => $this->deactivatedBy,
            'deactivated_at' => $this->deactivatedAt,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            userId: $payload['user_id'],
            reason: $payload['reason'],
            deactivatedBy: $payload['deactivated_by'],
            deactivatedAt: $payload['deactivated_at'],
        );
    }
}
