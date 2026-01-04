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
2. **Flat Slice Structure** - Slices contain only feature folders, no type-based subfolders
3. **Slice Independence** - Slices don't depend on other slices directly
4. **Shared Kernel** - Cross-cutting concerns live in `app/` (Contracts, Support, etc.)
5. **CQRS Within Slices** - Commands and queries are separate within each slice
6. **Event-Driven Communication** - Slices communicate via domain events

---

## Slice Structure Rules

### Rule 1: CycleBite Root Folder

All slices live under `CycleBite/` in the project root (not under `app/`):

```
project-root/
├── CycleBite/           # All slices live here
│   ├── Tenant/
│   ├── Identity/
│   ├── Catalog/
│   └── ...
├── app/                 # Shared kernel, providers, middleware
├── config/
├── database/
└── ...
```

### Rule 2: Flat Slice Structure

Each slice is **flat** - it contains:
- **Feature folders** for commands and queries (e.g., `RegisterTenant/`, `GetTenantDashboard/`)
- **Files at slice root** for events, models, aggregates, projectors, enums, routes

**DO NOT** create type-based subfolders like `Commands/`, `Queries/`, `Events/`, `Models/`.

### Rule 3: Feature Folders Contain All Related Files

Each feature folder contains everything needed for that feature:
- Command/Query DTO
- Handler
- Form Request (for commands)
- Controller
- API Resource (for queries)
- Test

---

## Directory Structure

