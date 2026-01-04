# CycleBite Implementation Plan

This document outlines the phased implementation approach for CycleBite, a multi-tenant SaaS platform for cycle menu management with integrated CRM capabilities.

---

## Overview

The implementation is organized into 4 phases, each building on the previous. Each phase is broken into vertical slices that can be developed and tested independently.

**Guiding Principles:**
- TDD approach - write tests first
- Event-sourced architecture from day one
- Vertical slices for feature isolation
- Shared kernel for cross-cutting concerns

---

## Phase 0: Foundation & Infrastructure ✅ COMPLETE

Before building features, establish the core infrastructure and shared components.

**Status:** Completed on 2026-01-04
**Commit:** `aeda974` - Implement Phase 0 foundation and infrastructure

### 0.1 Project Setup

- [x] Configure Laravel 12 with Octane (FrankenPHP)
- [x] Set up MySQL 8.4 database
- [x] Configure Redis for cache/queue
- [x] Set up Laravel Horizon for queue management
- [x] Configure Laravel Reverb for WebSockets
- [x] Set up Meilisearch via Laravel Scout
- [ ] Configure AWS S3 for file storage *(deferred to Phase 1)*
- [ ] Set up Postmark/Sendgrid for transactional email *(deferred to Phase 3)*

### 0.2 Shared Kernel

**Note:** Architecture changed from `app/Shared/` to standard Laravel folders (`app/Contracts/`, `app/Support/`, `app/Services/`, etc.) using composition with dependency injection instead of traits.

- [x] **Contracts** (`app/Contracts/`)
  - [x] `CommandInterface.php`
  - [x] `CommandHandlerInterface.php`
  - [x] `QueryInterface.php`
  - [x] `QueryHandlerInterface.php`
  - [x] `AggregateRootInterface.php`

- [x] **Bus Implementation** (`app/Support/Bus/`)
  - [x] `CommandBus.php` with explicit handler map
  - [x] `QueryBus.php` with explicit handler map
  - [x] `HandlerMap.php` for command/query → handler mappings

- [x] **Result Type** (`app/Support/Result/`)
  - [x] `Result.php` with `isSuccess()`, `getValue()`, `getError()`, `map()`, `flatMap()`
  - Note: Single class design instead of separate Success/Failure classes

- [x] **Identity** (`app/Support/Identity/`)
  - [x] `SnowflakeGenerator.php` (Twitter Snowflake IDs via `godruoyi/php-snowflake`)

- [x] **Value Objects** (`app/ValueObjects/`) - PHP 8.2 readonly classes
  - [x] `Money.php` (integer cents with currency, arithmetic operations)
  - [x] `Email.php` (validation, normalization)
  - [x] `DateRange.php` (overlap detection, iteration)

- [x] **Multi-Tenancy** (using composition, not traits)
  - [x] `TenantContext.php` (`app/Scopes/`) - Request-scoped tenant state with `runAs()`, `runWithoutTenant()`
  - [x] `TenantScope.php` (`app/Scopes/`) - Eloquent global scope for tenant filtering
  - [x] `TranslationService.php` (`app/Services/`) - JSON column translations
  - [x] `AuditService.php` (`app/Services/`) - Audit entry creation

- [x] **Middleware** (`app/Http/Middleware/`)
  - [x] `TenantScope.php` (sets current tenant from authenticated user)
  - [x] `EnsureUserBelongsToTenant.php`

