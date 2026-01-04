<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\UpdateCustomer;

use App\Contracts\CommandInterface;

/**
 * Command to update an existing customer.
 */
final readonly class UpdateCustomerCommand implements CommandInterface
{
    public function __construct(
        public string $customerId,
        public ?string $name = null,
        public ?string $email = null,
        public ?string $phone = null,
        public ?string $address = null,
        public ?string $notes = null,
    ) {}
}
