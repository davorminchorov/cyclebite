<?php

declare(strict_types=1);

namespace CycleBite\Portal\GetPortalMenus;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\CustomerManagement\Customer;
use CycleBite\MenuPlanning\CycleMenu;
use CycleBite\MenuPlanning\MenuStatus;
use Illuminate\Support\Collection;

/**
 * Handler for GetPortalMenusQuery.
 *
 * Returns published menus available to the customer, including their subscribed menu.
 */
final readonly class GetPortalMenusHandler implements QueryHandlerInterface
{
    /**
     * @param GetPortalMenusQuery $query
     * @return array{subscribed_menu: CycleMenu|null, available_menus: Collection<int, CycleMenu>}
     */
    public function handle(QueryInterface $query): array
    {
        // Get customer to find their subscribed menu
        $customer = Customer::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->where('id', $query->customerId)
            ->first();

        $subscribedMenu = null;
        if ($customer !== null && $customer->cycle_menu_id !== null) {
            $subscribedMenu = CycleMenu::query()
                ->withoutGlobalScopes()
                ->where('tenant_id', $query->tenantId)
                ->where('id', $customer->cycle_menu_id)
                ->with(['menuDays.items.recipe'])
                ->first();
        }

        // Get all published menus available to the customer
        $availableMenus = CycleMenu::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->where('status', MenuStatus::Published)
            ->with(['menuDays.items.recipe'])
            ->orderBy('starts_on', 'desc')
            ->get();

        return [
            'subscribed_menu' => $subscribedMenu,
            'available_menus' => $availableMenus,
        ];
    }
}
