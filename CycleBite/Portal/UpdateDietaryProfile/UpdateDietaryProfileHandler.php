<?php

declare(strict_types=1);

namespace CycleBite\Portal\UpdateDietaryProfile;

use App\Contracts\CommandHandlerInterface;
use App\Contracts\CommandInterface;
use App\Support\Result\Result;
use CycleBite\CustomerManagement\Customer;

/**
 * Handler for UpdateDietaryProfileCommand.
 *
 * Updates the customer's dietary information directly on the read model.
 * For portal self-service updates, we bypass event sourcing for simplicity.
 */
final readonly class UpdateDietaryProfileHandler implements CommandHandlerInterface
{
    /**
     * @param UpdateDietaryProfileCommand $command
     */
    public function handle(CommandInterface $command): Result
    {
        assert($command instanceof UpdateDietaryProfileCommand);

        $customer = Customer::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $command->tenantId)
            ->where('id', $command->customerId)
            ->first();

        if ($customer === null) {
            return Result::failure('Customer not found.');
        }

        $updates = [];

        if ($command->allergens !== null) {
            // Normalize allergens to lowercase
            $updates['allergens'] = array_map('strtolower', $command->allergens);
        }

        if ($command->dietaryPatterns !== null) {
            // Normalize dietary patterns to lowercase
            $updates['dietary_patterns'] = array_map('strtolower', $command->dietaryPatterns);
        }

        if (array_key_exists('specialInstructions', get_object_vars($command))) {
            $updates['special_instructions'] = $command->specialInstructions;
        }

        if (! empty($updates)) {
            $customer->update($updates);
        }

        return Result::success($command->customerId);
    }
}
