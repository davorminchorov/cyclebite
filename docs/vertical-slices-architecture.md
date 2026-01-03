# CycleBite Vertical Slices Architecture

This document defines the vertical slices architecture for CycleBite, organizing code by feature rather than technical layer. Each slice is self-contained and owns its entire stack from HTTP request to database.

---

## Architecture Principles

### Why Vertical Slices?

Traditional layered architecture (Controllers → Services → Repositories) creates:
- **Tight coupling** across features through shared services
- **Shotgun surgery** - one feature change touches many files across layers
- **Cognitive overhead** - understanding a feature requires jumping between layers

Vertical slices solve this by:
- **Encapsulating features** - all code for a feature lives together
- **Enabling independent deployment** - slices can evolve separately
- **Simplifying testing** - test a complete feature in isolation
- **Aligning with domain boundaries** - slices map to bounded contexts

### Core Principles

1. **Feature-First Organization** - Code is organized by what it does, not what it is
2. **Slice Independence** - Slices don't depend on other slices directly
3. **Shared Kernel** - Cross-cutting concerns live in a shared module
4. **CQRS Within Slices** - Commands and queries are separate within each slice
5. **Event-Driven Communication** - Slices communicate via domain events

---

## Directory Structure

```
app/
├── Slices/
│   ├── Tenant/
│   │   ├── Commands/
│   │   │   ├── RegisterTenant/
│   │   │   │   ├── RegisterTenantCommand.php
│   │   │   │   ├── RegisterTenantHandler.php
│   │   │   │   ├── RegisterTenantRequest.php
│   │   │   │   └── RegisterTenantController.php
│   │   │   └── ConfigureSettings/
│   │   │       └── ...
│   │   ├── Queries/
│   │   │   ├── GetTenantDashboard/
│   │   │   │   ├── GetTenantDashboardQuery.php
│   │   │   │   ├── GetTenantDashboardHandler.php
│   │   │   │   ├── TenantDashboardResource.php
│   │   │   │   └── GetTenantDashboardController.php
│   │   │   └── GetTenantSettings/
│   │   │       └── ...
│   │   ├── Events/
│   │   │   ├── TenantRegistered.php
│   │   │   └── TenantSettingsConfigured.php
│   │   ├── Models/
│   │   │   └── Tenant.php
│   │   ├── Policies/
│   │   │   └── TenantPolicy.php
│   │   ├── Listeners/
│   │   │   └── ...
│   │   └── routes.php
│   │
│   ├── Identity/
│   │   ├── Commands/
│   │   │   ├── InviteStaffMember/
│   │   │   ├── AcceptInvitation/
│   │   │   ├── Login/
│   │   │   ├── Logout/
│   │   │   └── AssignRole/
│   │   ├── Queries/
│   │   │   ├── GetStaffDirectory/
│   │   │   └── GetUserPermissions/
│   │   ├── Events/
│   │   ├── Models/
│   │   │   └── User.php
│   │   └── routes.php
│   │
│   ├── Catalog/
│   │   ├── Commands/
│   │   │   ├── CreateCategory/
│   │   │   ├── CreateRecipe/
│   │   │   ├── UpdateRecipe/
│   │   │   ├── DuplicateRecipe/
│   │   │   ├── CreateModifierGroup/
│   │   │   └── AddModifier/
│   │   ├── Queries/
│   │   │   ├── SearchRecipes/
│   │   │   ├── GetRecipeDetail/
│   │   │   ├── GetCategoryList/                   # Flat list, not tree
│   │   │   └── GetModifierConfiguration/
│   │   ├── Aggregates/                            # Domain aggregates (event-sourced)
│   │   │   ├── Recipe/
│   │   │   │   └── RecipeAggregate.php
│   │   │   └── Category/
│   │   │       └── CategoryAggregate.php
│   │   ├── Events/
│   │   ├── ReadModels/                            # Eloquent models for queries only
│   │   │   ├── Category.php
│   │   │   ├── Recipe.php
│   │   │   ├── ModifierGroup.php
│   │   │   └── Modifier.php
│   │   ├── Projectors/
│   │   │   └── RecipeCatalogProjector.php
│   │   ├── Migrations/                            # Per-slice migrations
│   │   │   └── 2026_01_03_000001_create_recipes_table.php
│   │   ├── Tests/                                 # Slice-level tests
│   │   └── routes.php
│   │
│   ├── MenuPlanning/
│   │   ├── Commands/
│   │   │   ├── CreateCycleMenu/
│   │   │   ├── AssignRecipeToSlot/
│   │   │   ├── SubmitForReview/
│   │   │   ├── ApproveMenu/
│   │   │   ├── RejectMenu/
│   │   │   ├── PublishMenu/
│   │   │   ├── PauseMenu/
│   │   │   └── ResumeMenu/
│   │   ├── Queries/
│   │   │   ├── GetMenuBuilder/
│   │   │   ├── GetApprovalQueue/
│   │   │   ├── GetPublishedMenuCalendar/
│   │   │   └── GetMenuHistory/
│   │   ├── Events/
│   │   ├── Models/
│   │   │   ├── CycleMenu.php
│   │   │   ├── MenuDay.php
│   │   │   ├── MenuItem.php
│   │   │   └── MealPeriod.php
│   │   ├── StateMachines/
│   │   │   └── MenuStatusStateMachine.php
│   │   └── routes.php
│   │
│   ├── CustomerManagement/
│   │   ├── Commands/
│   │   │   ├── CreateCustomer/
│   │   │   ├── UpdateCustomer/
│   │   │   ├── SetDietaryProfile/
│   │   │   ├── TagCustomer/
│   │   │   └── SelectCycleMenu/
│   │   ├── Queries/
│   │   │   ├── GetCustomerDirectory/
│   │   │   ├── GetCustomerProfile/
│   │   │   └── GetCustomerMenuView/
│   │   ├── Events/
│   │   ├── Models/
│   │   │   ├── Customer.php
│   │   │   └── DietaryProfile.php
│   │   ├── ProcessManagers/
│   │   │   └── DietaryConflictDetector.php
│   │   └── routes.php
│   │
│   ├── Ordering/
│   │   ├── Commands/
│   │   │   ├── PlaceOrder/
│   │   │   ├── RequestModification/
│   │   │   ├── ApproveModification/
│   │   │   ├── ConfirmOrder/
│   │   │   ├── StartPreparation/
│   │   │   ├── MarkReady/
│   │   │   └── CompleteOrder/
│   │   ├── Queries/
│   │   │   ├── GetCustomerOrderHistory/
│   │   │   ├── GetActiveOrders/
│   │   │   ├── GetKitchenDisplay/
│   │   │   └── GetOrderDetail/
│   │   ├── Events/
│   │   ├── Models/
│   │   │   ├── Order.php
│   │   │   └── OrderItem.php
│   │   ├── StateMachines/
│   │   │   └── OrderStatusStateMachine.php
│   │   ├── ProcessManagers/
│   │   │   └── OrderWindowEnforcer.php
│   │   ├── Broadcasting/
│   │   │   └── KitchenDisplayChannel.php
│   │   └── routes.php
│   │
│   ├── Billing/
│   │   ├── Commands/
│   │   │   ├── GenerateInvoice/
│   │   │   ├── SendInvoice/
│   │   │   ├── RecordPayment/
│   │   │   └── MarkOverdue/
│   │   ├── Queries/
│   │   │   ├── GetInvoiceList/
│   │   │   ├── GetInvoiceDetail/
│   │   │   └── GetOutstandingInvoices/
│   │   ├── Events/
│   │   ├── Models/
│   │   │   └── Invoice.php
│   │   ├── StateMachines/
│   │   │   └── InvoiceStatusStateMachine.php
│   │   └── routes.php
│   │
│   ├── Notifications/
│   │   ├── Commands/
│   │   │   └── SendNotification/
│   │   ├── Queries/
│   │   │   ├── GetNotificationCenter/
│   │   │   └── GetCommunicationLog/
│   │   ├── Events/
│   │   ├── Models/
│   │   │   └── CommunicationLog.php
│   │   ├── Channels/
│   │   │   ├── EmailChannel.php
│   │   │   └── InAppChannel.php
│   │   ├── Listeners/
│   │   │   ├── OnMenuSubmittedForReview.php
│   │   │   ├── OnMenuApproved.php
│   │   │   ├── OnMenuPublished.php
│   │   │   ├── OnOrderPlaced.php
│   │   │   └── ...
│   │   └── routes.php
│   │
│   ├── Auditing/
│   │   ├── Queries/
│   │   │   ├── GetAuditLog/
│   │   │   └── GetUserActivityLog/
│   │   ├── Models/
│   │   │   └── AuditLog.php
│   │   ├── Listeners/
│   │   │   └── AuditEventSubscriber.php
│   │   └── routes.php
│   │
│   ├── Reporting/
│   │   ├── Queries/
│   │   │   ├── GetDemandForecast/
│   │   │   ├── GetMenuPerformance/
│   │   │   ├── GetCustomerAnalytics/
│   │   │   └── GetFinancialReports/
│   │   ├── Projections/
│   │   │   ├── DemandForecastProjection.php
│   │   │   ├── MenuPerformanceProjection.php
│   │   │   └── ...
│   │   ├── Exports/
│   │   │   ├── DemandForecastExport.php
│   │   │   └── ...
│   │   └── routes.php
│   │
│   └── Portal/
│       ├── Commands/
│       │   ├── PlacePortalOrder/
│       │   ├── UpdateProfile/
│       │   └── UpdateDietaryProfile/
│       ├── Queries/
│       │   ├── GetPortalMenus/
│       │   ├── GetPortalOrders/
│       │   └── GetPortalProfile/
│       ├── Models/
│       │   └── (uses Customer from CustomerManagement)
│       └── routes.php
│
├── Shared/
│   ├── Contracts/
│   │   ├── CommandInterface.php
│   │   ├── CommandHandlerInterface.php
│   │   ├── QueryInterface.php
│   │   ├── QueryHandlerInterface.php
│   │   └── AggregateRootInterface.php
│   ├── Bus/
│   │   ├── CommandBus.php              # Explicit handler map registration
│   │   ├── QueryBus.php                # Explicit handler map registration
│   │   └── HandlerMap.php              # Command/Query → Handler mappings
│   ├── Result/
│   │   ├── Result.php                  # Custom Result type
│   │   ├── Success.php
│   │   └── Failure.php
│   ├── Identity/
│   │   └── SnowflakeGenerator.php      # Twitter Snowflake ID generation
│   ├── Middleware/
│   │   ├── TenantScope.php
│   │   └── EnsureUserBelongsToTenant.php
│   ├── Traits/
│   │   ├── BelongsToTenant.php
│   │   ├── HasTranslations.php
│   │   ├── HasSnowflakeId.php
│   │   └── Auditable.php
│   ├── ValueObjects/                   # PHP 8.2 readonly classes
│   │   ├── Money.php
│   │   ├── DateRange.php
│   │   └── Email.php
│   ├── Projector/
│   │   ├── ProjectorCheckpoint.php     # Checkpoint tracking for recovery
│   │   └── ProjectorInterface.php
│   └── Exceptions/
│       ├── DomainException.php
│       └── ValidationException.php
│
└── Providers/
    ├── SliceServiceProvider.php
    └── EventServiceProvider.php
```