```
CycleBite/
├── Tenant/
│   ├── RegisterTenant/                     # Feature folder
│   │   ├── RegisterTenantCommand.php
│   │   ├── RegisterTenantHandler.php
│   │   ├── RegisterTenantRequest.php
│   │   ├── RegisterTenantController.php
│   │   └── RegisterTenantTest.php
│   ├── ConfigureSettings/
│   │   ├── ConfigureSettingsCommand.php
│   │   ├── ConfigureSettingsHandler.php
│   │   ├── ConfigureSettingsRequest.php
│   │   └── ConfigureSettingsController.php
│   ├── ConfigureMealPeriods/
│   │   └── ...
│   ├── ArchiveTenant/
│   │   └── ...
│   ├── ReactivateTenant/
│   │   └── ...
│   ├── GetTenantDashboard/                 # Query feature folder
│   │   ├── GetTenantDashboardQuery.php
│   │   ├── GetTenantDashboardHandler.php
│   │   ├── TenantDashboardResource.php
│   │   └── GetTenantDashboardController.php
│   ├── GetTenantSettings/
│   │   └── ...
│   ├── GetBillingOverview/
│   │   └── ...
│   ├── Tenant.php                          # Model (at slice root)
│   ├── TenantAggregate.php                 # Aggregate (at slice root)
│   ├── TenantProjector.php                 # Projector (at slice root)
│   ├── TenantRegistered.php                # Event (at slice root)
│   ├── TenantSettingsConfigured.php        # Event (at slice root)
│   ├── MealPeriodsConfigured.php           # Event (at slice root)
│   ├── TenantArchived.php                  # Event (at slice root)
│   ├── TenantReactivated.php               # Event (at slice root)
│   ├── BillingStatus.php                   # Enum (at slice root)
│   ├── TenantPolicy.php                    # Policy (at slice root)
│   ├── TenantFactory.php                   # Factory (at slice root)
│   └── routes.php                          # Slice routes
│
├── Identity/
│   ├── InviteStaffMember/
│   │   ├── InviteStaffMemberCommand.php
│   │   ├── InviteStaffMemberHandler.php
│   │   ├── InviteStaffMemberRequest.php
│   │   └── InviteStaffMemberController.php
│   ├── AcceptInvitation/
│   │   └── ...
│   ├── Login/
│   │   ├── LoginCommand.php
│   │   ├── LoginHandler.php
│   │   ├── LoginRequest.php
│   │   └── LoginController.php
│   ├── Logout/
│   │   └── ...
│   ├── RefreshToken/
│   │   └── ...
│   ├── AssignRole/
│   │   └── ...
│   ├── DeactivateUser/
│   │   └── ...
│   ├── GetStaffDirectory/
│   │   └── ...
│   ├── GetUserPermissions/
│   │   └── ...
│   ├── User.php                            # Model
│   ├── UserAggregate.php                   # Aggregate
│   ├── UserRole.php                        # Enum
│   ├── StaffMemberInvited.php              # Event
│   ├── StaffMemberRegistered.php           # Event
│   ├── UserLoggedIn.php                    # Event
│   ├── UserLoggedOut.php                   # Event
│   ├── RoleAssigned.php                    # Event
│   ├── UserDeactivated.php                 # Event
│   ├── UserPolicy.php                      # Policy
│   ├── UserFactory.php                     # Factory
│   └── routes.php
│
├── Catalog/
│   ├── CreateCategory/
│   │   └── ...
│   ├── UpdateCategory/
│   │   └── ...
│   ├── ReorderCategories/
│   │   └── ...
│   ├── DeleteCategory/
│   │   └── ...
│   ├── CreateRecipe/
│   │   ├── CreateRecipeCommand.php
│   │   ├── CreateRecipeHandler.php
│   │   ├── CreateRecipeRequest.php
│   │   ├── CreateRecipeController.php
│   │   └── CreateRecipeTest.php
│   ├── UpdateRecipe/
│   │   └── ...
│   ├── UploadRecipeImage/
│   │   └── ...
│   ├── SetNutritionalData/
│   │   └── ...
│   ├── TagAllergens/
│   │   └── ...
│   ├── TagDietaryPatterns/
│   │   └── ...
│   ├── DuplicateRecipe/
│   │   └── ...
│   ├── DeleteRecipe/
│   │   └── ...
│   ├── CreateModifierGroup/
│   │   └── ...
│   ├── AddModifier/
│   │   └── ...
│   ├── UpdateModifier/
│   │   └── ...
│   ├── ReorderModifiers/
│   │   └── ...
│   ├── RemoveModifier/
│   │   └── ...
│   ├── DeleteModifierGroup/
│   │   └── ...
│   ├── SearchRecipes/
│   │   ├── SearchRecipesQuery.php
│   │   ├── SearchRecipesHandler.php
│   │   ├── RecipeSearchResource.php
│   │   └── SearchRecipesController.php
│   ├── GetRecipeDetail/
│   │   └── ...
│   ├── GetCategoryList/
│   │   └── ...
│   ├── GetModifierConfiguration/
│   │   └── ...
│   ├── Category.php                        # Model
│   ├── Recipe.php                          # Model
│   ├── ModifierGroup.php                   # Model
│   ├── Modifier.php                        # Model
│   ├── RecipeAggregate.php                 # Aggregate
│   ├── CategoryAggregate.php               # Aggregate
│   ├── RecipeCatalogProjector.php          # Projector
│   ├── CategoryCreated.php                 # Event
│   ├── CategoryUpdated.php                 # Event
│   ├── CategoryDeleted.php                 # Event
│   ├── RecipeCreated.php                   # Event
│   ├── RecipeUpdated.php                   # Event
│   ├── RecipeDuplicated.php                # Event
│   ├── RecipeDeleted.php                   # Event
│   ├── RecipeImageUploaded.php             # Event
│   ├── NutritionalDataSet.php              # Event
│   ├── AllergensTagged.php                 # Event
│   ├── DietaryPatternsTagged.php           # Event
│   ├── ModifierGroupCreated.php            # Event
│   ├── ModifierAdded.php                   # Event
│   ├── ModifierUpdated.php                 # Event
│   ├── ModifiersReordered.php              # Event
│   ├── ModifierRemoved.php                 # Event
│   ├── ModifierGroupDeleted.php            # Event
│   ├── CategoryFactory.php                 # Factory
│   ├── RecipeFactory.php                   # Factory
│   └── routes.php
│
├── MenuPlanning/
│   ├── CreateCycleMenu/
│   │   └── ...
│   ├── SetCycleLength/
│   │   └── ...
│   ├── ConfigurePauseBehavior/
│   │   └── ...
│   ├── AddMenuDay/
│   │   └── ...
│   ├── AssignRecipeToSlot/
│   │   └── ...
│   ├── RemoveRecipeFromSlot/
│   │   └── ...
│   ├── ReorderMenuItems/
│   │   └── ...
│   ├── SubmitForReview/
│   │   └── ...
│   ├── ApproveMenu/
│   │   └── ...
│   ├── RejectMenu/
│   │   └── ...
│   ├── RequestChanges/
│   │   └── ...
│   ├── PublishMenu/
│   │   └── ...
│   ├── SetStartDate/
│   │   └── ...
│   ├── PauseMenu/
│   │   └── ...
│   ├── ResumeMenu/
│   │   └── ...
│   ├── ArchiveMenu/
│   │   └── ...
│   ├── GetMenuBuilder/
│   │   └── ...
│   ├── GetApprovalQueue/
│   │   └── ...
│   ├── GetPublishedMenuCalendar/
│   │   └── ...
│   ├── GetMenuHistory/
│   │   └── ...
│   ├── CycleMenu.php                       # Model
│   ├── MenuDay.php                         # Model
│   ├── MenuItem.php                        # Model
│   ├── MealPeriod.php                      # Model
│   ├── EditLock.php                        # Model
│   ├── CycleMenuAggregate.php              # Aggregate
│   ├── MenuBuilderProjector.php            # Projector
│   ├── ApprovalQueueProjector.php          # Projector
│   ├── MenuStatus.php                      # Enum
│   ├── PauseBehavior.php                   # Enum
│   ├── CycleMenuCreated.php                # Event
│   ├── CycleLengthSet.php                  # Event
│   ├── PauseBehaviorConfigured.php         # Event
│   ├── MenuDayAdded.php                    # Event
│   ├── RecipeAssignedToSlot.php            # Event
│   ├── RecipeRemovedFromSlot.php           # Event
│   ├── MenuItemsReordered.php              # Event
│   ├── MenuSubmittedForReview.php          # Event
│   ├── MenuApproved.php                    # Event
│   ├── MenuRejected.php                    # Event
│   ├── ChangesRequested.php                # Event
│   ├── MenuPublished.php                   # Event
│   ├── MenuStartDateSet.php                # Event
│   ├── MenuPaused.php                      # Event
│   ├── MenuResumed.php                     # Event
│   ├── MenuArchived.php                    # Event
│   ├── CycleMenuFactory.php                # Factory
│   └── routes.php
│
├── CustomerManagement/
│   ├── CreateCustomer/
│   │   └── ...
│   ├── UpdateCustomer/
│   │   └── ...
│   ├── TagCustomer/
│   │   └── ...
│   ├── UntagCustomer/
│   │   └── ...
│   ├── SetDietaryProfile/
│   │   └── ...
│   ├── AddAllergen/
│   │   └── ...
│   ├── RemoveAllergen/
│   │   └── ...
│   ├── AddDietaryPattern/
│   │   └── ...
│   ├── RemoveDietaryPattern/
│   │   └── ...
│   ├── SelectCycleMenu/
│   │   └── ...
│   ├── DeleteCustomer/
│   │   └── ...
│   ├── GetCustomerDirectory/
│   │   └── ...
│   ├── GetCustomerProfile/
│   │   └── ...
│   ├── GetCustomerDietaryProfile/
│   │   └── ...
│   ├── GetCustomerMenuView/
│   │   └── ...
│   ├── Customer.php                        # Model
│   ├── DietaryProfile.php                  # Model
│   ├── CustomerAggregate.php               # Aggregate
│   ├── DietaryConflictDetector.php         # Process Manager
│   ├── CustomerCreated.php                 # Event
│   ├── CustomerUpdated.php                 # Event
│   ├── CustomerDeleted.php                 # Event
│   ├── CustomerTagged.php                  # Event
│   ├── CustomerUntagged.php                # Event
│   ├── DietaryProfileSet.php               # Event
│   ├── AllergenAdded.php                   # Event
│   ├── AllergenRemoved.php                 # Event
│   ├── DietaryPatternAdded.php             # Event
│   ├── DietaryPatternRemoved.php           # Event
│   ├── CycleMenuSelected.php               # Event
│   ├── DietaryConflictDetected.php         # Event
│   ├── CustomerFactory.php                 # Factory
│   └── routes.php
│
├── Ordering/
│   ├── PlaceOrder/
│   │   └── ...
│   ├── RequestOrderModification/
│   │   └── ...
│   ├── ApproveModification/
│   │   └── ...
│   ├── RejectModification/
│   │   └── ...
│   ├── CancelOrder/
│   │   └── ...
│   ├── ApproveCancellation/
│   │   └── ...
│   ├── ConfirmOrder/
│   │   └── ...
│   ├── StartPreparation/
│   │   └── ...
│   ├── MarkReady/
│   │   └── ...
│   ├── MarkDelivered/
│   │   └── ...
│   ├── CompleteOrder/
│   │   └── ...
│   ├── GetCustomerOrderHistory/
│   │   └── ...
│   ├── GetActiveOrders/
│   │   └── ...
│   ├── GetKitchenDisplay/
│   │   └── ...
│   ├── GetOrderDetail/
│   │   └── ...
│   ├── Order.php                           # Model
│   ├── OrderItem.php                       # Model
│   ├── OrderAggregate.php                  # Aggregate
│   ├── OrderWindowEnforcer.php             # Process Manager
│   ├── KitchenDisplayChannel.php           # Broadcasting
│   ├── OrderStatus.php                     # Enum
│   ├── ChangeRequestStatus.php             # Enum
│   ├── OrderPlaced.php                     # Event
│   ├── OrderConfirmed.php                  # Event
│   ├── PreparationStarted.php              # Event
│   ├── OrderMarkedReady.php                # Event
│   ├── OrderDelivered.php                  # Event
│   ├── OrderCompleted.php                  # Event
│   ├── OrderCancelled.php                  # Event
│   ├── OrderModificationRequested.php      # Event
│   ├── OrderModificationApproved.php       # Event
│   ├── OrderModificationRejected.php       # Event
│   ├── OrderFactory.php                    # Factory
│   └── routes.php
│
├── Billing/
│   ├── GenerateInvoice/
│   │   └── ...
│   ├── SendInvoice/
│   │   └── ...
│   ├── RecordPayment/
│   │   └── ...
│   ├── MarkOverdue/
│   │   └── ...
│   ├── CancelInvoice/
│   │   └── ...
│   ├── AmendInvoice/
│   │   └── ...
│   ├── GetInvoiceList/
│   │   └── ...
│   ├── GetInvoiceDetail/
│   │   └── ...
│   ├── GetOutstandingInvoices/
│   │   └── ...
│   ├── GetPaymentHistory/
│   │   └── ...
│   ├── Invoice.php                         # Model
│   ├── InvoiceAggregate.php                # Aggregate
│   ├── GenerateInvoiceOnOrderPlaced.php    # Listener
│   ├── InvoiceStatus.php                   # Enum
│   ├── InvoiceGenerated.php                # Event
│   ├── InvoiceSent.php                     # Event
│   ├── PaymentRecorded.php                 # Event
│   ├── InvoiceMarkedOverdue.php            # Event
│   ├── InvoiceCancelled.php                # Event
│   ├── InvoiceAmended.php                  # Event
│   ├── InvoiceFactory.php                  # Factory
│   └── routes.php
│
├── Notifications/
│   ├── SendNotification/
│   │   └── ...
│   ├── GetNotificationCenter/
│   │   └── ...
│   ├── GetCommunicationLog/
│   │   └── ...
│   ├── CommunicationLog.php                # Model
│   ├── EmailChannel.php                    # Channel
│   ├── InAppChannel.php                    # Channel
│   ├── OnMenuSubmittedForReview.php        # Listener
│   ├── OnMenuApproved.php                  # Listener
│   ├── OnMenuPublished.php                 # Listener
│   ├── OnOrderPlaced.php                   # Listener
│   ├── OnOrderConfirmed.php                # Listener
│   ├── OnOrderMarkedReady.php              # Listener
│   ├── OnOrderModificationRequested.php    # Listener
│   ├── OnDietaryConflictDetected.php       # Listener
│   └── routes.php
│
├── Auditing/
│   ├── GetAuditLog/
│   │   └── ...
│   ├── GetUserActivityLog/
│   │   └── ...
│   ├── GetChangeHistory/
│   │   └── ...
│   ├── AuditLog.php                        # Model
│   ├── AuditEventSubscriber.php            # Subscriber
│   └── routes.php
│
├── Reporting/
│   ├── GetDemandForecast/
│   │   └── ...
│   ├── GetMenuPerformance/
│   │   └── ...
│   ├── GetCustomerAnalytics/
│   │   └── ...
│   ├── GetFinancialReports/
│   │   └── ...
│   ├── DemandForecastProjection.php        # Projection
│   ├── MenuPerformanceProjection.php       # Projection
│   ├── CustomerAnalyticsProjection.php     # Projection
│   ├── FinancialReportsProjection.php      # Projection
│   ├── DemandForecastExport.php            # Export
│   ├── MenuPerformanceExport.php           # Export
│   ├── CustomerAnalyticsExport.php         # Export
│   ├── FinancialReportsExport.php          # Export
│   └── routes.php
│
└── Portal/
    ├── PlacePortalOrder/
    │   └── ...
    ├── UpdateProfile/
    │   └── ...
    ├── UpdateDietaryProfile/
    │   └── ...
    ├── GetPortalMenus/
    │   └── ...
    ├── GetPortalOrders/
    │   └── ...
    ├── GetPortalProfile/
    │   └── ...
    └── routes.php
```

