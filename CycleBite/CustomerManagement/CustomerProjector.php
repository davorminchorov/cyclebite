<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use App\Support\EventSourcing\Projector;
use Carbon\CarbonImmutable;
use EventSauce\EventSourcing\Message;
use Illuminate\Support\Facades\DB;

/**
 * Projector that builds the Customer read model from events.
 */
class CustomerProjector extends Projector
{
    /**
     * Get the projector name for checkpoint tracking.
     */
    public function projectorName(): string
    {
        return 'customer_projector';
    }

    /**
     * Reset the projector by truncating the customers table.
     */
    public function reset(): void
    {
        DB::table('customers')->truncate();
    }

    /**
     * Apply CustomerCreated event - create the customer record.
     */
    protected function applyCustomerCreated(CustomerCreated $event, Message $message): void
    {
        Customer::create([
            'id' => $event->customerId,
            'tenant_id' => $event->tenantId,
            'name' => $event->name,
            'email' => $event->email,
            'phone' => $event->phone,
            'address' => $event->address,
            'notes' => $event->notes,
            'tags' => $event->tags,
            'allergens' => [],
            'dietary_patterns' => [],
            'special_instructions' => null,
            'cycle_menu_id' => null,
            'created_at' => CarbonImmutable::parse($event->createdAt),
            'updated_at' => CarbonImmutable::parse($event->createdAt),
        ]);
    }

    /**
     * Apply CustomerUpdated event - update the customer record.
     */
    protected function applyCustomerUpdated(CustomerUpdated $event, Message $message): void
    {
        $customer = Customer::withoutGlobalScopes()->find($event->customerId);

        if ($customer === null) {
            return;
        }

        $updates = [
            'updated_at' => CarbonImmutable::parse($event->updatedAt),
        ];

        if ($event->name !== null) {
            $updates['name'] = $event->name;
        }

        if ($event->email !== null) {
            $updates['email'] = $event->email;
        }

        if ($event->phone !== null) {
            $updates['phone'] = $event->phone;
        }

        if ($event->address !== null) {
            $updates['address'] = $event->address;
        }

        if ($event->notes !== null) {
            $updates['notes'] = $event->notes;
        }

        $customer->update($updates);
    }

    /**
     * Apply CustomerTagged event - add tag to customer.
     */
    protected function applyCustomerTagged(CustomerTagged $event, Message $message): void
    {
        $customer = Customer::withoutGlobalScopes()->find($event->customerId);

        if ($customer === null) {
            return;
        }

        $tags = $customer->tags ?? [];

        if (! in_array($event->tag, $tags, true)) {
            $tags[] = $event->tag;
        }

        $customer->update([
            'tags' => $tags,
            'updated_at' => CarbonImmutable::parse($event->taggedAt),
        ]);
    }

    /**
     * Apply CustomerUntagged event - remove tag from customer.
     */
    protected function applyCustomerUntagged(CustomerUntagged $event, Message $message): void
    {
        $customer = Customer::withoutGlobalScopes()->find($event->customerId);

        if ($customer === null) {
            return;
        }

        $tags = array_values(array_filter(
            $customer->tags ?? [],
            fn (string $tag) => $tag !== $event->tag,
        ));

        $customer->update([
            'tags' => $tags,
            'updated_at' => CarbonImmutable::parse($event->untaggedAt),
        ]);
    }

    /**
     * Apply DietaryProfileSet event - set dietary profile.
     */
    protected function applyDietaryProfileSet(DietaryProfileSet $event, Message $message): void
    {
        $customer = Customer::withoutGlobalScopes()->find($event->customerId);

        if ($customer === null) {
            return;
        }

        $customer->update([
            'allergens' => $event->allergens,
            'dietary_patterns' => $event->dietaryPatterns,
            'special_instructions' => $event->specialInstructions,
            'updated_at' => CarbonImmutable::parse($event->setAt),
        ]);
    }

    /**
     * Apply AllergenAdded event - add allergen.
     */
    protected function applyAllergenAdded(AllergenAdded $event, Message $message): void
    {
        $customer = Customer::withoutGlobalScopes()->find($event->customerId);

        if ($customer === null) {
            return;
        }

        $allergens = $customer->allergens ?? [];

        if (! in_array($event->allergen, $allergens, true)) {
            $allergens[] = $event->allergen;
        }

        $customer->update([
            'allergens' => $allergens,
            'updated_at' => CarbonImmutable::parse($event->addedAt),
        ]);
    }

    /**
     * Apply AllergenRemoved event - remove allergen.
     */
    protected function applyAllergenRemoved(AllergenRemoved $event, Message $message): void
    {
        $customer = Customer::withoutGlobalScopes()->find($event->customerId);

        if ($customer === null) {
            return;
        }

        $allergens = array_values(array_filter(
            $customer->allergens ?? [],
            fn (string $allergen) => $allergen !== $event->allergen,
        ));

        $customer->update([
            'allergens' => $allergens,
            'updated_at' => CarbonImmutable::parse($event->removedAt),
        ]);
    }

    /**
     * Apply DietaryPatternAdded event - add dietary pattern.
     */
    protected function applyDietaryPatternAdded(DietaryPatternAdded $event, Message $message): void
    {
        $customer = Customer::withoutGlobalScopes()->find($event->customerId);

        if ($customer === null) {
            return;
        }

        $patterns = $customer->dietary_patterns ?? [];

        if (! in_array($event->dietaryPattern, $patterns, true)) {
            $patterns[] = $event->dietaryPattern;
        }

        $customer->update([
            'dietary_patterns' => $patterns,
            'updated_at' => CarbonImmutable::parse($event->addedAt),
        ]);
    }

    /**
     * Apply DietaryPatternRemoved event - remove dietary pattern.
     */
    protected function applyDietaryPatternRemoved(DietaryPatternRemoved $event, Message $message): void
    {
        $customer = Customer::withoutGlobalScopes()->find($event->customerId);

        if ($customer === null) {
            return;
        }

        $patterns = array_values(array_filter(
            $customer->dietary_patterns ?? [],
            fn (string $pattern) => $pattern !== $event->dietaryPattern,
        ));

        $customer->update([
            'dietary_patterns' => $patterns,
            'updated_at' => CarbonImmutable::parse($event->removedAt),
        ]);
    }

    /**
     * Apply CycleMenuSelected event - set cycle menu subscription.
     */
    protected function applyCycleMenuSelected(CycleMenuSelected $event, Message $message): void
    {
        $customer = Customer::withoutGlobalScopes()->find($event->customerId);

        if ($customer === null) {
            return;
        }

        $customer->update([
            'cycle_menu_id' => $event->cycleMenuId,
            'updated_at' => CarbonImmutable::parse($event->selectedAt),
        ]);
    }

    /**
     * Apply CustomerDeleted event - soft delete the customer.
     */
    protected function applyCustomerDeleted(CustomerDeleted $event, Message $message): void
    {
        $customer = Customer::withoutGlobalScopes()->find($event->customerId);

        if ($customer === null) {
            return;
        }

        $customer->update([
            'deleted_at' => CarbonImmutable::parse($event->deletedAt),
        ]);

        // Remove from search index
        $customer->unsearchable();
    }
}