---

## Slice Anatomy

Each slice follows a consistent internal structure:

### Command Structure

```
Commands/
└── CreateRecipe/
    ├── CreateRecipeCommand.php      # Data transfer object
    ├── CreateRecipeHandler.php      # Business logic
    ├── CreateRecipeRequest.php      # Form request validation
    ├── CreateRecipeController.php   # HTTP adapter
    └── CreateRecipeTest.php         # Feature test (optional, can be in tests/)
```

### Query Structure

```
Queries/
└── GetRecipeDetail/
    ├── GetRecipeDetailQuery.php     # Query parameters
    ├── GetRecipeDetailHandler.php   # Query execution
    ├── RecipeDetailResource.php     # API resource transformation
    └── GetRecipeDetailController.php
```

---

## Slice Details

### 1. Tenant Slice

**Responsibility:** Organization lifecycle, configuration, billing status

| Type | Name | Description |
|------|------|-------------|
| Command | RegisterTenant | Create new tenant with setup wizard |
| Command | ConfigureSettings | Update tenant configuration |
| Command | ConfigureMealPeriods | Define meal periods for tenant |
| Command | UpdateBillingStatus | Change billing status |
| Command | ArchiveTenant | Soft-delete tenant |
| Query | GetTenantDashboard | Overview metrics and activity |
| Query | GetTenantSettings | Current configuration |
| Query | GetBillingOverview | Usage and billing info |

