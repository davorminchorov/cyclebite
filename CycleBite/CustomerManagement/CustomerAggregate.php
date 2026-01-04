<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\EventSourcing\AggregateRoot;
use Carbon\CarbonImmutable;

/**
 * Customer aggregate root.
 *
 * Manages customer lifecycle, tags, dietary profile, and menu subscription
 * through event sourcing.
 */
class CustomerAggregate extends AggregateRoot
{
    private string $tenantId = '';

    private string $name = '';

    private string $email = '';

    private ?string $phone = null;

    private ?string $address = null;

    private ?string $notes = null;

    /** @var array<string> */
    private array $tags = [];

    /** @var array<string> */
    private array $allergens = [];

    /** @var array<string> */
    private array $dietaryPatterns = [];

    private ?string $specialInstructions = null;

    private ?string $cycleMenuId = null;

    private bool $isDeleted = false;

    /**
     * Create a new customer.
     *
     * @param  array<string>  $tags
     */
    public static function create(
        CustomerId $customerId,
        string $tenantId,
        string $name,
        string $email,
        ?string $phone = null,
        ?string $address = null,
        ?string $notes = null,
        array $tags = [],
    ): self {
        $customer = new self($customerId);

        $customer->recordThat(new CustomerCreated(
            customerId: $customerId->toString(),
            tenantId: $tenantId,
            name: $name,
            email: $email,
            phone: $phone,
            address: $address,
            notes: $notes,
            tags: $tags,
            createdAt: CarbonImmutable::now()->toIso8601String(),
        ));

        return $customer;
    }