---

## Feature Folder Anatomy

Each feature folder follows a consistent structure based on whether it's a command or query.

### Command Feature Structure

```
RegisterTenant/
├── RegisterTenantCommand.php      # Data transfer object
├── RegisterTenantHandler.php      # Business logic
├── RegisterTenantRequest.php      # Form request validation
├── RegisterTenantController.php   # HTTP adapter
└── RegisterTenantTest.php         # Feature test
```

### Query Feature Structure

```
GetTenantDashboard/
├── GetTenantDashboardQuery.php     # Query parameters
├── GetTenantDashboardHandler.php   # Query execution
├── TenantDashboardResource.php     # API resource transformation
├── GetTenantDashboardController.php
└── GetTenantDashboardTest.php      # Feature test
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
| Command | ArchiveTenant | Soft-delete tenant |
| Command | ReactivateTenant | Restore archived tenant |
| Query | GetTenantDashboard | Overview metrics and activity |
| Query | GetTenantSettings | Current configuration |
| Query | GetBillingOverview | Usage and billing info |

**Events Produced:**
- `TenantRegistered`
- `TenantSettingsConfigured`
- `MealPeriodsConfigured`
- `TenantArchived`
- `TenantReactivated`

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
| Command | TagDietaryPatterns | Set dietary patterns |
| Command | DuplicateRecipe | Clone recipe |
| Command | DeleteRecipe | Remove recipe |
| Command | CreateModifierGroup | New modifier group |
| Command | AddModifier | Add modifier option |
| Command | UpdateModifier | Edit modifier |
| Command | ReorderModifiers | Change modifier order |
| Command | RemoveModifier | Delete modifier |
| Command | DeleteModifierGroup | Remove modifier group |
| Query | SearchRecipes | Faceted search |
| Query | GetRecipeDetail | Full recipe info |
| Query | GetCategoryList | Flat category list |
| Query | GetModifierConfiguration | Modifiers for recipe |

**Events Produced:**
- `CategoryCreated`, `CategoryUpdated`, `CategoriesReordered`, `CategoryDeleted`
- `RecipeCreated`, `RecipeUpdated`, `RecipeDuplicated`, `RecipeDeleted`
- `RecipeImageUploaded`, `NutritionalDataSet`, `AllergensTagged`, `DietaryPatternsTagged`
- `ModifierGroupCreated`, `ModifierAdded`, `ModifierUpdated`, `ModifiersReordered`, `ModifierRemoved`, `ModifierGroupDeleted`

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
| Command | RequestChanges | Request modifications |
| Command | PublishMenu | Make live |
| Command | SetStartDate | Set menu start date |
| Command | PauseMenu | Temporarily stop |
| Command | ResumeMenu | Continue after pause |
| Command | ArchiveMenu | End menu lifecycle |
| Query | GetMenuBuilder | Calendar editing view |
| Query | GetApprovalQueue | Pending approvals |
| Query | GetPublishedMenuCalendar | Active menus by date |
| Query | GetMenuHistory | Archived menus |

**Enums:**
```php
enum MenuStatus: string
{
    case Draft = 'draft';
    case PendingReview = 'pending_review';
    case Approved = 'approved';
    case Published = 'published';
    case Paused = 'paused';
    case Archived = 'archived';
}