**Events Produced:**
- `TenantRegistered`
- `TenantSettingsConfigured`
- `MealPeriodsConfigured`
- `BillingStatusUpdated`
- `TenantArchived`

---

### 2. Identity Slice

**Responsibility:** Authentication, authorization, user management

| Type | Name | Description |
|------|------|-------------|
| Command | InviteStaffMember | Send invitation email |
| Command | AcceptInvitation | Complete registration |
| Command | Login | Authenticate user |
| Command | Logout | End session |
| Command | RefreshToken | Renew Sanctum token |
| Command | AssignRole | Change user role |
| Command | DeactivateUser | Disable user account |
| Query | GetStaffDirectory | List all staff |
| Query | GetUserPermissions | Computed permissions |

**Events Produced:**
- `StaffMemberInvited`
- `StaffMemberRegistered`
- `UserLoggedIn`
- `UserLoggedOut`
- `RoleAssigned`
- `UserDeactivated`

---

### 3. Catalog Slice

**Responsibility:** Recipe and category management, modifiers

| Type | Name | Description |
|------|------|-------------|
| Command | CreateCategory | New category |
| Command | UpdateCategory | Edit category |
| Command | ReorderCategories | Change sort order |
| Command | DeleteCategory | Remove category |
| Command | CreateRecipe | New recipe |
| Command | UpdateRecipe | Edit recipe |
| Command | UploadRecipeImage | Add/replace image |
| Command | SetNutritionalData | Update nutrition info |
| Command | TagAllergens | Set allergen tags |
| Command | DuplicateRecipe | Clone recipe |
| Command | DeleteRecipe | Remove recipe |
| Command | CreateModifierGroup | New modifier group |
| Command | AddModifier | Add modifier option |
| Command | UpdateModifier | Edit modifier |
| Command | RemoveModifier | Delete modifier |
| Query | SearchRecipes | Faceted search |
| Query | GetRecipeDetail | Full recipe info |
| Query | GetCategoryTree | Category hierarchy |
| Query | GetModifierConfiguration | Modifiers for recipe |

