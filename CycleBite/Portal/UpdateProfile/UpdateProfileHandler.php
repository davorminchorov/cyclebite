<?php

declare(strict_types=1);

namespace CycleBite\Portal\UpdateProfile;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\CustomerManagement\Customer;

/**
 * Handler for UpdateProfileCommand.
 *
 * Updates the customer's profile information directly on the read model.
 * For portal self-service updates, we bypass event sourcing for simplicity.
 */
final readonly class UpdateProfileHandler implements CommandHandlerInterface
{
    /**
     * @param UpdateProfileCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof UpdateProfileCommand);

        $customer = Customer::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $command->tenantId)
            ->where('id', $command->customerId)
            ->first();

        if ($customer === null) {
            return Result::failure('Customer not found.');
        }

        $updates = [];

        if ($command->name !== null) {
            $updates['name'] = $command->name;
        }

        if (array_key_exists('phone', get_object_vars($command))) {
            $updates['phone'] = $command->phone;
        }

        if (array_key_exists('address', get_object_vars($command))) {
            $updates['address'] = $command->address;
        }

        if (! empty($updates)) {
            $customer->update($updates);
        }

        return Result::success($command->customerId);
    }
}
