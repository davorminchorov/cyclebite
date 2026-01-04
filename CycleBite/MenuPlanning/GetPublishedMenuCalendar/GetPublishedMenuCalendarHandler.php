<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning\GetPublishedMenuCalendar;

use App\Contracts\QueryHandlerInterface;
use App\Contracts\QueryInterface;
use Carbon\Carbon;
use CycleBite\MenuPlanning\CycleMenu;
use CycleBite\MenuPlanning\MenuStatus;

/**
 * Handler for GetPublishedMenuCalendarQuery.
 *
 * Returns calendar data for the published menu within the requested date range.
 */
final readonly class GetPublishedMenuCalendarHandler implements QueryHandlerInterface
{
    /**
     * @param GetPublishedMenuCalendarQuery $query
     * @return array<string, mixed>
     */
    public function handle(QueryInterface $query): array
    {
        $publishedMenu = CycleMenu::query()
            ->withoutGlobalScopes()
            ->where('tenant_id', $query->tenantId)
            ->where('status', MenuStatus::Published)
            ->with(['menuDays.menuItems.recipe', 'menuDays.mealPeriod'])
            ->first();

        if ($publishedMenu === null) {
            return [
                'menu' => null,
                'calendar' => [],
            ];
        }

        $startDate = $query->startDate
            ? Carbon::parse($query->startDate)
            : Carbon::today();

        $endDate = $query->endDate
            ? Carbon::parse($query->endDate)
            : $startDate->copy()->addDays(14);

        $calendar = $this->buildCalendar($publishedMenu, $startDate, $endDate);

        return [
            'menu' => $publishedMenu,
            'calendar' => $calendar,
        ];
    }

    /**
     * Build calendar entries for the date range.
     *
     * @return array<string, array<string, mixed>>
     */
    private function buildCalendar(CycleMenu $menu, Carbon $startDate, Carbon $endDate): array
    {
        $calendar = [];
        $menuStartDate = $menu->start_date ? Carbon::parse($menu->start_date) : Carbon::today();
        $cycleLengthDays = $menu->cycle_length_days;

        $currentDate = $startDate->copy();

        while ($currentDate->lte($endDate)) {
            $daysSinceStart = $menuStartDate->diffInDays($currentDate, false);

            if ($daysSinceStart >= 0) {
                $cycleDay = ($daysSinceStart % $cycleLengthDays) + 1;

                $menuDay = $menu->menuDays->firstWhere('day_number', $cycleDay);

                $calendar[$currentDate->toDateString()] = [
                    'date' => $currentDate->toDateString(),
                    'cycle_day' => $cycleDay,
                    'menu_day' => $menuDay ? [
                        'id' => $menuDay->id,
                        'label' => $menuDay->label,
                        'items' => $menuDay->menuItems->map(fn ($item) => [
                            'id' => $item->id,
                            'slot_label' => $item->slot_label,
                            'slot_type' => $item->slot_type,
                            'recipe' => $item->recipe ? [
                                'id' => $item->recipe->id,
                                'name' => $item->recipe->name,
                            ] : null,
                        ])->all(),
                    ] : null,
                ];
            }

            $currentDate->addDay();
        }

        return $calendar;
    }
}