**Events Produced:**
- `CategoryCreated`, `CategoryUpdated`, `CategoryDeleted`
- `RecipeCreated`, `RecipeUpdated`, `RecipeDuplicated`, `RecipeDeleted`
- `RecipeImageUploaded`, `NutritionalDataSet`, `AllergensTagged`
- `ModifierGroupCreated`, `ModifierAdded`, `ModifierUpdated`, `ModifierRemoved`

---

### 4. MenuPlanning Slice

**Responsibility:** Cycle menu creation, approval workflow, publishing

| Type | Name | Description |
|------|------|-------------|
| Command | CreateCycleMenu | New menu |
| Command | SetCycleLength | Configure rotation period |
| Command | ConfigurePauseBehavior | Set pause mode |
| Command | AddMenuDay | Add day to menu |
| Command | AssignRecipeToSlot | Place recipe on day/meal |
| Command | RemoveRecipeFromSlot | Remove assignment |
| Command | ReorderMenuItems | Change display order |
| Command | SubmitForReview | Request approval |
| Command | ApproveMenu | Approve for publishing |
| Command | RejectMenu | Reject with feedback |
| Command | PublishMenu | Make live |
| Command | PauseMenu | Temporarily stop |
| Command | ResumeMenu | Continue after pause |
| Command | ArchiveMenu | End menu lifecycle |
| Query | GetMenuBuilder | Calendar editing view |
| Query | GetApprovalQueue | Pending approvals |
| Query | GetPublishedMenuCalendar | Active menus by date |
| Query | GetMenuHistory | Archived menus |

**State Machine:**
```php
// StateMachines/MenuStatusStateMachine.php
enum MenuStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Approved = 'approved';
    case Published = 'published';
    case Paused = 'paused';
    case Archived = 'archived';
}
```

