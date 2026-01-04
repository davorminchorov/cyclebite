<?php

declare(strict_types=1);

namespace App\Support\EventSourcing;

use EventSauce\EventSourcing\Message;
use EventSauce\EventSourcing\MessageConsumer;

/**
 * Base projector class for building read models from events.
 *
 * Projectors consume domain events and update read model tables.
 * They support checkpoint-based recovery for resilience.
 */
abstract class Projector implements MessageConsumer
{
    /**
     * Get the projector name for checkpoint tracking.
     */
    abstract public function projectorName(): string;

    /**
     * Handle a message containing a domain event.
     */
    public function handle(Message $message): void
    {
        $event = $message->payload();
        $eventClass = get_class($event);

        // Find the apply method for this event type
        $method = $this->getApplyMethod($eventClass);

        if (method_exists($this, $method)) {
            $this->{$method}($event, $message);
        }
    }

    /**
     * Get the method name for applying an event.
     */
    protected function getApplyMethod(string $eventClass): string
    {
        $parts = explode('\\', $eventClass);
        $eventName = end($parts);

        return 'apply'.$eventName;
    }

    /**
     * Reset the projector (rebuild from scratch).
     */
    public function reset(): void
    {
        // Override in concrete projectors to truncate read model tables
    }
}