    /**
     * Update the customer.
     */
    public function update(
        ?string $name = null,
        ?string $email = null,
        ?string $phone = null,
        ?string $address = null,
        ?string $notes = null,
    ): void {
        $this->assertNotDeleted();

        if ($name === null && $email === null && $phone === null
            && $address === null && $notes === null) {
            return;
        }

        $this->recordThat(new CustomerUpdated(
            customerId: $this->aggregateRootId()->toString(),
            name: $name,
            email: $email,
            phone: $phone,
            address: $address,
            notes: $notes,
            updatedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Add a tag to the customer.
     */
    public function addTag(string $tag): void
    {
        $this->assertNotDeleted();

        // Normalize tag
        $tag = strtolower(trim($tag));

        if ($tag === '') {
            throw new \DomainException('Tag cannot be empty.');
        }

        if (in_array($tag, $this->tags, true)) {
            return; // Tag already exists, no-op
        }

        $this->recordThat(new CustomerTagged(
            customerId: $this->aggregateRootId()->toString(),
            tag: $tag,
            taggedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Remove a tag from the customer.
     */
    public function removeTag(string $tag): void
    {
        $this->assertNotDeleted();

        // Normalize tag
        $tag = strtolower(trim($tag));

        if (! in_array($tag, $this->tags, true)) {
            return; // Tag doesn't exist, no-op
        }

        $this->recordThat(new CustomerUntagged(
            customerId: $this->aggregateRootId()->toString(),
            tag: $tag,
            untaggedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Set the full dietary profile.
     *
     * @param  array<string>  $allergens
     * @param  array<string>  $dietaryPatterns
     */
    public function setDietaryProfile(
        array $allergens = [],
        array $dietaryPatterns = [],
        ?string $specialInstructions = null,
    ): void {
        $this->assertNotDeleted();

        $this->recordThat(new DietaryProfileSet(
            customerId: $this->aggregateRootId()->toString(),
            allergens: $allergens,
            dietaryPatterns: $dietaryPatterns,
            specialInstructions: $specialInstructions,
            setAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Add an allergen to the dietary profile.
     */
    public function addAllergen(string $allergen): void
    {
        $this->assertNotDeleted();

        // Normalize allergen
        $allergen = strtolower(trim($allergen));

        if ($allergen === '') {
            throw new \DomainException('Allergen cannot be empty.');
        }

        if (in_array($allergen, $this->allergens, true)) {
            return; // Allergen already exists, no-op
        }

        $this->recordThat(new AllergenAdded(
            customerId: $this->aggregateRootId()->toString(),
            allergen: $allergen,
            addedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Remove an allergen from the dietary profile.
     */
    public function removeAllergen(string $allergen): void
    {
        $this->assertNotDeleted();

        // Normalize allergen
        $allergen = strtolower(trim($allergen));

        if (! in_array($allergen, $this->allergens, true)) {
            return; // Allergen doesn't exist, no-op
        }

        $this->recordThat(new AllergenRemoved(
            customerId: $this->aggregateRootId()->toString(),
            allergen: $allergen,
            removedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Add a dietary pattern.
     */
    public function addDietaryPattern(string $pattern): void
    {
        $this->assertNotDeleted();

        // Normalize pattern
        $pattern = strtolower(trim($pattern));

        if ($pattern === '') {
            throw new \DomainException('Dietary pattern cannot be empty.');
        }

        if (in_array($pattern, $this->dietaryPatterns, true)) {
            return; // Pattern already exists, no-op
        }

        $this->recordThat(new DietaryPatternAdded(
            customerId: $this->aggregateRootId()->toString(),
            dietaryPattern: $pattern,
            addedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Remove a dietary pattern.
     */
    public function removeDietaryPattern(string $pattern): void
    {
        $this->assertNotDeleted();

        // Normalize pattern
        $pattern = strtolower(trim($pattern));

        if (! in_array($pattern, $this->dietaryPatterns, true)) {
            return; // Pattern doesn't exist, no-op
        }

        $this->recordThat(new DietaryPatternRemoved(
            customerId: $this->aggregateRootId()->toString(),
            dietaryPattern: $pattern,
            removedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Select a cycle menu subscription.
     */
    public function selectCycleMenu(string $cycleMenuId): void
    {
        $this->assertNotDeleted();

        if ($this->cycleMenuId === $cycleMenuId) {
            return; // Already subscribed to this menu, no-op
        }

        $this->recordThat(new CycleMenuSelected(
            customerId: $this->aggregateRootId()->toString(),
            cycleMenuId: $cycleMenuId,
            previousCycleMenuId: $this->cycleMenuId,
            selectedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Soft delete the customer.
     */
    public function delete(): void
    {
        $this->assertNotDeleted();

        $this->recordThat(new CustomerDeleted(
            customerId: $this->aggregateRootId()->toString(),
            deletedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    // Getters

    public function getTenantId(): string
    {
        return $this->tenantId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function getPhone(): ?string
    {
        return $this->phone;
    }

    public function getAddress(): ?string
    {
        return $this->address;
    }

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    /**
     * @return array<string>
     */
    public function getTags(): array
    {
        return $this->tags;
    }

    /**
     * @return array<string>
     */
    public function getAllergens(): array
    {
        return $this->allergens;
    }

    /**
     * @return array<string>
     */
    public function getDietaryPatterns(): array
    {
        return $this->dietaryPatterns;
    }

    public function getSpecialInstructions(): ?string
    {
        return $this->specialInstructions;
    }

    public function getCycleMenuId(): ?string
    {
        return $this->cycleMenuId;
    }

    public function isDeleted(): bool
    {
        return $this->isDeleted;
    }

    // Apply methods

    protected function applyCustomerCreated(CustomerCreated $event): void
    {
        $this->tenantId = $event->tenantId;
        $this->name = $event->name;
        $this->email = $event->email;
        $this->phone = $event->phone;
        $this->address = $event->address;
        $this->notes = $event->notes;
        $this->tags = $event->tags;
    }

    protected function applyCustomerUpdated(CustomerUpdated $event): void
    {
        if ($event->name !== null) {
            $this->name = $event->name;
        }
        if ($event->email !== null) {
            $this->email = $event->email;
        }
        if ($event->phone !== null) {
            $this->phone = $event->phone;
        }
        if ($event->address !== null) {
            $this->address = $event->address;
        }
        if ($event->notes !== null) {
            $this->notes = $event->notes;
        }
    }

    protected function applyCustomerTagged(CustomerTagged $event): void
    {
        if (! in_array($event->tag, $this->tags, true)) {
            $this->tags[] = $event->tag;
        }
    }

    protected function applyCustomerUntagged(CustomerUntagged $event): void
    {
        $this->tags = array_values(array_filter(
            $this->tags,
            fn (string $tag) => $tag !== $event->tag,
        ));
    }

    protected function applyDietaryProfileSet(DietaryProfileSet $event): void
    {
        $this->allergens = $event->allergens;
        $this->dietaryPatterns = $event->dietaryPatterns;
        $this->specialInstructions = $event->specialInstructions;
    }

    protected function applyAllergenAdded(AllergenAdded $event): void
    {
        if (! in_array($event->allergen, $this->allergens, true)) {
            $this->allergens[] = $event->allergen;
        }
    }

    protected function applyAllergenRemoved(AllergenRemoved $event): void
    {
        $this->allergens = array_values(array_filter(
            $this->allergens,
            fn (string $allergen) => $allergen !== $event->allergen,
        ));
    }

    protected function applyDietaryPatternAdded(DietaryPatternAdded $event): void
    {
        if (! in_array($event->dietaryPattern, $this->dietaryPatterns, true)) {
            $this->dietaryPatterns[] = $event->dietaryPattern;
        }
    }

    protected function applyDietaryPatternRemoved(DietaryPatternRemoved $event): void
    {
        $this->dietaryPatterns = array_values(array_filter(
            $this->dietaryPatterns,
            fn (string $pattern) => $pattern !== $event->dietaryPattern,
        ));
    }

    protected function applyCycleMenuSelected(CycleMenuSelected $event): void
    {
        $this->cycleMenuId = $event->cycleMenuId;
    }

    protected function applyCustomerDeleted(CustomerDeleted $event): void
    {
        $this->isDeleted = true;
    }

    // Assertions

    private function assertNotDeleted(): void
    {
        if ($this->isDeleted) {
            throw new \DomainException('Cannot perform action on deleted customer.');
        }
    }
}