enum PauseBehavior: string
{
    case Skip = 'skip';
    case Reset = 'reset';
    case Hold = 'hold';
}
```

**Events Produced:**
- `CycleMenuCreated`, `CycleLengthSet`, `PauseBehaviorConfigured`
- `MenuDayAdded`, `RecipeAssignedToSlot`, `RecipeRemovedFromSlot`, `MenuItemsReordered`
- `MenuSubmittedForReview`, `MenuApproved`, `MenuRejected`, `ChangesRequested`
- `MenuPublished`, `MenuStartDateSet`, `MenuPaused`, `MenuResumed`, `MenuArchived`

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
| Command | RemoveDietaryPattern | Remove diet type |
| Command | SelectCycleMenu | Subscribe to menu |
| Command | DeleteCustomer | Remove customer |
| Query | GetCustomerDirectory | Searchable list |
| Query | GetCustomerProfile | Full details |
| Query | GetCustomerDietaryProfile | Dietary info |
| Query | GetCustomerMenuView | Menu with conflicts |

**Process Manager:**
```php
// DietaryConflictDetector.php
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
| Command | RequestOrderModification | Customer requests change |
| Command | ApproveModification | Staff approves change |
| Command | RejectModification | Staff rejects change |
| Command | CancelOrder | Request cancellation |
| Command | ApproveCancellation | Staff approves cancellation |
| Command | ConfirmOrder | Acknowledge order |
| Command | StartPreparation | Begin cooking |
| Command | MarkReady | Ready for pickup/delivery |
| Command | MarkDelivered | Order delivered |
| Command | CompleteOrder | Finalize order |
| Query | GetCustomerOrderHistory | Past orders |
| Query | GetActiveOrders | In-progress orders |
| Query | GetKitchenDisplay | Real-time order feed |
| Query | GetOrderDetail | Full order info |