**Events Produced:**
- `CycleMenuCreated`, `CycleLengthSet`, `PauseBehaviorConfigured`
- `MenuDayAdded`, `RecipeAssignedToSlot`, `RecipeRemovedFromSlot`
- `MenuSubmittedForReview`, `MenuApproved`, `MenuRejected`
- `MenuPublished`, `MenuPaused`, `MenuResumed`, `MenuArchived`

---

### 5. CustomerManagement Slice

**Responsibility:** CRM, dietary profiles, menu subscriptions

| Type | Name | Description |
|------|------|-------------|
| Command | CreateCustomer | New customer |
| Command | UpdateCustomer | Edit customer |
| Command | TagCustomer | Add tag |
| Command | UntagCustomer | Remove tag |
| Command | SetDietaryProfile | Configure dietary needs |
| Command | AddAllergen | Add allergen |
| Command | RemoveAllergen | Remove allergen |
| Command | AddDietaryPattern | Add diet type |
| Command | SelectCycleMenu | Subscribe to menu |
| Command | DeleteCustomer | Remove customer |
| Query | GetCustomerDirectory | Searchable list |
| Query | GetCustomerProfile | Full details |
| Query | GetCustomerDietaryProfile | Dietary info |
| Query | GetCustomerMenuView | Menu with conflicts |

**Process Manager:**
```php
// ProcessManagers/DietaryConflictDetector.php
// Listens to: MenuPublished
// For each customer following the menu, checks dietary conflicts
// Emits: DietaryConflictDetected
```

**Events Produced:**
- `CustomerCreated`, `CustomerUpdated`, `CustomerDeleted`
- `CustomerTagged`, `CustomerUntagged`
- `DietaryProfileSet`, `AllergenAdded`, `AllergenRemoved`
- `DietaryPatternAdded`, `DietaryPatternRemoved`
- `CycleMenuSelected`
- `DietaryConflictDetected`

---

### 6. Ordering Slice

**Responsibility:** Order placement, modifications, fulfillment

| Type | Name | Description |
|------|------|-------------|
| Command | PlaceOrder | Create new order |
| Command | RequestModification | Customer requests change |
| Command | ApproveModification | Staff approves change |
| Command | RejectModification | Staff rejects change |
| Command | CancelOrder | Request cancellation |
| Command | ConfirmOrder | Acknowledge order |
| Command | StartPreparation | Begin cooking |
| Command | MarkReady | Ready for pickup/delivery |
| Command | MarkDelivered | Order delivered |
| Command | CompleteOrder | Finalize order |
| Query | GetCustomerOrderHistory | Past orders |
| Query | GetActiveOrders | In-progress orders |
| Query | GetKitchenDisplay | Real-time order feed |
| Query | GetOrderDetail | Full order info |

**State Machine:**
```php
// StateMachines/OrderStatusStateMachine.php
enum OrderStatus: string
{
    case Placed = 'placed';
    case Confirmed = 'confirmed';
    case InPreparation = 'in_preparation';
    case Ready = 'ready';
    case Delivered = 'delivered';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
}
```

**Process Manager:**
```php
// ProcessManagers/OrderWindowEnforcer.php
// Before: PlaceOrder
// Validates order is within tenant's order window
// Throws: OrderCutoffPassedException
```

**Broadcasting:**
```php
// Broadcasting/KitchenDisplayChannel.php
// Broadcasts order updates via Laravel Reverb
// Events: OrderPlaced, OrderConfirmed, PreparationStarted, etc.
```

**Events Produced:**
- `OrderPlaced`, `OrderConfirmed`, `PreparationStarted`
- `OrderMarkedReady`, `OrderDelivered`, `OrderCompleted`, `OrderCancelled`
- `OrderModificationRequested`, `OrderModificationApproved`, `OrderModificationRejected`

---

### 7. Billing Slice

**Responsibility:** Invoice generation, payment tracking

| Type | Name | Description |
|------|------|-------------|
| Command | GenerateInvoice | Create invoice from order |
| Command | SendInvoice | Email invoice |
| Command | RecordPayment | Mark as paid |
| Command | MarkOverdue | Flag overdue invoice |
| Command | CancelInvoice | Cancel invoice |
| Query | GetInvoiceList | All invoices |
| Query | GetInvoiceDetail | Full invoice |
| Query | GetOutstandingInvoices | Unpaid invoices |
| Query | GetPaymentHistory | Payment records |

