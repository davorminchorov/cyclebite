<?php

declare(strict_types=1);

namespace CycleBite\CustomerManagement\UntagCustomer;

use App\Contracts\CommandInterface;

/**
 * Command to remove a tag from a customer.
 */
final readonly class UntagCustomerCommand implements CommandInterface
{
    public function __construct(
        public string $customerId,
        public string $tag,
    ) {}
}