**Enum:**
```php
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
// OrderWindowEnforcer.php
// Before: PlaceOrder
// Validates order is within tenant's order window
// Throws: OrderCutoffPassedException
```

**Broadcasting:**
```php
// KitchenDisplayChannel.php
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
| Command | AmendInvoice | Line adjustment for modifications |
| Query | GetInvoiceList | All invoices |
| Query | GetInvoiceDetail | Full invoice |
| Query | GetOutstandingInvoices | Unpaid invoices |
| Query | GetPaymentHistory | Payment records |

**Listener:**
```php
// GenerateInvoiceOnOrderPlaced.php
// Listens to: OrderPlaced
// Creates invoice automatically (1:1 with order)
```

**Events Produced:**
- `InvoiceGenerated`, `InvoiceSent`
- `PaymentRecorded`, `InvoiceMarkedOverdue`, `InvoiceCancelled`, `InvoiceAmended`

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
| OrderConfirmed | OnOrderConfirmed | Status update |
| OrderMarkedReady | OnOrderMarkedReady | Ready notification |
| OrderModificationRequested | OnOrderModificationRequested | To staff |
| DietaryConflictDetected | OnDietaryConflictDetected | Alert to staff |

**Channels:**
- `EmailChannel` - Laravel Mail via Postmark/Sendgrid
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
// AuditEventSubscriber.php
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
// DemandForecastProjection.php
// Listens to: OrderPlaced, OrderCancelled
// Maintains: Aggregated quantities per recipe per date

// MenuPerformanceProjection.php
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
class MenuPublished extends DomainEvent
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
    public function handle(MenuPublished $event): void
    {
        // Detect conflicts for customers following this menu
    }
}

// Notifications listens
class OnMenuPublished
{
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
        private Recipe $recipes, // Read-only access to Catalog's model
    ) {}
}
```

