<?php

declare(strict_types=1);

namespace CycleBite\Identity;

/**
 * Event recorded when a role is assigned to a user.
 */
final readonly class RoleAssigned
{
    public function __construct(
        public string $userId,
        public string $previousRole,
        public string $newRole,
        public string $assignedBy,
        public string $assignedAt,
    ) {
    }

    public function eventType(): string
    {
        return 'identity.role_assigned';
    }

    /**
     * @return array<string, mixed>
     */
    public function toPayload(): array
    {
        return [
            'user_id' => $this->userId,
            'previous_role' => $this->previousRole,
            'new_role' => $this->newRole,
            'assigned_by' => $this->assignedBy,
            'assigned_at' => $this->assignedAt,
        ];
    }

    /**
     * @param array<string, mixed> $payload
     */
    public static function fromPayload(array $payload): static
    {
        return new self(
            userId: $payload['user_id'],
            previousRole: $payload['previous_role'],
            newRole: $payload['new_role'],
            assignedBy: $payload['assigned_by'],
            assignedAt: $payload['assigned_at'],
        );
    }
}
