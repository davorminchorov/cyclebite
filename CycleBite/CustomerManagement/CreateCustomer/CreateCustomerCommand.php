<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\CreateCustomer;

use App\Contracts\CommandInterface;

/**
 * Command to create a new customer.
 */
final readonly class CreateCustomerCommand implements CommandInterface
{
    /**
     * @param  array<string>  $tags
     */
    public function __construct(
        public string $tenantId,
        public string $name,
        public string $email,
        public ?string $phone = null,
        public ?string $address = null,
        public ?string $notes = null,
        public array $tags = [],
    ) {}
}
