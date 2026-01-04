<?php

declare(strict_types=1);

namespace CycleBite\MenuPlanning;

use App\Support\EventSourcing\AggregateRoot;
use Carbon\CarbonImmutable;

/**
 * Cycle menu aggregate root.
 *
 * Manages the entire menu lifecycle including creation, editing,
 * approval workflow, publishing, pause/resume, and archival.
 */
class CycleMenuAggregate extends AggregateRoot
{
    private string $tenantId = '';
    private string $name = '';
    private ?string $description = null;
    private int $cycleLengthDays = 7;
    private MenuStatus $status;
    private PauseBehavior $pauseBehavior;
    private ?string $startsOn = null;
    private string $createdBy = '';
    private ?string $approvedBy = null;
    private ?string $publishedAt = null;
    private int $pausedAtDayNumber = 0;
    private int $currentDayNumber = 1;

    /** @var array<string, array{day_number: int}> */
    private array $menuDays = [];

    /** @var array<string, array{menu_day_id: string, meal_period_id: string, recipe_id: string, sort_order: int}> */
    private array $menuItems = [];

    private bool $isArchived = false;

    public function __construct(CycleMenuId $id)
    {
        parent::__construct($id);
        $this->status = MenuStatus::Draft;
        $this->pauseBehavior = PauseBehavior::Skip;
    }

    /**
     * Create a new cycle menu.
     */
    public static function create(
        CycleMenuId $cycleMenuId,
        string $tenantId,
        string $name,
        ?string $description,
        int $cycleLengthDays,
        PauseBehavior $pauseBehavior,
        string $createdBy,
    ): self {
        $menu = new self($cycleMenuId);

        $menu->recordThat(new CycleMenuCreated(
            cycleMenuId: $cycleMenuId->toString(),
            tenantId: $tenantId,
            name: $name,
            description: $description,
            cycleLengthDays: $cycleLengthDays,
            pauseBehavior: $pauseBehavior->value,
            createdBy: $createdBy,
            createdAt: CarbonImmutable::now()->toIso8601String(),
        ));

        return $menu;
    }

