<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetCycleMenuDetail;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use CycleBite\MenuPlanning\CycleMenu;

/**
 * Handler for GetCycleMenuDetailQuery.
 */
final readonly class GetCycleMenuDetailHandler implements QueryHandlerInterface
{
    /**
     * @param GetCycleMenuDetailQuery $query
     */
    public function handle(QueryInterface $query): ?CycleMenu
    {
        return CycleMenu::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->where('id', $query->cycleMenuId)
            ->with(['menuDays.menuItems.recipe', 'menuDays.mealPeriod'])
            ->first();
    }
}