---

## Routing Configuration

Each slice defines its own routes at the slice root:

```php
// CycleBite/Catalog/routes.php
<?php

use CycleBite\Catalog\CreateRecipe\CreateRecipeController;
use CycleBite\Catalog\SearchRecipes\SearchRecipesController;
use CycleBite\Catalog\GetRecipeDetail\GetRecipeDetailController;
use CycleBite\Catalog\UpdateRecipe\UpdateRecipeController;
use CycleBite\Catalog\DeleteRecipe\DeleteRecipeController;
use CycleBite\Catalog\DuplicateRecipe\DuplicateRecipeController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'tenant'])->prefix('api/v1')->group(function () {
    Route::get('/recipes', SearchRecipesController::class);
    Route::post('/recipes', CreateRecipeController::class);
    Route::get('/recipes/{recipe}', GetRecipeDetailController::class);
    Route::patch('/recipes/{recipe}', UpdateRecipeController::class);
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
        $slicePath = base_path("CycleBite/{$slice}");

        // Load routes
        $routeFile = "{$slicePath}/routes.php";
        if (file_exists($routeFile)) {
            $this->loadRoutesFrom($routeFile);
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
// app/Support/Result/Result.php
readonly class Result
{
    private function __construct(
        private bool $success,
        private mixed $value = null,
        private ?string $error = null,
    ) {}

    public static function success(mixed $value = null): self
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

---

## Testing Strategy

### In-Slice Tests

Tests live within their feature directories:

```
CycleBite/
├── Catalog/
│   ├── CreateRecipe/
│   │   ├── CreateRecipeCommand.php
│   │   ├── CreateRecipeHandler.php
│   │   └── CreateRecipeTest.php        # Test lives with the feature
│   ├── SearchRecipes/
│   │   ├── SearchRecipesQuery.php
│   │   ├── SearchRecipesHandler.php
│   │   └── SearchRecipesTest.php       # Test lives with the feature
```

Tests are loaded via custom test discovery in `phpunit.xml`:

```xml
<testsuites>
    <testsuite name="Slices">
        <directory>./CycleBite</directory>
    </testsuite>
