<?php

declare(strict_types=1);

namespace App\Support\EventSourcing;

use App\Contracts\AggregateRootInterface;
use EventSauce\EventSourcing\AggregateRoot as EventSauceAggregateRoot;
use EventSauce\EventSourcing\AggregateRootId;

/**
 * Base aggregate root class for CycleBite domain aggregates.
 *
 * Extends EventSauce's aggregate root with CycleBite-specific functionality.
 */
abstract class AggregateRoot implements EventSauceAggregateRoot, AggregateRootInterface
{
    private AggregateRootId $aggregateRootId;
    private int $aggregateRootVersion = 0;

    /** @var list<object> */
    private array $recordedEvents = [];

    protected function __construct(AggregateRootId $aggregateRootId)
    {
        $this->aggregateRootId = $aggregateRootId;
    }

    /**
     * Get the aggregate root ID.
     */
    public function aggregateRootId(): AggregateRootId
    {
        return $this->aggregateRootId;
    }

    /**
     * Get the aggregate root ID as a string.
     */
    public function aggregateRootIdAsString(): string
    {
        return $this->aggregateRootId->toString();
    }

    /**
     * Get the aggregate root version.
     */
    public function aggregateRootVersion(): int
    {
        return $this->aggregateRootVersion;
    }

    /**
     * Get the tenant ID for this aggregate.
     *
     * Override in aggregates that are tenant-scoped.
     */
    public function tenantId(): ?string
    {
        return null;
    }

    /**
     * Record a domain event.
     */
    protected function recordThat(object $event): void
    {
        $this->apply($event);
        $this->recordedEvents[] = $event;
    }

    /**
     * Apply an event to update aggregate state.
     */
    protected function apply(object $event): void
    {
        $eventClass = new \ReflectionClass($event);
        $method = 'apply'.$eventClass->getShortName();

        if (method_exists($this, $method)) {
            $this->$method($event);
        }
    }

    /**
     * Release recorded events for persistence.
     *
     * @return array<int, object>
     */
    public function releaseEvents(): array
    {
        $events = [];
        foreach ($this->recordedEvents as $event) {
            $this->aggregateRootVersion++;
            $events[] = new \EventSauce\EventSourcing\Message($event);
        }
        $this->recordedEvents = [];

        return $events;
    }

    /**
     * Reconstruct aggregate from events.
     *
     * @param AggregateRootId $aggregateRootId
     * @param \Generator<int, object> $events
     * @return static
     */
    public static function reconstituteFromEvents(AggregateRootId $aggregateRootId, \Generator $events): static
    {
        $aggregate = new static($aggregateRootId);

        foreach ($events as $event) {
            $aggregate->aggregateRootVersion++;
            $aggregate->apply($event);
        }

        return $aggregate;
    }
}
