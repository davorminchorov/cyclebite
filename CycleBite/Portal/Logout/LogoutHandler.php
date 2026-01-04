<?php

declare(strict_types=1);

namespace CycleBite\Portal\Logout;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\CustomerManagement\Customer;

/**
 * Handler for customer portal logout.
 */
final class LogoutHandler implements CommandHandlerInterface
{
    /**
     * Handle the logout command.
     *
     * @param LogoutCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof LogoutCommand);

        $customer = Customer::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $command->tenantId)
            ->where('id', $command->customerId)
            ->first();

        if ($customer === null) {
            return Result::failure('Customer not found.');
        }

        // Revoke all tokens for this customer
        $customer->tokens()->delete();

        return Result::success(true);
    }
}