**Listener:**
```php
// Listeners/GenerateInvoiceOnOrderPlaced.php
// Listens to: OrderPlaced
// Creates invoice automatically (1:1 with order)
```

**Events Produced:**
- `InvoiceGenerated`, `InvoiceSent`
- `PaymentRecorded`, `InvoiceMarkedOverdue`, `InvoiceCancelled`

---

### 8. Notifications Slice

**Responsibility:** Email and in-app notifications

| Type | Name | Description |
|------|------|-------------|
| Command | SendNotification | Dispatch notification |
| Query | GetNotificationCenter | In-app notifications |
| Query | GetCommunicationLog | History per customer |

**Listeners:**
| Event | Listener | Notification |
|-------|----------|--------------|
| MenuSubmittedForReview | OnMenuSubmittedForReview | To approvers |
| MenuApproved | OnMenuApproved | To submitter |
| MenuPublished | OnMenuPublished | To subscribed customers |
| OrderPlaced | OnOrderPlaced | Confirmation to customer |
| OrderConfirmed | OnOrderStatusChanged | Status update |
| OrderMarkedReady | OnOrderReady | Ready notification |
| OrderModificationRequested | OnModificationRequested | To staff |
| DietaryConflictDetected | OnDietaryConflict | Alert to staff |

**Channels:**
- `EmailChannel` - Laravel Mail
- `InAppChannel` - Laravel Reverb WebSockets

---

### 9. Auditing Slice

**Responsibility:** Change history, activity logs

| Type | Name | Description |
|------|------|-------------|
| Query | GetAuditLog | Changes for entity |
| Query | GetUserActivityLog | User's actions |
| Query | GetChangeHistory | Timeline view |

**Subscriber:**
```php
// Listeners/AuditEventSubscriber.php
// Subscribes to: All domain events
// Records: entity, action, old/new values, user, IP, user agent
```

---

### 10. Reporting Slice

**Responsibility:** Analytics, forecasting, exports

| Type | Name | Description |
|------|------|-------------|
| Query | GetDemandForecast | Quantities needed |
| Query | GetMenuPerformance | Item popularity |
| Query | GetCustomerAnalytics | Ordering patterns |
| Query | GetFinancialReports | Revenue metrics |

**Projections:**
```php
// Projections/DemandForecastProjection.php
// Listens to: OrderPlaced, OrderCancelled
// Maintains: Aggregated quantities per recipe per date

// Projections/MenuPerformanceProjection.php
// Listens to: OrderCompleted
// Maintains: Order counts, ratings per recipe
```

**Exports:**
- CSV export for all report types
- Queued generation for large reports

---

### 11. Portal Slice

**Responsibility:** Customer-facing portal

| Type | Name | Description |
|------|------|-------------|
| Command | PlacePortalOrder | Customer places order |
| Command | UpdateProfile | Edit profile |
| Command | UpdateDietaryProfile | Edit dietary info |
| Query | GetPortalMenus | Available menus |
| Query | GetPortalOrders | Customer's orders |
| Query | GetPortalProfile | Customer profile |

**Notes:**
- Uses Customer model from CustomerManagement
- Separate authentication context (customer vs staff)
- Simplified interface compared to staff ordering

---

## Cross-Slice Communication

### Event-Based Integration

Slices communicate through domain events, never direct dependencies:

```php
// MenuPlanning publishes
class MenuPublished implements DomainEventInterface
{
    public function __construct(
        public string $tenantId,
        public string $menuId,
        public Carbon $publishedAt,
    ) {}
}

// CustomerManagement listens
class DietaryConflictDetector
{
    #[ListensTo(MenuPublished::class)]
    public function handle(MenuPublished $event): void
    {
        // Detect conflicts for customers following this menu
    }
}

// Notifications listens
class OnMenuPublished
{
    #[ListensTo(MenuPublished::class)]
    public function handle(MenuPublished $event): void
    {
        // Send notifications to subscribed customers
    }
}
```