</testsuites>
```

### Test Isolation

Each test uses factories defined at the slice root:

```php
// CycleBite/Catalog/CreateRecipe/CreateRecipeTest.php
class CreateRecipeTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_create_recipe(): void
    {
        $tenant = TenantFactory::new()->create();
        $user = UserFactory::new()->menuManager()->forTenant($tenant)->create();
        $category = CategoryFactory::new()->forTenant($tenant)->create();

        $response = $this->actingAs($user)
            ->postJson('/api/v1/recipes', [
                'name' => 'Caesar Salad',
                'category_id' => $category->id,
                'base_price' => 1200,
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

## Migrations

Migrations are stored in the standard `database/migrations` folder, but prefixed with the slice name:

```
database/migrations/
├── 2026_01_04_000001_tenant_create_tenants_table.php
├── 2026_01_04_000002_tenant_create_tenant_events_table.php
├── 2026_01_04_000003_identity_create_users_table.php
├── 2026_01_04_000004_identity_create_user_events_table.php
├── 2026_01_04_000005_catalog_create_categories_table.php
└── ...
```

---

## Slice Creation Checklist

When creating a new slice:

- [ ] Create slice directory under `CycleBite/{SliceName}/`
- [ ] Create feature folders for each command and query
- [ ] Add models at slice root
- [ ] Add events at slice root
- [ ] Add aggregates at slice root (if event-sourced)
- [ ] Add projectors at slice root
- [ ] Add factories at slice root
- [ ] Create `routes.php` at slice root
- [ ] Register in `SliceServiceProvider`
- [ ] Write tests within feature folders
- [ ] Create migrations with slice prefix

---

*Document Version: 3.0*
*Last Updated: 2026-01-04*
