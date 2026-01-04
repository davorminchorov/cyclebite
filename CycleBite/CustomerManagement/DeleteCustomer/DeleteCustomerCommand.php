<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\DeleteCustomer;

use App\Contracts\CommandInterface;

/**
 * Command to soft delete a customer.
 */
final readonly class DeleteCustomerCommand implements CommandInterface
{
    public function __construct(
        public string $customerId,
    ) {}
}