    /**
     * Update the menu.
     */
    public function update(?string $name = null, ?string $description = null): void
    {
        $this->assertEditable();

        if ($name === null && $description === null) {
            return;
        }

        $this->recordThat(new CycleMenuUpdated(
            cycleMenuId: $this->aggregateRootId()->toString(),
            name: $name,
            description: $description,
            updatedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Set the cycle length.
     */
    public function setCycleLength(int $cycleLengthDays): void
    {
        $this->assertEditable();

        if ($cycleLengthDays < 1 || $cycleLengthDays > 42) {
            throw new \DomainException('Cycle length must be between 1 and 42 days.');
        }

        $this->recordThat(new CycleLengthSet(
            cycleMenuId: $this->aggregateRootId()->toString(),
            cycleLengthDays: $cycleLengthDays,
            setAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Configure pause behavior.
     */
    public function configurePauseBehavior(PauseBehavior $pauseBehavior): void
    {
        $this->assertEditable();

        $this->recordThat(new PauseBehaviorConfigured(
            cycleMenuId: $this->aggregateRootId()->toString(),
            pauseBehavior: $pauseBehavior->value,
            configuredAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Add a menu day.
     */
    public function addMenuDay(MenuDayId $menuDayId, int $dayNumber): void
    {
        $this->assertEditable();

        if ($dayNumber < 1 || $dayNumber > $this->cycleLengthDays) {
            throw new \DomainException("Day number must be between 1 and {$this->cycleLengthDays}.");
        }

        foreach ($this->menuDays as $day) {
            if ($day['day_number'] === $dayNumber) {
                throw new \DomainException("Day {$dayNumber} already exists.");
            }
        }

        $this->recordThat(new MenuDayAdded(
            cycleMenuId: $this->aggregateRootId()->toString(),
            menuDayId: $menuDayId->toString(),
            dayNumber: $dayNumber,
            addedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Assign a recipe to a menu slot.
     */
    public function assignRecipeToSlot(
        MenuItemId $menuItemId,
        string $menuDayId,
        string $mealPeriodId,
        string $recipeId,
        int $sortOrder = 0,
    ): void {
        $this->assertEditable();
        $this->assertMenuDayExists($menuDayId);

        $this->recordThat(new RecipeAssignedToSlot(
            cycleMenuId: $this->aggregateRootId()->toString(),
            menuItemId: $menuItemId->toString(),
            menuDayId: $menuDayId,
            mealPeriodId: $mealPeriodId,
            recipeId: $recipeId,
            sortOrder: $sortOrder,
            assignedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Remove a recipe from a slot.
     */
    public function removeRecipeFromSlot(string $menuItemId): void
    {
        $this->assertEditable();
        $this->assertMenuItemExists($menuItemId);

        $item = $this->menuItems[$menuItemId];

        $this->recordThat(new RecipeRemovedFromSlot(
            cycleMenuId: $this->aggregateRootId()->toString(),
            menuItemId: $menuItemId,
            menuDayId: $item['menu_day_id'],
            mealPeriodId: $item['meal_period_id'],
            removedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Reorder menu items within a slot.
     *
     * @param array<string, int> $itemOrder Map of menu_item_id => sort_order
     */
    public function reorderMenuItems(string $menuDayId, string $mealPeriodId, array $itemOrder): void
    {
        $this->assertEditable();
        $this->assertMenuDayExists($menuDayId);

        $this->recordThat(new MenuItemsReordered(
            cycleMenuId: $this->aggregateRootId()->toString(),
            menuDayId: $menuDayId,
            mealPeriodId: $mealPeriodId,
            itemOrder: $itemOrder,
            reorderedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Submit menu for review.
     */
    public function submitForReview(string $submittedBy): void
    {
        $this->assertCanTransition(MenuStatus::PendingReview);

        $this->recordThat(new MenuSubmittedForReview(
            cycleMenuId: $this->aggregateRootId()->toString(),
            submittedBy: $submittedBy,
            submittedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Approve the menu.
     */
    public function approve(string $approvedBy): void
    {
        $this->assertCanTransition(MenuStatus::Approved);

        $this->recordThat(new MenuApproved(
            cycleMenuId: $this->aggregateRootId()->toString(),
            approvedBy: $approvedBy,
            approvedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Reject the menu.
     */
    public function reject(string $rejectedBy, ?string $reason = null): void
    {
        $this->assertCanTransition(MenuStatus::Draft);

        if ($this->status !== MenuStatus::PendingReview) {
            throw new \DomainException('Can only reject menus that are pending review.');
        }

        $this->recordThat(new MenuRejected(
            cycleMenuId: $this->aggregateRootId()->toString(),
            rejectedBy: $rejectedBy,
            reason: $reason,
            rejectedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Request changes to the menu.
     */
    public function requestChanges(string $requestedBy, string $feedback): void
    {
        if ($this->status !== MenuStatus::PendingReview) {
            throw new \DomainException('Can only request changes on menus that are pending review.');
        }

        $this->recordThat(new ChangesRequested(
            cycleMenuId: $this->aggregateRootId()->toString(),
            requestedBy: $requestedBy,
            feedback: $feedback,
            requestedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Publish the menu.
     */
    public function publish(string $publishedBy): void
    {
        $this->assertCanTransition(MenuStatus::Published);

        $this->recordThat(new MenuPublished(
            cycleMenuId: $this->aggregateRootId()->toString(),
            tenantId: $this->tenantId,
            publishedBy: $publishedBy,
            publishedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Set the start date for the menu.
     */
    public function setStartDate(string $startsOn): void
    {
        if (! in_array($this->status, [MenuStatus::Approved, MenuStatus::Published], true)) {
            throw new \DomainException('Can only set start date for approved or published menus.');
        }

        $this->recordThat(new MenuStartDateSet(
            cycleMenuId: $this->aggregateRootId()->toString(),
            startsOn: $startsOn,
            setAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Pause the menu.
     */
    public function pause(string $pausedBy): void
    {
        $this->assertCanTransition(MenuStatus::Paused);

        $this->recordThat(new MenuPaused(
            cycleMenuId: $this->aggregateRootId()->toString(),
            pauseBehavior: $this->pauseBehavior->value,
            pausedAtDayNumber: $this->currentDayNumber,
            pausedBy: $pausedBy,
            pausedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Resume the menu.
     */
    public function resume(string $resumedBy): void
    {
        $this->assertCanTransition(MenuStatus::Published);

        if ($this->status !== MenuStatus::Paused) {
            throw new \DomainException('Can only resume paused menus.');
        }

        $resumeAtDayNumber = match ($this->pauseBehavior) {
            PauseBehavior::Skip => $this->pausedAtDayNumber,
            PauseBehavior::Reset => 1,
            PauseBehavior::Hold => $this->pausedAtDayNumber,
        };

        $this->recordThat(new MenuResumed(
            cycleMenuId: $this->aggregateRootId()->toString(),
            resumeAtDayNumber: $resumeAtDayNumber,
            resumedBy: $resumedBy,
            resumedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    /**
     * Archive the menu.
     */
    public function archive(string $archivedBy): void
    {
        $this->assertCanTransition(MenuStatus::Archived);

        $this->recordThat(new MenuArchived(
            cycleMenuId: $this->aggregateRootId()->toString(),
            archivedBy: $archivedBy,
            archivedAt: CarbonImmutable::now()->toIso8601String(),
        ));
    }

    // Getters

    public function getTenantId(): string
    {
        return $this->tenantId;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getDescription(): ?string
    {
        return $this->description;
    }

    public function getCycleLengthDays(): int
    {
        return $this->cycleLengthDays;
    }

    public function getStatus(): MenuStatus
    {
        return $this->status;
    }

    public function getPauseBehavior(): PauseBehavior
    {
        return $this->pauseBehavior;
    }

    public function getStartsOn(): ?string
    {
        return $this->startsOn;
    }

    public function getCreatedBy(): string
    {
        return $this->createdBy;
    }

    public function getApprovedBy(): ?string
    {
        return $this->approvedBy;
    }

    public function isArchived(): bool
    {
        return $this->isArchived;
    }

    /**
     * @return array<string, array{day_number: int}>
     */
    public function getMenuDays(): array
    {
        return $this->menuDays;
    }

    /**
     * @return array<string, array{menu_day_id: string, meal_period_id: string, recipe_id: string, sort_order: int}>
     */
    public function getMenuItems(): array
    {
        return $this->menuItems;
    }

    // Apply methods

    protected function applyCycleMenuCreated(CycleMenuCreated $event): void
    {
        $this->tenantId = $event->tenantId;
        $this->name = $event->name;
        $this->description = $event->description;
        $this->cycleLengthDays = $event->cycleLengthDays;
        $this->pauseBehavior = PauseBehavior::from($event->pauseBehavior);
        $this->createdBy = $event->createdBy;
        $this->status = MenuStatus::Draft;
    }

    protected function applyCycleMenuUpdated(CycleMenuUpdated $event): void
    {
        if ($event->name !== null) {
            $this->name = $event->name;
        }
        if ($event->description !== null) {
            $this->description = $event->description;
        }
    }

    protected function applyCycleLengthSet(CycleLengthSet $event): void
    {
        $this->cycleLengthDays = $event->cycleLengthDays;
    }

    protected function applyPauseBehaviorConfigured(PauseBehaviorConfigured $event): void
    {
        $this->pauseBehavior = PauseBehavior::from($event->pauseBehavior);
    }

    protected function applyMenuDayAdded(MenuDayAdded $event): void
    {
        $this->menuDays[$event->menuDayId] = [
            'day_number' => $event->dayNumber,
        ];
    }

    protected function applyRecipeAssignedToSlot(RecipeAssignedToSlot $event): void
    {
        $this->menuItems[$event->menuItemId] = [
            'menu_day_id' => $event->menuDayId,
            'meal_period_id' => $event->mealPeriodId,
            'recipe_id' => $event->recipeId,
            'sort_order' => $event->sortOrder,
        ];
    }

    protected function applyRecipeRemovedFromSlot(RecipeRemovedFromSlot $event): void
    {
        unset($this->menuItems[$event->menuItemId]);
    }

    protected function applyMenuItemsReordered(MenuItemsReordered $event): void
    {
        foreach ($event->itemOrder as $itemId => $sortOrder) {
            if (isset($this->menuItems[$itemId])) {
                $this->menuItems[$itemId]['sort_order'] = $sortOrder;
            }
        }
    }

    protected function applyMenuSubmittedForReview(MenuSubmittedForReview $event): void
    {
        $this->status = MenuStatus::PendingReview;
    }

    protected function applyMenuApproved(MenuApproved $event): void
    {
        $this->status = MenuStatus::Approved;
        $this->approvedBy = $event->approvedBy;
    }

    protected function applyMenuRejected(MenuRejected $event): void
    {
        $this->status = MenuStatus::Draft;
    }

    protected function applyChangesRequested(ChangesRequested $event): void
    {
        $this->status = MenuStatus::Draft;
    }

    protected function applyMenuPublished(MenuPublished $event): void
    {
        $this->status = MenuStatus::Published;
        $this->publishedAt = $event->publishedAt;
    }

    protected function applyMenuStartDateSet(MenuStartDateSet $event): void
    {
        $this->startsOn = $event->startsOn;
    }

    protected function applyMenuPaused(MenuPaused $event): void
    {
        $this->status = MenuStatus::Paused;
        $this->pausedAtDayNumber = $event->pausedAtDayNumber;
    }

    protected function applyMenuResumed(MenuResumed $event): void
    {
        $this->status = MenuStatus::Published;
        $this->currentDayNumber = $event->resumeAtDayNumber;
    }

    protected function applyMenuArchived(MenuArchived $event): void
    {
        $this->status = MenuStatus::Archived;
        $this->isArchived = true;
    }

    // Assertions

    private function assertEditable(): void
    {
        if ($this->isArchived) {
            throw new \DomainException('Cannot modify archived menu.');
        }

        if (! $this->status->isEditable()) {
            throw new \DomainException('Menu is not in an editable state.');
        }
    }

    private function assertCanTransition(MenuStatus $newStatus): void
    {
        if ($this->isArchived) {
            throw new \DomainException('Cannot transition archived menu.');
        }

        if (! $this->status->canTransitionTo($newStatus)) {
            throw new \DomainException(
                "Cannot transition from {$this->status->value} to {$newStatus->value}."
            );
        }
    }

    private function assertMenuDayExists(string $menuDayId): void
    {
        if (! isset($this->menuDays[$menuDayId])) {
            throw new \DomainException("Menu day {$menuDayId} does not exist.");
        }
    }

    private function assertMenuItemExists(string $menuItemId): void
    {
        if (! isset($this->menuItems[$menuItemId])) {
            throw new \DomainException("Menu item {$menuItemId} does not exist.");
        }
    }
}