- [ ] **Exceptions** *(deferred - will use Laravel's built-in exceptions)*

- [x] **Projector Infrastructure** (`app/Support/EventSourcing/`)
  - [x] `Projector.php` (base projector class)
  - [x] `ProjectorCheckpoint.php` (checkpoint tracking for recovery)

### 0.3 EventSauce Setup

- [x] Install `eventsauce/eventsauce` ^3.7 and `eventsauce/message-repository-for-illuminate` ^1.0
- [x] Configure Illuminate repository (`config/eventsauce.php`)
- [x] Create base aggregate classes (`app/Support/EventSourcing/`):
  - [x] `AggregateRoot.php`
  - [x] `TenantAwareAggregateRoot.php`
  - [x] `DomainEvent.php`
  - [x] `AggregateId.php` (Snowflake-based)
- [ ] Set up per-aggregate event tables structure *(created per slice)*
- [ ] Configure dedicated `projections` queue in Horizon *(deferred to Phase 1)*

### 0.4 Slice Service Provider

- [x] Create `SliceServiceProvider.php` (`app/Providers/`)
  - [x] Auto-load routes from each slice
  - [x] Auto-load migrations from each slice
  - [x] Register handler map for command/query bus
  - [x] Register core services (TenantContext, SnowflakeGenerator, etc.)

### 0.5 JSON:API Foundation

- [x] `JsonApiResource.php` - Base resource with sparse fieldsets support
- [x] `JsonApiCollection.php` - Paginated collections
- [x] `JsonApiError.php` - Standard error responses, validation errors
- [ ] Configure API versioning (`/api/v1/`) *(configured per slice routes)*

### 0.6 Testing Infrastructure

- [x] Configure PHPUnit for slice-based test discovery (`phpunit.xml`)
- [x] Unit tests for foundation (58 tests, 103 assertions):
  - [x] `ResultTest.php` (11 tests)
  - [x] `MoneyTest.php` (14 tests)
  - [x] `EmailTest.php` (7 tests)
  - [x] `DateRangeTest.php` (9 tests)
  - [x] `HandlerMapTest.php` (7 tests)
  - [x] `TenantContextTest.php` (5 tests)
- [ ] Create base test case classes *(will add as needed)*
- [ ] Set up factory traits for common patterns *(will add in Phase 1)*

---

## Phase 1: Menu Management Core (MVP)

### 1.1 Tenant Slice (`CycleBite/Tenant/`) ✅ COMPLETE

**Status:** Completed on 2026-01-04

**Note:** Slices are now placed in `CycleBite/` folder (flat structure, no nested `app/Slices/`).

**Commands:**
- [x] `RegisterTenant/`
  - [x] `RegisterTenantCommand.php`
  - [x] `RegisterTenantHandler.php`
  - [x] `RegisterTenantRequest.php`
  - [x] `RegisterTenantController.php`
  - [x] `RegisterTenantTest.php` (6 tests passing)
  - [x] Event: `TenantRegistered`

- [ ] `ConfigureSettings/` *(deferred to Phase 2)*
- [ ] `ConfigureMealPeriods/` *(deferred to Phase 1.4)*
- [ ] `ArchiveTenant/` *(deferred to Phase 2)*
- [ ] `ReactivateTenant/` *(deferred to Phase 2)*

**Queries:**
- [ ] `GetTenantDashboard/` *(deferred to Phase 2)*
- [ ] `GetTenantSettings/` *(deferred to Phase 2)*
- [ ] `GetBillingOverview/` *(deferred to Phase 2)*

**Models:**
- [x] `Tenant.php` (Eloquent read model with factory)
- [x] `TenantAggregate.php` (Event-sourced aggregate with 6 tests)

**Migrations:**
- [x] `create_tenants_table.php`
- [x] `create_tenant_events_table.php`

**Projectors:**
- [x] `TenantProjector.php`

---

### 1.2 Identity Slice (`CycleBite/Identity/`) ✅ COMPLETE

**Status:** Completed on 2026-01-04

**Commands:**
- [x] `InviteStaffMember/`
  - [x] 7-day invitation expiry
  - [x] Event: `StaffMemberInvited`
  - [x] Tests: 8 passing

- [x] `AcceptInvitation/`
  - [x] Complete registration flow
  - [x] Event: `StaffMemberRegistered`

- [x] `Login/`
  - [x] Sanctum token authentication
  - [x] 15-minute token expiry with silent refresh
  - [x] Rate limiting: 5 attempts/minute per IP
  - [x] Event: `UserLoggedIn`
  - [x] Tests: 5 passing

- [x] `Logout/`
  - [x] Event: `UserLoggedOut`

- [x] `RefreshToken/`
  - [x] Silent token refresh on activity
  - [x] Event: `TokenRefreshed`

- [x] `AssignRole/`
  - [x] Roles: admin, menu_manager, sales_manager, kitchen_staff
  - [x] Event: `RoleAssigned`

- [x] `DeactivateUser/`
  - [x] Soft delete user
  - [x] Event: `UserDeactivated`

**Queries:**
- [x] `GetStaffDirectory/` - List staff with roles
- [x] `GetUserPermissions/` - Computed permissions

**Models:**
- [x] `User.php` (staff model with Sanctum, SoftDeletes, TenantScope)
- [x] `UserAggregate.php` (6 tests passing)
- [x] `UserRole.php` enum (8 tests passing)
- [x] `UserStatus.php` enum
- [x] `UserId.php` (Snowflake-based)

**Migrations:**
- [x] `identity_extend_users_table.php` (adds tenant_id, role, status, invitation fields)
- [x] Sanctum personal_access_tokens migration (published)

**Projectors:**
- [x] `UserProjector.php`

**Policies:**
- [x] `TenantPolicy.php`
- [x] `UserPolicy.php`

**Domain Events:**
- [x] `StaffMemberInvited.php`
- [x] `StaffMemberRegistered.php`
- [x] `UserLoggedIn.php`
- [x] `UserLoggedOut.php`
- [x] `TokenRefreshed.php`
- [x] `RoleAssigned.php`
- [x] `UserDeactivated.php`

**Total Tests:** 29 Identity slice tests (all passing)

---

### 1.3 Catalog Slice (`CycleBite/Catalog/`) ✅ COMPLETE

**Status:** Completed on 2026-01-04

**Category Commands:**
- [x] `CreateCategory/`
  - [x] Flat list (no hierarchy)
  - [x] Event: `CategoryCreated`
  - [x] Tests: 8 passing

- [x] `UpdateCategory/`
  - [x] Event: `CategoryUpdated`

- [x] `ReorderCategories/`
  - [x] Event: `CategoriesReordered`

- [x] `DeleteCategory/`
  - [x] Soft delete
  - [x] Event: `CategoryDeleted`

**Recipe Commands:**
- [x] `CreateRecipe/`
  - [x] Base price in integer cents
  - [x] Event: `RecipeCreated`
  - [x] Tests: 8 passing

- [x] `UpdateRecipe/`
  - [x] Event: `RecipeUpdated`

- [ ] `UploadRecipeImage/` *(deferred - requires S3 configuration)*
  - [ ] S3 storage
  - [ ] Transform on upload (multiple sizes)
  - [x] Event: `RecipeImageUploaded` (event ready)

- [x] `SetNutritionalData/`
  - [x] Fixed schema: calories, protein_g, carbs_g, fat_g, fiber_g, sodium_mg
  - [x] Event: `NutritionalDataSet`

- [x] `TagAllergens/`
  - [x] Binary allergens (no severity levels)
  - [x] Event: `AllergensTagged`

- [x] `TagDietaryPatterns/`
  - [x] Event: `DietaryPatternsTagged`

- [ ] `DuplicateRecipe/` *(deferred - UI implementation needed)*
  - [x] Event: `RecipeDuplicated` (event ready)

- [x] `DeleteRecipe/`
  - [x] Soft delete
  - [x] Remove from search index
  - [x] Event: `RecipeDeleted`

**Modifier System (via RecipeAggregate):**
- [x] Modifier events handled internally by RecipeAggregate
- [x] Event: `ModifierGroupCreated`
- [x] Event: `ModifierAdded`
- [x] Event: `ModifierUpdated`
- [x] Event: `ModifiersReordered`
- [x] Event: `ModifierRemoved`
- [x] Event: `ModifierGroupDeleted`
- [ ] Modifier API endpoints *(deferred - will add when frontend needs them)*

**Queries:**
- [x] `SearchRecipes/`
  - [x] Meilisearch-ready (Scout integration)
  - [x] Filters: category, allergens, dietary tags, price range

- [x] `GetRecipeDetail/`
  - [x] Full recipe with modifiers and nutritional data

- [x] `GetCategoryList/`
  - [x] Flat list with sort order

- [ ] `GetModifierConfiguration/` *(deferred - part of GetRecipeDetail)*

**Models (Read Models):**
- [x] `Category.php`
- [x] `Recipe.php`
- [x] `ModifierGroup.php`
- [x] `Modifier.php`

**Aggregates:**
- [x] `RecipeAggregate.php`
- [x] `CategoryAggregate.php`

**Projectors:**
- [x] `CategoryProjector.php`
- [x] `RecipeProjector.php`

**Migrations:**
- [x] `catalog_create_categories_table.php`
- [x] `catalog_create_recipes_table.php`
- [x] `catalog_create_modifier_groups_table.php`
- [x] `catalog_create_modifiers_table.php`
- [x] `catalog_create_category_events_table.php`
- [x] `catalog_create_recipe_events_table.php`

**Scout Configuration:**
- [x] Meilisearch index for recipes (Recipe model uses Searchable trait)
- [x] Searchable attributes configured in `toSearchableArray()`
- [ ] Filterable attributes configuration *(will configure in Meilisearch)*

---

### 1.4 MenuPlanning Slice (`CycleBite/MenuPlanning/`) ✅ COMPLETE

**Status:** Completed on 2026-01-04

**Creation Commands:**
- [x] `CreateCycleMenu/`
  - [x] Command, Handler, Request, Controller
  - [x] Event: `CycleMenuCreated`
  - [x] Test: `CreateCycleMenuTest.php`

- [x] `UpdateCycleMenu/`
  - [x] Event: `CycleMenuUpdated`

- [x] CycleLength via aggregate method
  - [x] Event: `CycleLengthSet`

- [x] PauseBehavior via aggregate method
  - [x] Event: `PauseBehaviorConfigured`

**Menu Building Commands:**
- [x] `AddMenuDay/`
  - [x] Event: `MenuDayAdded`

- [x] `AssignRecipeToSlot/`
  - [x] Day + meal period + recipe
  - [x] Event: `RecipeAssignedToSlot`

- [x] `RemoveRecipeFromSlot/`
  - [x] Event: `RecipeRemovedFromSlot`

- [x] ReorderMenuItems via aggregate
  - [x] Event: `MenuItemsReordered`

**Approval Workflow Commands:**
- [x] `SubmitForReview/`
  - [x] Event: `MenuSubmittedForReview`

- [x] `ApproveMenu/`
  - [x] Event: `MenuApproved`

- [x] `RejectMenu/`
  - [x] With feedback/reason
  - [x] Event: `MenuRejected`

- [x] ChangesRequested via aggregate
  - [x] Event: `ChangesRequested`

**Publishing Commands:**
- [x] `PublishMenu/`
  - [x] Event: `MenuPublished`

- [x] StartDateSet via aggregate
  - [x] Event: `MenuStartDateSet`

**Pause/Resume Commands:**
- [x] `PauseMenu/`
  - [x] With reason
  - [x] Event: `MenuPaused`

- [x] `ResumeMenu/`
  - [x] Event: `MenuResumed`

**Lifecycle Commands:**
- [x] `ArchiveMenu/`
  - [x] Event: `MenuArchived`

**Queries:**
- [x] `GetCycleMenuList/` - List all menus with status filter
- [x] `GetCycleMenuDetail/` - Full menu with days and items
- [x] `GetApprovalQueue/` - Pending approvals
- [x] `GetPublishedMenuCalendar/` - Active menus by date range

**State Machine:**
- [x] `MenuStatus.php` enum with state transition logic
  - States: draft, pending_review, approved, published, paused, archived
  - [x] `canTransitionTo()` method for valid transitions
  - [x] `isEditable()` helper method

**Edit Locking:**
- [x] `EditLock.php` model created
- [x] Migration with 5-minute expiry support
- [ ] Lock acquisition/release commands *(deferred - UI implementation needed)*

**Models (Read Models):**
- [x] `MealPeriod.php`
- [x] `CycleMenu.php`
- [x] `MenuDay.php`
- [x] `MenuItem.php`
- [x] `EditLock.php`

**Factories:**
- [x] `MealPeriodFactory.php`
- [x] `CycleMenuFactory.php`
- [x] `MenuDayFactory.php`
- [x] `MenuItemFactory.php`

**Enums:**
- [x] `MenuStatus.php` (draft, pending_review, approved, published, paused, archived)
- [x] `PauseBehavior.php` (skip, reset, hold)

**Value Object IDs:**
- [x] `CycleMenuId.php` (Snowflake-based)
- [x] `MenuDayId.php`
- [x] `MenuItemId.php`
- [x] `MealPeriodId.php`

**Aggregates:**
- [x] `CycleMenuAggregate.php`
  - [x] Full lifecycle management
  - [x] Business rule enforcement (assertEditable, assertCanTransition)

**Migrations:**
- [x] `menuplanning_create_meal_periods_table.php`
- [x] `menuplanning_create_cycle_menus_table.php`
- [x] `menuplanning_create_menu_days_table.php`
- [x] `menuplanning_create_menu_items_table.php`
- [x] `menuplanning_create_cycle_menu_events_table.php`
- [x] `menuplanning_create_edit_locks_table.php`

**Projectors:**
- [x] `CycleMenuProjector.php`
  - [x] Handles all 17 domain events
  - [x] Updates CycleMenu, MenuDay, MenuItem read models

**Domain Events (17 total):**
- [x] `CycleMenuCreated.php`
- [x] `CycleMenuUpdated.php`
- [x] `CycleLengthSet.php`
- [x] `PauseBehaviorConfigured.php`
- [x] `MenuDayAdded.php`
- [x] `RecipeAssignedToSlot.php`
- [x] `RecipeRemovedFromSlot.php`
- [x] `MenuItemsReordered.php`
- [x] `MenuSubmittedForReview.php`
- [x] `MenuApproved.php`
- [x] `MenuRejected.php`
- [x] `ChangesRequested.php`
- [x] `MenuPublished.php`
- [x] `MenuStartDateSet.php`
- [x] `MenuPaused.php`
- [x] `MenuResumed.php`
- [x] `MenuArchived.php`

**Routes:**
- [x] `routes.php` with all API endpoints under `api/v1/cycle-menus`

**Handler Registration:**
- [x] All command and query handlers registered in `SliceServiceProvider.php`

---

### 1.5 Onboarding Flow (`CycleBite/Onboarding/`) ✅ COMPLETE

**Status:** Completed on 2026-01-04

The onboarding flow is a single-session setup wizard that guides new tenants through initial configuration. It orchestrates existing slice commands and provides progress tracking.

**Setup Wizard:**
- [x] Single session (no save/resume) - frontend handles session state
- [x] Step 1: Basic tenant information (registration provides this)
- [x] Step 2: Configure meal periods (uses existing ConfigureMealPeriods)
- [x] Step 3: Create first category (uses existing CreateCategory)
- [x] Step 4: Create first recipe (uses existing CreateRecipe)
- [x] Step 5: Create first cycle menu (uses existing CreateCycleMenu)
- [x] Step 6: Invite team members (optional, uses existing InviteStaffMember)

**Onboarding Slice Components:**

**Enum:**
- [x] `OnboardingStep.php` - Step enumeration with navigation helpers

**Commands:**
- [x] `CompleteOnboarding/`
  - [x] `CompleteOnboardingCommand.php`
  - [x] `CompleteOnboardingHandler.php`
  - [x] `CompleteOnboardingController.php`
  - [x] `CompleteOnboardingTest.php` (9 tests passing)

**Queries:**
- [x] `GetOnboardingProgress/`
  - [x] `GetOnboardingProgressQuery.php`
  - [x] `GetOnboardingProgressHandler.php`
  - [x] `GetOnboardingProgressController.php`
  - [x] `OnboardingProgress.php` (DTO)
  - [x] `OnboardingProgressResource.php`
  - [x] `GetOnboardingProgressTest.php` (12 tests passing)

**Tests:**
- [x] `OnboardingStepTest.php` (8 tests passing)

**Migrations:**
- [x] `onboarding_add_completed_at_to_tenants.php`

**Routes:**
- [x] `routes.php` with endpoints:
  - GET `/api/v1/onboarding/progress`
  - POST `/api/v1/onboarding/complete`

**Handler Registration:**
- [x] All handlers registered in `SliceServiceProvider.php`

**Total Tests:** 29 Onboarding slice tests (all passing)

---

## Phase 2: Customer & Ordering

### 2.1 CustomerManagement Slice (`CycleBite/CustomerManagement/`) ✅ COMPLETE

**Status:** Completed on 2026-01-04

**Customer Commands:**
- [x] `CreateCustomer/`
  - [x] Freeform tags support (normalized to lowercase, deduplicated)
  - [x] Event: `CustomerCreated`
  - [x] Tests: 8 passing

- [x] `UpdateCustomer/`
  - [x] Event: `CustomerUpdated`

- [x] `TagCustomer/`
  - [x] Event: `CustomerTagged`

- [x] `UntagCustomer/`
  - [x] Event: `CustomerUntagged`

- [x] `DeleteCustomer/`
  - [x] Soft delete (deleted customers cannot be modified)
  - [x] Event: `CustomerDeleted`

**Dietary Profile Commands:**
- [x] `SetDietaryProfile/`
  - [x] Event: `DietaryProfileSet`

- [x] `AddAllergen/`
  - [x] Binary only (no severity), normalized to lowercase
  - [x] Event: `AllergenAdded`

- [x] `RemoveAllergen/`
  - [x] Event: `AllergenRemoved`

- [x] `AddDietaryPattern/`
  - [x] Event: `DietaryPatternAdded`

- [x] `RemoveDietaryPattern/`
  - [x] Event: `DietaryPatternRemoved`

**Menu Selection Commands:**
- [x] `SelectCycleMenu/`
  - [x] Single menu subscription (idempotent - no event if already selected)
  - [x] Event: `CycleMenuSelected`

**Queries:**
- [x] `GetCustomerDirectory/` - Searchable list with tag filters
- [x] `GetCustomerProfile/` - Full details
- [x] `GetCustomerDietaryProfile/` - Dietary info
- [x] `GetCustomerMenuView/` - Menu with conflict indicators

**Process Managers:**
- [x] `DietaryConflictDetector.php`
  - [x] Triggered by: `MenuPublished`
  - [x] Synchronous (blocks publish until complete)
  - [x] Emits: `DietaryConflictDetected`
  - [x] Also supports single customer detection via `detectForCustomer()`

**Models (Read Models):**
- [x] `Customer.php` (Eloquent with Scout searchable, TenantScope)
- [x] `CustomerFactory.php`

**Aggregates:**
- [x] `CustomerAggregate.php`
  - [x] Full lifecycle management
  - [x] Business rule enforcement (cannot modify deleted customer)
  - [x] Tag/allergen normalization (lowercase)
  - [x] Tests: 21 passing

**Value Object IDs:**
- [x] `CustomerId.php` (Snowflake-based)

**Domain Events (12 total):**
- [x] `CustomerCreated.php`
- [x] `CustomerUpdated.php`
- [x] `CustomerTagged.php`
- [x] `CustomerUntagged.php`
- [x] `CustomerDeleted.php`
- [x] `DietaryProfileSet.php`
- [x] `AllergenAdded.php`
- [x] `AllergenRemoved.php`
- [x] `DietaryPatternAdded.php`
- [x] `DietaryPatternRemoved.php`
- [x] `CycleMenuSelected.php`
- [x] `DietaryConflictDetected.php`

**Projectors:**
- [x] `CustomerProjector.php`

**Migrations:**
- [x] `customermanagement_create_customers_table.php`
- [x] `customermanagement_create_customer_events_table.php`

**Routes:**
- [x] `routes.php` with all API endpoints under `api/v1/customers`

**Handler Registration:**
- [x] All command and query handlers registered in `SliceServiceProvider.php`

**Total Tests:** 29 CustomerManagement slice tests (all passing)

---

### 2.2 Ordering Slice (`CycleBite/Ordering/`) ✅ COMPLETE

**Status:** Completed on 2026-01-04

**Order Placement Commands:**
- [x] `PlaceOrder/`
  - [x] Validate all required modifiers selected
  - [x] Order window enforcement (UTC cutoff)
  - [x] Event: `OrderPlaced`

**Modification Request Commands:**
- [x] `RequestOrderModification/`
  - [x] No expiry - remains pending until staff action
  - [x] Event: `OrderModificationRequested`

- [x] `ApproveModification/`
  - [x] Event: `OrderModificationApproved`

- [x] `RejectModification/`
  - [x] Event: `OrderModificationRejected`

- [x] `CancelOrder/`
  - [x] Event: `OrderCancelled`

**Fulfillment Commands:**
- [x] `ConfirmOrder/`
  - [x] Event: `OrderConfirmed`

- [x] `StartPreparation/`
  - [x] Event: `PreparationStarted`

- [x] `MarkReady/`
  - [x] Event: `OrderMarkedReady`

- [x] `MarkDelivered/`
  - [x] Explicit confirmation only
  - [x] Event: `OrderDelivered`

- [x] `CompleteOrder/`
  - [x] Event: `OrderCompleted`

**Queries:**
- [x] `GetCustomerOrderHistory/` - Past orders
- [x] `GetActiveOrders/` - In-progress orders
- [x] `GetKitchenDisplay/` - Real-time order feed
- [x] `GetOrderDetail/` - Full order with line items

**State Machine:**
- [x] `OrderStatus.php` enum
  - States: placed, confirmed, in_preparation, ready, delivered, completed, cancelled
  - [x] `canTransitionTo()` method for valid transitions
  - [x] `isActive()`, `isFulfillable()`, `canBeModified()` helper methods

**Process Managers:**
- [ ] `OrderWindowEnforcer.php` *(deferred - will add when cutoff time enforcement needed)*

**Broadcasting:**
- [ ] `KitchenDisplayChannel.php` *(deferred - will add when real-time display needed)*

**Models:**
- [x] `Order.php` (with TenantScope, relationships)
- [x] `OrderItem.php`
- [x] `OrderFactory.php`
- [x] `OrderItemFactory.php`

**Aggregates:**
- [x] `OrderAggregate.php`
  - [x] Full lifecycle management
  - [x] Modification request handling
  - [x] 41 unit tests passing

**Value Object IDs:**
- [x] `OrderId.php` (Snowflake-based)
- [x] `OrderItemId.php`

**Domain Events (14 total):**
- [x] `OrderPlaced.php`
- [x] `OrderConfirmed.php`
- [x] `PreparationStarted.php`
- [x] `OrderMarkedReady.php`
- [x] `OrderDelivered.php`
- [x] `OrderCompleted.php`
- [x] `OrderCancelled.php`
- [x] `OrderModificationRequested.php`
- [x] `OrderModificationApproved.php`
- [x] `OrderModificationRejected.php`

**Projectors:**
- [x] `OrderProjector.php`

**Migrations:**
- [x] `ordering_create_orders_table.php`
- [x] `ordering_create_order_items_table.php`
- [x] `ordering_create_order_events_table.php`

**Routes:**
- [x] `routes.php` with all API endpoints under `api/v1/orders`

**Total Tests:** 52 Ordering slice tests (11 API + 41 aggregate)

---

### 2.3 Billing Slice (`CycleBite/Billing/`) ✅ COMPLETE

**Status:** Completed on 2026-01-04

**Commands:**
- [x] `GenerateInvoice/`
  - [x] Auto-triggered by `OrderPlaced` (1:1)
  - [x] Event: `InvoiceGenerated`

- [x] `SendInvoice/`
  - [x] Event: `InvoiceSent`

- [x] `RecordPayment/`
  - [x] Partial and full payment support
  - [x] Auto-marks invoice as paid when fully paid
  - [x] Event: `PaymentRecorded`

- [x] `MarkOverdue/`
  - [x] Event: `InvoiceMarkedOverdue`

- [x] `CancelInvoice/`
  - [x] Cannot cancel invoice with payments
  - [x] Event: `InvoiceCancelled`

- [x] `AmendInvoice/`
  - [x] Line adjustment for order modifications
  - [x] Cannot amend below paid amount
  - [x] Event: `InvoiceAmended`

**Queries:**
- [x] `GetInvoiceList/` - All invoices with filters
- [x] `GetInvoiceDetail/` - Full invoice with line items and payments
- [x] `GetOutstandingInvoices/` - Unpaid invoices (draft, sent, overdue)
- [x] `GetPaymentHistory/` - Payment records

**State Machine:**
- [x] `InvoiceStatus.php` enum
  - States: draft, sent, paid, overdue, cancelled
  - [x] `canTransitionTo()` method for valid transitions
  - [x] `isTerminal()`, `isOutstanding()`, `canBeAmended()`, `canRecordPayment()` helper methods
  - [x] 14 tests passing

**Listeners:**
- [x] `GenerateInvoiceOnOrderPlaced.php`
  - [x] Registered in AppServiceProvider

**Models:**
- [x] `Invoice.php` (with TenantScope, relationships to Order, Customer, Payments)
- [x] `Payment.php`
- [x] `InvoiceFactory.php`
- [x] `PaymentFactory.php`

**Aggregates:**
- [x] `InvoiceAggregate.php`
  - [x] Full lifecycle management
  - [x] Payment tracking (paid amount, remaining balance)
  - [x] Business rule enforcement
  - [x] 14 tests passing

**Value Object IDs:**
- [x] `InvoiceId.php` (Snowflake-based)
- [x] `PaymentId.php` (Snowflake-based)

**Domain Events (6 total):**
- [x] `InvoiceGenerated.php`
- [x] `InvoiceSent.php`
- [x] `PaymentRecorded.php`
- [x] `InvoiceMarkedOverdue.php`
- [x] `InvoiceCancelled.php`
- [x] `InvoiceAmended.php`

**Projectors:**
- [x] `InvoiceProjector.php`

**Migrations:**
- [x] `billing_create_invoices_table.php`
- [x] `billing_create_payments_table.php`
- [x] `billing_create_invoice_events_table.php`

**Routes:**
- [x] `routes.php` with all API endpoints under `api/v1/invoices` and `api/v1/payments`

**Total Tests:** 28 Billing slice tests (14 status + 14 aggregate)

---

### 2.4 Portal Slice (`CycleBite/Portal/`) ✅ COMPLETE

**Status:** Completed on 2026-01-04

Customer-facing portal for self-service ordering and profile management. Uses Sanctum authentication separate from staff users, with simplified handlers that write directly to read models (no event sourcing complexity for customer self-service).

**Authentication Commands:**
- [x] `Register/`
  - [x] Sanctum token with 15-minute expiry
  - [x] Existing passwordless customers can set password
  - [x] Tests: 9 passing

- [x] `Login/`
  - [x] Customer-specific Sanctum tokens
  - [x] Rate limited: 5 attempts/minute per IP

- [x] `Logout/`
  - [x] Revokes current token

**Portal Commands:**
- [x] `PlacePortalOrder/`
  - [x] Session-only cart (no persistence)
  - [x] Recipe price validation against tenant
  - [x] Modifier support with price adjustments
  - [x] Tests: 7 passing

- [x] `UpdateProfile/`
  - [x] Customer profile updates (name, phone, address)

- [x] `UpdateDietaryProfile/`
  - [x] Allergens, dietary patterns, special instructions
  - [x] Tests: 7 passing

**Queries:**
- [x] `GetPortalMenus/` - Available published menus with subscribed menu
- [x] `GetPortalOrders/` - Paginated customer order history
- [x] `GetPortalProfile/` - Customer profile with dietary info

**Authentication:**
- [x] Customer Sanctum authentication (separate from staff via `customer` guard)
- [x] Portal-specific rate limiting:
  - Auth endpoints: 5/minute per IP
  - API endpoints: 60/minute per user

**Routes:**
- [x] `routes.php` with all endpoints under `api/v1/portal/{tenantId}`

**Total Tests:** 46 Portal slice tests (all passing)

---

## Phase 3: Operations & Reporting

### 3.1 Notifications Slice (`app/Slices/Notifications/`)

**Commands:**
- [ ] `SendNotification/`
  - [ ] Channel selection (email, in-app)

**Queries:**
- [ ] `GetNotificationCenter/` - In-app feed
- [ ] `GetCommunicationLog/` - History per customer

**Event Listeners:**
- [ ] `OnMenuSubmittedForReview.php` → Notify approvers
- [ ] `OnMenuApproved.php` → Notify submitter
- [ ] `OnMenuPublished.php` → Notify subscribed customers
- [ ] `OnOrderPlaced.php` → Order confirmation
- [ ] `OnOrderConfirmed.php` → Status update
- [ ] `OnOrderMarkedReady.php` → Ready notification
- [ ] `OnOrderModificationRequested.php` → Notify staff
- [ ] `OnDietaryConflictDetected.php` → Alert staff

**Channels:**
- [ ] `EmailChannel.php` - Postmark/Sendgrid
- [ ] `InAppChannel.php` - Laravel Reverb WebSockets

**Models:**
- [ ] `CommunicationLog.php`
  - [ ] Content hash (SHA256)
  - [ ] S3 path for full content

**Migrations:**
- [ ] `create_communication_logs_table.php`

---

### 3.2 Auditing Slice (`app/Slices/Auditing/`)

**Queries:**
- [ ] `GetAuditLog/` - Changes for entity
- [ ] `GetUserActivityLog/` - User's actions
- [ ] `GetChangeHistory/` - Timeline view

**Subscriber:**
- [ ] `AuditEventSubscriber.php`
  - [ ] Subscribes to all domain events
  - [ ] Records: entity, action, old/new values, user, IP, user agent

**Models:**
- [ ] `AuditLog.php`

**Migrations:**
- [ ] `create_audit_logs_table.php`

---

### 3.3 Reporting Slice (`app/Slices/Reporting/`)

**Queries:**
- [ ] `GetDemandForecast/`
  - [ ] Quantities per item for upcoming periods
  - [ ] Confirmed orders only

- [ ] `GetMenuPerformance/`
  - [ ] Popular/unpopular items
  - [ ] Ordering patterns

- [ ] `GetCustomerAnalytics/`
  - [ ] Ordering patterns
  - [ ] Preferences
  - [ ] Dietary distribution

- [ ] `GetFinancialReports/`
  - [ ] Revenue per menu/customer/cycle
  - [ ] No tax calculation

**Projections:**
- [ ] `DemandForecastProjection.php`
  - [ ] Listens: OrderPlaced, OrderCancelled

- [ ] `MenuPerformanceProjection.php`
  - [ ] Listens: OrderCompleted

- [ ] `CustomerAnalyticsProjection.php`
  - [ ] Listens: OrderPlaced + Customer data

- [ ] `FinancialReportsProjection.php`
  - [ ] Listens: InvoiceGenerated, PaymentRecorded

**Exports:**
- [ ] `DemandForecastExport.php`
- [ ] `MenuPerformanceExport.php`
- [ ] `CustomerAnalyticsExport.php`
- [ ] `FinancialReportsExport.php`

**Queue:**
- [ ] Complex reports run on dedicated `reports` queue
- [ ] Async generation with progress tracking

---

### 3.4 Kitchen Display Enhancement

- [ ] Real-time order feed via Laravel Reverb
- [ ] Visual alerts (highlighted/animated, no audio)
- [ ] Filter by meal period, status, date
- [ ] Heartbeat + full sync recovery (every N minutes)

---

## Phase 4: Advanced Features

### 4.1 CSV Import/Export

**Import:**
- [ ] Recipes (name, description, category, price, allergens)
- [ ] Customers (name, email, phone, address, dietary info)
- [ ] Historical menus (for migration)
- [ ] All-or-nothing validation

**Export:**
- [ ] Orders with line items
- [ ] Customer lists
- [ ] Menu data
- [ ] All report types
- [ ] Headers + tenant locale date formatting

### 4.2 Full i18n

- [ ] UI string extraction
- [ ] Content translations via JSON columns
- [ ] Locale preference per user and tenant
- [ ] API response in user's locale only

### 4.3 Advanced Search

- [ ] Enhanced Meilisearch configuration
- [ ] Synonym support
- [ ] Typo tolerance tuning
- [ ] Custom ranking rules

### 4.4 Bulk Operations

- [ ] Bulk update recipes
- [ ] Bulk assign customers to menu
- [ ] Decompose into individual queued jobs
- [ ] Progress tracking

### 4.5 Mobile App Foundation

- [ ] API optimizations for mobile
- [ ] Push notification infrastructure
- [ ] React Native app setup (future)

---

## Queue Configuration

### Horizon Queues

| Queue | Purpose | Workers |
|-------|---------|---------|
| `default` | Standard application jobs | 3 |
| `projections` | EventSauce projectors | 2 |
| `notifications` | Email and in-app notifications | 2 |
| `reports` | Long-running report generation | 1 |

### Failure Handling

- 5 retries with linear delays
- Dead letter to `failed_jobs` table
- Alert on failure

---

## Security Implementation

### Rate Limiting

- [ ] Auth endpoints: 5 attempts/minute per IP
- [ ] API endpoints: Per-endpoint limits
- [ ] Search: Higher limits
- [ ] Export: Lower limits

### Token Management

- [ ] 15-minute expiry
- [ ] Silent refresh on activity
- [ ] Secure cookie storage

### Password Requirements

- [ ] Minimum 8 characters
- [ ] bcrypt hashing

---

## Performance Targets

| Operation | Target |
|-----------|--------|
| Page loads | < 1 second |
| Search results | < 500ms |
| Order placement | < 2 seconds |
| Report generation | Queued (minutes acceptable) |
| Real-time updates | < 100ms latency |

---

## Testing Strategy

### Test Organization

Tests live within slice directories:

```
app/Slices/
├── Catalog/
│   ├── Commands/
│   │   └── CreateRecipe/
│   │       └── CreateRecipeTest.php
│   └── Tests/
│       └── ModifierManagementTest.php
```

### Test Types per Phase

**Phase 1:**
- [ ] Authentication flow tests
- [ ] Recipe CRUD tests
- [ ] Category management tests
- [ ] Modifier system tests
- [ ] Cycle menu creation tests
- [ ] Approval workflow tests
- [ ] Edit locking tests
- [ ] Multi-tenancy isolation tests

**Phase 2:**
- [ ] Customer CRUD tests
- [ ] Dietary profile tests
- [ ] Order placement tests
- [ ] Order cutoff enforcement tests
- [ ] Modification request tests
- [ ] Fulfillment workflow tests
- [ ] Invoice generation tests

**Phase 3:**
- [ ] Notification delivery tests
- [ ] Audit trail tests
- [ ] Report generation tests
- [ ] Real-time update tests

**Phase 4:**
- [ ] Import/export tests
- [ ] i18n tests
- [ ] Bulk operation tests

---

## Deployment Checklist

### Per-Phase Deployment

**Phase 1:**
- [ ] Database migrations
- [ ] Event store tables
- [ ] Horizon configuration
- [ ] S3 bucket setup
- [ ] Meilisearch index setup

**Phase 2:**
- [ ] Additional migrations
- [ ] WebSocket configuration (Reverb)
- [ ] Customer portal routes

**Phase 3:**
- [ ] Email service configuration
- [ ] Notification templates
- [ ] Report queue workers

**Phase 4:**
- [ ] Import job configuration
- [ ] Locale files
- [ ] Mobile API endpoints

---

## Explicitly Not in v1

These features are intentionally excluded from the initial release:

- Webhooks for external integrations
- Tax calculation
- White-label/custom branding
- OAuth for customers
- Draft orders
- Email open/click tracking
- Allergy severity levels
- Multiple menu subscriptions per customer

---

*Document Version: 1.1*
*Last Updated: 2026-01-04*

---

## Progress Summary

| Phase | Status | Completion |
|-------|--------|------------|
| Phase 0: Foundation | ✅ Complete | 2026-01-04 |
| Phase 1.1: Tenant Slice | ✅ Complete | 2026-01-04 |
| Phase 1.2: Identity Slice | ✅ Complete | 2026-01-04 |
| Phase 1.3: Catalog Slice | ✅ Complete | 2026-01-04 |
| Phase 1.4: MenuPlanning Slice | ✅ Complete | 2026-01-04 |
| Phase 1.5: Onboarding Flow | ✅ Complete | 2026-01-04 |
| Phase 2.1: CustomerManagement Slice | ✅ Complete | 2026-01-04 |
| Phase 2.2: Ordering Slice | ✅ Complete | 2026-01-04 |
| Phase 2.3: Billing Slice | ✅ Complete | 2026-01-04 |
| Phase 2.4: Portal Slice | ✅ Complete | 2026-01-04 |
| Phase 3: Operations & Reporting | 🔲 Not Started | - |
| Phase 4: Advanced Features | 🔲 Not Started | - |

**Phase 1 Complete!** All core menu management features are implemented.

**Phase 2 Complete!** Customer management, ordering, billing, and customer portal are all implemented.

**Total Tests:** 307 passing (826 assertions)