### Shared Read Models

When multiple slices need the same data, use read-only access:

```php
// Ordering needs Recipe data from Catalog
class PlaceOrderHandler
{
    public function __construct(
        private RecipeReadModel $recipes, // Read-only access
    ) {}
}
```

---

## Routing Configuration

Each slice defines its own routes:

```php
// app/Slices/Catalog/routes.php
<?php

use App\Slices\Catalog\Commands\CreateRecipe\CreateRecipeController;
use App\Slices\Catalog\Queries\SearchRecipes\SearchRecipesController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'tenant'])->prefix('api')->group(function () {
    Route::get('/recipes', SearchRecipesController::class);
    Route::post('/recipes', CreateRecipeController::class);
    Route::get('/recipes/{recipe}', GetRecipeDetailController::class);
    Route::put('/recipes/{recipe}', UpdateRecipeController::class);
    Route::delete('/recipes/{recipe}', DeleteRecipeController::class);
    Route::post('/recipes/{recipe}/duplicate', DuplicateRecipeController::class);
});
```

Registered in `SliceServiceProvider`:

```php
// app/Providers/SliceServiceProvider.php
public function boot(): void
{
    $slices = [
        'Tenant',
        'Identity',
        'Catalog',
        'MenuPlanning',
        'CustomerManagement',
        'Ordering',
        'Billing',
        'Notifications',
        'Auditing',
        'Reporting',
        'Portal',
    ];

    foreach ($slices as $slice) {
        $slicePath = app_path("Slices/{$slice}");

        // Load routes
        $routeFile = "{$slicePath}/routes.php";
        if (file_exists($routeFile)) {
            $this->loadRoutesFrom($routeFile);
        }

        // Load migrations (per-slice)
        $migrationsPath = "{$slicePath}/Migrations";
        if (is_dir($migrationsPath)) {
            $this->loadMigrationsFrom($migrationsPath);
        }
    }
}
```

---

## Command & Query Bus

### Handler Registration

Handlers are registered via an explicit handler map in the service provider:

```php
// app/Providers/SliceServiceProvider.php
public function register(): void
{
    $this->app->singleton(HandlerMap::class, function () {
        return new HandlerMap([
            // Catalog slice
            CreateRecipeCommand::class => CreateRecipeHandler::class,
            UpdateRecipeCommand::class => UpdateRecipeHandler::class,
            DuplicateRecipeCommand::class => DuplicateRecipeHandler::class,

            // MenuPlanning slice
            CreateCycleMenuCommand::class => CreateCycleMenuHandler::class,
            ApproveMenuCommand::class => ApproveMenuHandler::class,
            // ... more mappings
        ]);
    });
}
```

### Result Type

Handlers return a custom `Result` type for explicit success/failure handling:

```php
// app/Shared/Result/Result.php
readonly class Result
{
    private function __construct(
        private bool $success,
        private mixed $value = null,
        private ?string $error = null,
    ) {}

    public static function success(mixed $value): self
    {
        return new self(true, $value);
    }

    public static function failure(string $error): self
    {
        return new self(false, error: $error);
    }

    public function isSuccess(): bool
    {
        return $this->success;
    }

    public function getValue(): mixed
    {
        return $this->value;
    }

    public function getError(): ?string
    {
        return $this->error;
    }
}
```

### Command Bus

```php
// app/Shared/Bus/CommandBus.php
interface CommandBus
{
    public function dispatch(CommandInterface $command): Result;
}

// Usage in controller
class CreateRecipeController
{
    public function __invoke(
        CreateRecipeRequest $request,
        CommandBus $bus,
    ): JsonResponse {
        $command = new CreateRecipeCommand(
            tenantId: $request->user()->tenant_id,
            name: $request->validated('name'),
            categoryId: $request->validated('category_id'),
            // ...
        );

        $result = $bus->dispatch($command);

        if (!$result->isSuccess()) {
            return response()->json([
                'errors' => [['detail' => $result->getError()]]
            ], Response::HTTP_UNPROCESSABLE_ENTITY);
        }

        return response()->json(
            new RecipeResource($result->getValue()),
            Response::HTTP_CREATED
        );
    }
}
```

### Query Bus

