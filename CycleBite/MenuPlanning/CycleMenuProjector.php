<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\Projector;
use Carbon\CarbonImmutable;
use EventSauce\EventSourcing\Message;
use Illuminate\Support\Facades\DB;

/**
 * Projector that builds the CycleMenu, MenuDay, and MenuItem read models from events.
 */
class CycleMenuProjector extends Projector
{
    /**
     * Get the projector name for checkpoint tracking.
     */
    public function projectorName(): string
    {
        return 'cycle_menu_projector';
    }

    /**
     * Reset the projector by truncating the related tables.
     */
    public function reset(): void
    {
        DB::table('menu_items')->truncate();
        DB::table('menu_days')->truncate();
        DB::table('cycle_menus')->truncate();
    }

    /**
     * Apply CycleMenuCreated event - create the cycle menu record.
     */
    protected function applyCycleMenuCreated(CycleMenuCreated $event, Message $message): void
    {
        CycleMenu::create([
            'id' => $event->cycleMenuId,
            'tenant_id' => $event->tenantId,
            'name' => $event->name,
            'description' => $event->description,
            'status' => MenuStatus::Draft,
            'cycle_length_days' => $event->cycleLengthDays,
            'pause_behavior' => PauseBehavior::from($event->pauseBehavior),
            'start_date' => null,
            'current_day_position' => 1,
            'paused_at' => null,
            'created_by' => $event->createdBy,
            'created_at' => CarbonImmutable::parse($event->createdAt),
            'updated_at' => CarbonImmutable::parse($event->createdAt),
        ]);
    }

    /**
     * Apply CycleMenuUpdated event - update name and description.
     */
    protected function applyCycleMenuUpdated(CycleMenuUpdated $event, Message $message): void
    {
        $cycleMenu = CycleMenu::withoutGlobalScopes()->find($event->cycleMenuId);

        if ($cycleMenu === null) {
            return;
        }

        $updates = [
            'updated_at' => CarbonImmutable::parse($event->updatedAt),
        ];

        if ($event->name !== null) {
            $updates['name'] = $event->name;
        }

        if ($event->description !== null) {
            $updates['description'] = $event->description;
        }

        $cycleMenu->update($updates);
    }

    /**
     * Apply CycleLengthSet event - update cycle length.
     */
    protected function applyCycleLengthSet(CycleLengthSet $event, Message $message): void
    {
        CycleMenu::withoutGlobalScopes()
            ->where('id', $event->cycleMenuId)
            ->update([
                'cycle_length_days' => $event->cycleLengthDays,
                'updated_at' => CarbonImmutable::parse($event->setAt),
            ]);
    }

    /**
     * Apply PauseBehaviorConfigured event - update pause behavior.
     */
    protected function applyPauseBehaviorConfigured(PauseBehaviorConfigured $event, Message $message): void
    {
        CycleMenu::withoutGlobalScopes()
            ->where('id', $event->cycleMenuId)
            ->update([
                'pause_behavior' => PauseBehavior::from($event->pauseBehavior),
                'updated_at' => CarbonImmutable::parse($event->configuredAt),
            ]);
    }

    /**
     * Apply MenuDayAdded event - create menu day record.
     */
    protected function applyMenuDayAdded(MenuDayAdded $event, Message $message): void
    {
        $cycleMenu = CycleMenu::withoutGlobalScopes()->find($event->cycleMenuId);

        if ($cycleMenu === null) {
            return;
        }

        MenuDay::create([
            'id' => $event->menuDayId,
            'cycle_menu_id' => $event->cycleMenuId,
            'tenant_id' => $cycleMenu->tenant_id,
            'day_number' => $event->dayNumber,
            'label' => 'Day '.$event->dayNumber,
            'created_at' => CarbonImmutable::parse($event->addedAt),
            'updated_at' => CarbonImmutable::parse($event->addedAt),
        ]);
    }

    /**
     * Apply RecipeAssignedToSlot event - create menu item record.
     */
    protected function applyRecipeAssignedToSlot(RecipeAssignedToSlot $event, Message $message): void
    {
        $menuDay = MenuDay::withoutGlobalScopes()->find($event->menuDayId);

        if ($menuDay === null) {
            return;
        }

        MenuItem::create([
            'id' => $event->menuItemId,
            'menu_day_id' => $event->menuDayId,
            'meal_period_id' => $event->mealPeriodId,
            'recipe_id' => $event->recipeId,
            'tenant_id' => $menuDay->tenant_id,
            'slot_label' => null,
            'slot_type' => null,
            'sort_order' => $event->sortOrder,
            'notes' => null,
            'created_at' => CarbonImmutable::parse($event->assignedAt),
            'updated_at' => CarbonImmutable::parse($event->assignedAt),
        ]);
    }

