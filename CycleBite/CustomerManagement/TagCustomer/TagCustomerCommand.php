<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\TagCustomer;

use App\Contracts\CommandInterface;

/**
 * Command to add a tag to a customer.
 */
final readonly class TagCustomerCommand implements CommandInterface
{
    public function __construct(
        public string $customerId,
        public string $tag,
    ) {}
}