```php
// app/Shared/Bus/QueryBus.php
interface QueryBus
{
    public function ask(QueryInterface $query): mixed;
}

// Usage in controller
class SearchRecipesController
{
    public function __invoke(
        Request $request,
        QueryBus $bus,
    ): JsonResponse {
        $query = new SearchRecipesQuery(
            tenantId: $request->user()->tenant_id,
            search: $request->query('search'),
            categoryId: $request->query('category_id'),
            allergens: $request->query('exclude_allergens', []),
            // ...
        );

        $results = $bus->ask($query);

        return RecipeResource::collection($results);
    }
}
```

---

## Testing Strategy

### In-Slice Tests

Tests live within their slice directories for complete encapsulation:

```
app/Slices/
├── Catalog/
│   ├── Commands/
│   │   └── CreateRecipe/
│   │       ├── CreateRecipeCommand.php
│   │       ├── CreateRecipeHandler.php
│   │       └── CreateRecipeTest.php        # Test lives with the command
│   ├── Queries/
│   │   └── SearchRecipes/
│   │       ├── SearchRecipesQuery.php
│   │       ├── SearchRecipesHandler.php
│   │       └── SearchRecipesTest.php       # Test lives with the query
│   └── Tests/                              # Slice-level integration tests
│       └── ModifierManagementTest.php
├── MenuPlanning/
│   ├── Commands/
│   │   └── ApproveMenu/
│   │       └── ApproveMenuTest.php
│   └── Tests/
│       └── ApprovalWorkflowTest.php
└── Shared/
    └── ValueObjects/
        ├── Money.php
        └── MoneyTest.php                   # Unit test with value object
```

Tests are loaded via custom test discovery in `phpunit.xml`:

```xml
<testsuites>
    <testsuite name="Slices">
        <directory>./app/Slices</directory>
    </testsuite>
</testsuites>
```

### Test Isolation

Each test uses only its slice's factories and fixtures:

```php
// tests/Feature/Catalog/CreateRecipeTest.php
class CreateRecipeTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_recipe(): void
    {
        $tenant = Tenant::factory()->create();
        $user = User::factory()->menuManager()->for($tenant)->create();
        $category = Category::factory()->for($tenant)->create();

        $response = $this->actingAs($user)
            ->postJson('/api/recipes', [
                'name' => 'Caesar Salad',
                'category_id' => $category->id,
                'base_price' => 12.00,
            ]);

        $response->assertCreated();
        $this->assertDatabaseHas('recipes', [
            'tenant_id' => $tenant->id,
            'name' => 'Caesar Salad',
        ]);
    }
}
```

---

## Multi-Tenancy

### Tenant Scoping

All queries automatically scope to current tenant:

```php
// app/Shared/Traits/BelongsToTenant.php
trait BelongsToTenant
{
    protected static function booted(): void
    {
        static::addGlobalScope('tenant', function (Builder $builder) {
            if ($tenantId = app('current_tenant_id')) {
                $builder->where('tenant_id', $tenantId);
            }
        });

        static::creating(function (Model $model) {
            if ($tenantId = app('current_tenant_id')) {
                $model->tenant_id = $tenantId;
            }
        });
    }
}
```

### Tenant Middleware

```php
// app/Shared/Middleware/TenantScope.php
class TenantScope
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($user = $request->user()) {
            app()->instance('current_tenant_id', $user->tenant_id);
        }

        return $next($request);
    }
}
```

---

## Migration Path

### From Traditional Laravel

1. **Start with new features** - Build new features as slices
2. **Extract existing features** - Move related controllers, services into slices
3. **Consolidate models** - Move models into their owning slice
4. **Remove old structure** - Delete empty `app/Http/Controllers`, `app/Services` directories

### Slice Creation Checklist

- [ ] Create slice directory under `app/Slices/{Name}/`
- [ ] Add Commands/ and Queries/ directories
- [ ] Add Events/ directory for domain events
- [ ] Add Models/ for slice-owned entities
- [ ] Create routes.php for slice routes
- [ ] Register in SliceServiceProvider
- [ ] Create factories for models
- [ ] Write feature tests

---

*Document Version: 2.0*
*Last Updated: 2026-01-03*