    /**
     * Apply RecipeRemovedFromSlot event - delete menu item record.
     */
    protected function applyRecipeRemovedFromSlot(RecipeRemovedFromSlot $event, Message $message): void
    {
        MenuItem::withoutGlobalScopes()
            ->where('id', $event->menuItemId)
            ->delete();
    }

    /**
     * Apply MenuItemsReordered event - update sort orders.
     */
    protected function applyMenuItemsReordered(MenuItemsReordered $event, Message $message): void
    {
        foreach ($event->itemOrder as $menuItemId => $sortOrder) {
            MenuItem::withoutGlobalScopes()
                ->where('id', $menuItemId)
                ->update([
                    'sort_order' => $sortOrder,
                    'updated_at' => CarbonImmutable::parse($event->reorderedAt),
                ]);
        }
    }

    /**
     * Apply MenuSubmittedForReview event - update status.
     */
    protected function applyMenuSubmittedForReview(MenuSubmittedForReview $event, Message $message): void
    {
        CycleMenu::withoutGlobalScopes()
            ->where('id', $event->cycleMenuId)
            ->update([
                'status' => MenuStatus::PendingReview,
                'updated_at' => CarbonImmutable::parse($event->submittedAt),
            ]);
    }

    /**
     * Apply MenuApproved event - update status.
     */
    protected function applyMenuApproved(MenuApproved $event, Message $message): void
    {
        CycleMenu::withoutGlobalScopes()
            ->where('id', $event->cycleMenuId)
            ->update([
                'status' => MenuStatus::Approved,
                'updated_at' => CarbonImmutable::parse($event->approvedAt),
            ]);
    }

    /**
     * Apply MenuRejected event - update status back to draft.
     */
    protected function applyMenuRejected(MenuRejected $event, Message $message): void
    {
        CycleMenu::withoutGlobalScopes()
            ->where('id', $event->cycleMenuId)
            ->update([
                'status' => MenuStatus::Draft,
                'updated_at' => CarbonImmutable::parse($event->rejectedAt),
            ]);
    }

    /**
     * Apply ChangesRequested event - update status back to draft.
     */
    protected function applyChangesRequested(ChangesRequested $event, Message $message): void
    {
        CycleMenu::withoutGlobalScopes()
            ->where('id', $event->cycleMenuId)
            ->update([
                'status' => MenuStatus::Draft,
                'updated_at' => CarbonImmutable::parse($event->requestedAt),
            ]);
    }

    /**
     * Apply MenuPublished event - update status.
     */
    protected function applyMenuPublished(MenuPublished $event, Message $message): void
    {
        $updates = [
            'status' => MenuStatus::Published,
            'updated_at' => CarbonImmutable::parse($event->publishedAt),
        ];

        if ($event->startDate !== null) {
            $updates['start_date'] = CarbonImmutable::parse($event->startDate);
        }

        CycleMenu::withoutGlobalScopes()
            ->where('id', $event->cycleMenuId)
            ->update($updates);
    }

    /**
     * Apply MenuStartDateSet event - update start date.
     */
    protected function applyMenuStartDateSet(MenuStartDateSet $event, Message $message): void
    {
        CycleMenu::withoutGlobalScopes()
            ->where('id', $event->cycleMenuId)
            ->update([
                'start_date' => CarbonImmutable::parse($event->startDate),
                'updated_at' => CarbonImmutable::parse($event->setAt),
            ]);
    }

    /**
     * Apply MenuPaused event - update status and set paused_at.
     */
    protected function applyMenuPaused(MenuPaused $event, Message $message): void
    {
        CycleMenu::withoutGlobalScopes()
            ->where('id', $event->cycleMenuId)
            ->update([
                'status' => MenuStatus::Paused,
                'paused_at' => CarbonImmutable::parse($event->pausedAt),
                'updated_at' => CarbonImmutable::parse($event->pausedAt),
            ]);
    }

    /**
     * Apply MenuResumed event - update status and clear paused_at.
     */
    protected function applyMenuResumed(MenuResumed $event, Message $message): void
    {
        CycleMenu::withoutGlobalScopes()
            ->where('id', $event->cycleMenuId)
            ->update([
                'status' => MenuStatus::Published,
                'paused_at' => null,
                'updated_at' => CarbonImmutable::parse($event->resumedAt),
            ]);
    }

    /**
     * Apply MenuArchived event - update status.
     */
    protected function applyMenuArchived(MenuArchived $event, Message $message): void
    {
        CycleMenu::withoutGlobalScopes()
            ->where('id', $event->cycleMenuId)
            ->update([
                'status' => MenuStatus::Archived,
                'updated_at' => CarbonImmutable::parse($event->archivedAt),
            ]);
    }
}
