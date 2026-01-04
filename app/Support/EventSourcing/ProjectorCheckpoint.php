<?php

declare(strict_types=1);

namespace App\Support\EventSourcing;

use Illuminate\Support\Facades\DB;

/**
 * Service for tracking projector checkpoints.
 *
 * Enables checkpoint-based recovery so projectors can resume
 * from where they left off after a failure.
 */
class ProjectorCheckpoint
{
    private string $table = 'projector_checkpoints';

    /**
     * Get the last processed event ID for a projector.
     */
    public function getLastProcessedEventId(string $projectorName): ?string
    {
        $record = DB::table($this->table)
            ->where('projector_name', $projectorName)
            ->first();

        return $record?->last_event_id;
    }

    /**
     * Update the checkpoint for a projector.
     */
    public function updateCheckpoint(string $projectorName, string $eventId): void
    {
        DB::table($this->table)->updateOrInsert(
            ['projector_name' => $projectorName],
            [
                'last_event_id' => $eventId,
                'updated_at' => now(),
            ]
        );
    }

    /**
     * Reset the checkpoint for a projector (for rebuilds).
     */
    public function resetCheckpoint(string $projectorName): void
    {
        DB::table($this->table)
            ->where('projector_name', $projectorName)
            ->delete();
    }

    /**
     * Get all projector checkpoint statuses.
     *
     * @return array<string, array{projector_name: string, last_event_id: ?string, updated_at: ?string}>
     */
    public function getAllCheckpoints(): array
    {
        return DB::table($this->table)
            ->get()
            ->keyBy('projector_name')
            ->map(fn ($record) => [
                'projector_name' => $record->projector_name,
                'last_event_id' => $record->last_event_id,
                'updated_at' => $record->updated_at,
            ])
            ->toArray();
    }
}
