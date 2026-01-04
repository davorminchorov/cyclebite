<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement;

use PHPUnit\Framework\TestCase;

/**
 * Unit tests for CustomerAggregate.
 */
class CustomerAggregateTest extends TestCase
{
    public function test_customer_can_be_created(): void
    {
        $customerId = $this->createMockCustomerId('customer-123');

        $customer = CustomerAggregate::create(
            customerId: $customerId,
            tenantId: 'tenant-456',
            name: 'John Doe',
            email: 'john@example.com',
            phone: '+1234567890',
            address: '123 Main St',
            notes: 'Test notes',
            tags: ['vip', 'priority'],
        );

        $this->assertEquals('tenant-456', $customer->getTenantId());
        $this->assertEquals('John Doe', $customer->getName());
        $this->assertEquals('john@example.com', $customer->getEmail());
        $this->assertEquals('+1234567890', $customer->getPhone());
        $this->assertEquals('123 Main St', $customer->getAddress());
        $this->assertEquals('Test notes', $customer->getNotes());
        $this->assertEquals(['vip', 'priority'], $customer->getTags());
        $this->assertFalse($customer->isDeleted());
    }

    public function test_customer_can_be_updated(): void
    {
        $customer = $this->createCustomer();

        $customer->update(
            name: 'Jane Doe',
            email: 'jane@example.com',
        );

        $this->assertEquals('Jane Doe', $customer->getName());
        $this->assertEquals('jane@example.com', $customer->getEmail());
    }

    public function test_customer_can_add_tag(): void
    {
        $customer = $this->createCustomer();

        $customer->addTag('new-tag');

        $this->assertContains('new-tag', $customer->getTags());
    }

    public function test_customer_can_remove_tag(): void
    {
        $customer = $this->createCustomer(['vip', 'priority']);

        $customer->removeTag('vip');

        $this->assertNotContains('vip', $customer->getTags());
        $this->assertContains('priority', $customer->getTags());
    }

    public function test_adding_duplicate_tag_is_idempotent(): void
    {
        $customer = $this->createCustomer(['vip']);

        $customer->addTag('vip');

        $this->assertCount(1, array_filter(
            $customer->getTags(),
            fn ($t) => $t === 'vip'
        ));
    }

    public function test_removing_nonexistent_tag_is_idempotent(): void
    {
        $customer = $this->createCustomer();

        // Should not throw
        $customer->removeTag('nonexistent');

        $this->assertTrue(true);
    }

    public function test_customer_can_set_dietary_profile(): void
    {
        $customer = $this->createCustomer();

        $customer->setDietaryProfile(
            allergens: ['gluten', 'dairy'],
            dietaryPatterns: ['vegetarian'],
            specialInstructions: 'No cross-contamination',
        );

        $this->assertEquals(['gluten', 'dairy'], $customer->getAllergens());
        $this->assertEquals(['vegetarian'], $customer->getDietaryPatterns());
        $this->assertEquals('No cross-contamination', $customer->getSpecialInstructions());
    }

    public function test_customer_can_add_allergen(): void
    {
        $customer = $this->createCustomer();

        $customer->addAllergen('nuts');

        $this->assertContains('nuts', $customer->getAllergens());
    }

    public function test_customer_can_remove_allergen(): void
    {
        $customer = $this->createCustomer();
        $customer->setDietaryProfile(allergens: ['nuts', 'dairy']);

        $customer->removeAllergen('nuts');

        $this->assertNotContains('nuts', $customer->getAllergens());
        $this->assertContains('dairy', $customer->getAllergens());
    }

    public function test_customer_can_add_dietary_pattern(): void
    {
        $customer = $this->createCustomer();

        $customer->addDietaryPattern('vegan');

        $this->assertContains('vegan', $customer->getDietaryPatterns());
    }

    public function test_customer_can_remove_dietary_pattern(): void
    {
        $customer = $this->createCustomer();
        $customer->setDietaryProfile(dietaryPatterns: ['vegan', 'keto']);

        $customer->removeDietaryPattern('vegan');

        $this->assertNotContains('vegan', $customer->getDietaryPatterns());
        $this->assertContains('keto', $customer->getDietaryPatterns());
    }

    public function test_customer_can_select_cycle_menu(): void
    {
        $customer = $this->createCustomer();

        $customer->selectCycleMenu('menu-123');

        $this->assertEquals('menu-123', $customer->getCycleMenuId());
    }

    public function test_selecting_same_menu_is_idempotent(): void
    {
        $customer = $this->createCustomer();
        $customer->selectCycleMenu('menu-123');

        // Should not throw or create duplicate event
        $customer->selectCycleMenu('menu-123');

        $this->assertEquals('menu-123', $customer->getCycleMenuId());
    }

    public function test_customer_can_be_deleted(): void
    {
        $customer = $this->createCustomer();

        $customer->delete();

        $this->assertTrue($customer->isDeleted());
    }

    public function test_cannot_update_deleted_customer(): void
    {
        $customer = $this->createCustomer();
        $customer->delete();

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Cannot perform action on deleted customer.');

        $customer->update(name: 'New Name');
    }

    public function test_cannot_tag_deleted_customer(): void
    {
        $customer = $this->createCustomer();
        $customer->delete();

        $this->expectException(\DomainException::class);

        $customer->addTag('new-tag');
    }

    public function test_cannot_add_empty_tag(): void
    {
        $customer = $this->createCustomer();

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Tag cannot be empty.');

        $customer->addTag('');
    }

    public function test_cannot_add_empty_allergen(): void
    {
        $customer = $this->createCustomer();

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Allergen cannot be empty.');

        $customer->addAllergen('');
    }

    public function test_cannot_add_empty_dietary_pattern(): void
    {
        $customer = $this->createCustomer();

        $this->expectException(\DomainException::class);
        $this->expectExceptionMessage('Dietary pattern cannot be empty.');

        $customer->addDietaryPattern('');
    }

    public function test_tags_are_normalized_to_lowercase(): void
    {
        $customer = $this->createCustomer();

        $customer->addTag('VIP');
        $customer->addTag('Priority');

        $this->assertContains('vip', $customer->getTags());
        $this->assertContains('priority', $customer->getTags());
    }

    public function test_allergens_are_normalized_to_lowercase(): void
    {
        $customer = $this->createCustomer();

        $customer->addAllergen('GLUTEN');
        $customer->addAllergen('Dairy');

        $this->assertContains('gluten', $customer->getAllergens());
        $this->assertContains('dairy', $customer->getAllergens());
    }

    /**
     * @param  array<string>  $tags
     */
    private function createCustomer(array $tags = []): CustomerAggregate
    {
        $customerId = $this->createMockCustomerId('customer-'.uniqid());

        return CustomerAggregate::create(
            customerId: $customerId,
            tenantId: 'tenant-456',
            name: 'John Doe',
            email: 'john@example.com',
            tags: $tags,
        );
    }

    private function createMockCustomerId(string $id): CustomerId
    {
        return CustomerId::fromString($id);
    }
}
