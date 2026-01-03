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

## Phase 0: Foundation & Infrastructure

Before building features, establish the core infrastructure and shared components.

### 0.1 Project Setup

- [ ] Configure Laravel 12 with Octane (FrankenPHP)
- [ ] Set up MySQL 8.4 database
- [ ] Configure Redis for cache/queue
- [ ] Set up Laravel Horizon for queue management
- [ ] Configure Laravel Reverb for WebSockets
- [ ] Set up Meilisearch via Laravel Scout
- [ ] Configure AWS S3 for file storage
- [ ] Set up Postmark/Sendgrid for transactional email

### 0.2 Shared Kernel (`app/Shared/`)

- [ ] **Contracts**
  - [ ] `CommandInterface.php`
  - [ ] `CommandHandlerInterface.php`
  - [ ] `QueryInterface.php`
  - [ ] `QueryHandlerInterface.php`
  - [ ] `AggregateRootInterface.php`

- [ ] **Bus Implementation**
  - [ ] `CommandBus.php` with explicit handler map
  - [ ] `QueryBus.php` with explicit handler map
  - [ ] `HandlerMap.php` for command/query → handler mappings

- [ ] **Result Type**
  - [ ] `Result.php` with `isSuccess()`, `getValue()`, `getError()`
  - [ ] `Success.php`
  - [ ] `Failure.php`

- [ ] **Identity**
  - [ ] `SnowflakeGenerator.php` (Twitter Snowflake IDs via `godruoyi/php-snowflake`)
  - [ ] Configure Snowflake as default ID generator

- [ ] **Value Objects** (PHP 8.2 readonly classes)
  - [ ] `Money.php` (integer cents with currency)
  - [ ] `Email.php`
  - [ ] `DateRange.php`

- [ ] **Traits**
  - [ ] `BelongsToTenant.php` (global scope + auto-assign tenant_id)
  - [ ] `HasSnowflakeId.php`
  - [ ] `HasTranslations.php` (for i18n JSON columns)
  - [ ] `Auditable.php`

- [ ] **Middleware**
  - [ ] `TenantScope.php` (sets current tenant from authenticated user)
  - [ ] `EnsureUserBelongsToTenant.php`

- [ ] **Exceptions**
  - [ ] `DomainException.php`
  - [ ] `ValidationException.php`

- [ ] **Projector Infrastructure**
  - [ ] `ProjectorInterface.php`
  - [ ] `ProjectorCheckpoint.php` (checkpoint tracking for recovery)

### 0.3 EventSauce Setup

- [ ] Install `eventsauce/laravel-eventsauce`
- [ ] Configure Illuminate repository (Laravel's default database layer)
- [ ] Set up per-aggregate event tables structure
- [ ] Configure dedicated `projections` queue in Horizon
- [ ] Create base aggregate class

### 0.4 Slice Service Provider

- [ ] Create `SliceServiceProvider.php`
  - [ ] Auto-load routes from each slice
  - [ ] Auto-load migrations from each slice
  - [ ] Register handler map for command/query bus

### 0.5 JSON:API Foundation

- [ ] Configure JSON:API response format
- [ ] Set up standard error response format
- [ ] Implement sparse fieldsets support
- [ ] Configure API versioning (`/api/v1/`)

### 0.6 Testing Infrastructure

- [ ] Configure PHPUnit for slice-based test discovery
- [ ] Create base test case classes
- [ ] Set up factory traits for common patterns

---

## Phase 1: Menu Management Core (MVP)

### 1.1 Tenant Slice (`app/Slices/Tenant/`)

**Commands:**
- [ ] `RegisterTenant/`
  - [ ] `RegisterTenantCommand.php`
  - [ ] `RegisterTenantHandler.php`
  - [ ] `RegisterTenantRequest.php`
  - [ ] `RegisterTenantController.php`
  - [ ] `RegisterTenantTest.php`
  - [ ] Event: `TenantRegistered`

- [ ] `ConfigureSettings/`
  - [ ] Settings configuration (timezone, locale, order window rules)
  - [ ] Event: `TenantSettingsConfigured`

- [ ] `ConfigureMealPeriods/`
  - [ ] Event: `MealPeriodsConfigured`

- [ ] `ArchiveTenant/`
  - [ ] Soft delete implementation
  - [ ] Event: `TenantArchived`

- [ ] `ReactivateTenant/`
  - [ ] Restore tenant and all entity links
  - [ ] Event: `TenantReactivated`

**Queries:**
- [ ] `GetTenantDashboard/` - Overview metrics
- [ ] `GetTenantSettings/` - Current configuration
- [ ] `GetBillingOverview/` - Usage and status

**Models:**
- [ ] `Tenant.php` (Eloquent read model)
- [ ] `TenantAggregate.php` (Event-sourced aggregate)

**Migrations:**
- [ ] `create_tenants_table.php`
- [ ] `create_tenant_events_table.php`

**Projectors:**
- [ ] `TenantProjector.php`

---

### 1.2 Identity Slice (`app/Slices/Identity/`)

**Commands:**
- [ ] `InviteStaffMember/`
  - [ ] 7-day invitation expiry
  - [ ] Event: `StaffMemberInvited`

- [ ] `AcceptInvitation/`
  - [ ] Complete registration flow
  - [ ] Event: `StaffMemberRegistered`

- [ ] `Login/`
  - [ ] Sanctum token authentication
  - [ ] 15-minute token expiry with silent refresh
  - [ ] Rate limiting: 5 attempts/minute per IP
  - [ ] Event: `UserLoggedIn`

- [ ] `Logout/`
  - [ ] Event: `UserLoggedOut`

- [ ] `RefreshToken/`
  - [ ] Silent token refresh on activity
  - [ ] Event: `TokenRefreshed`

- [ ] `AssignRole/`
  - [ ] Roles: admin, menu_manager, sales_manager, kitchen_staff
  - [ ] Event: `RoleAssigned`

- [ ] `DeactivateUser/`
  - [ ] Soft delete user
  - [ ] Event: `UserDeactivated`

**Queries:**
- [ ] `GetStaffDirectory/` - List staff with roles
- [ ] `GetUserPermissions/` - Computed permissions

**Models:**
- [ ] `User.php` (staff model)
- [ ] `UserAggregate.php`

**Migrations:**
- [ ] `create_users_table.php`
- [ ] `create_user_events_table.php`

**Policies:**
- [ ] `TenantPolicy.php`
- [ ] `UserPolicy.php`

---

### 1.3 Catalog Slice (`app/Slices/Catalog/`)

**Category Commands:**
- [ ] `CreateCategory/`
  - [ ] Flat list (no hierarchy)
  - [ ] Event: `CategoryCreated`

- [ ] `UpdateCategory/`
  - [ ] Event: `CategoryUpdated`

- [ ] `ReorderCategories/`
  - [ ] Event: `CategoriesReordered`

- [ ] `DeleteCategory/`
  - [ ] Soft delete
  - [ ] Event: `CategoryDeleted`

**Recipe Commands:**
- [ ] `CreateRecipe/`
  - [ ] Base price in integer cents
  - [ ] Event: `RecipeCreated`

- [ ] `UpdateRecipe/`
  - [ ] Event: `RecipeUpdated`

- [ ] `UploadRecipeImage/`
  - [ ] S3 storage
  - [ ] Transform on upload (multiple sizes)
  - [ ] Event: `RecipeImageUploaded`

- [ ] `SetNutritionalData/`
  - [ ] Fixed schema: calories, protein_g, carbs_g, fat_g, fiber_g, sodium_mg
  - [ ] Event: `NutritionalDataSet`

- [ ] `TagAllergens/`
  - [ ] Binary allergens (no severity levels)
  - [ ] Event: `AllergensTagged`

- [ ] `TagDietaryPatterns/`
  - [ ] Event: `DietaryPatternsTagged`

- [ ] `DuplicateRecipe/`
  - [ ] Modal prompt for new name
  - [ ] Event: `RecipeDuplicated`

- [ ] `DeleteRecipe/`
  - [ ] Soft delete
  - [ ] Remove from search index
  - [ ] Event: `RecipeDeleted`

**Modifier Commands:**
- [ ] `CreateModifierGroup/`
  - [ ] All groups are required
  - [ ] Event: `ModifierGroupCreated`

- [ ] `AddModifier/`
  - [ ] Price adjustment (positive/negative/zero)
  - [ ] Event: `ModifierAdded`

- [ ] `UpdateModifier/`
  - [ ] Event: `ModifierUpdated`

- [ ] `ReorderModifiers/`
  - [ ] Event: `ModifiersReordered`

- [ ] `RemoveModifier/`
  - [ ] Event: `ModifierRemoved`

- [ ] `DeleteModifierGroup/`
  - [ ] Event: `ModifierGroupDeleted`

**Queries:**
- [ ] `SearchRecipes/`
  - [ ] Meilisearch faceted search
  - [ ] Filters: category, allergens, dietary tags, price range, recently used
  - [ ] Full-text on name, description

- [ ] `GetRecipeDetail/`
  - [ ] Full recipe with modifiers and nutritional data

- [ ] `GetCategoryList/`
  - [ ] Flat list with sort order

- [ ] `GetModifierConfiguration/`
  - [ ] Modifier groups and options per recipe

**Models (Read Models):**
- [ ] `Category.php`
- [ ] `Recipe.php`
- [ ] `ModifierGroup.php`
- [ ] `Modifier.php`

**Aggregates:**
- [ ] `RecipeAggregate.php`
- [ ] `CategoryAggregate.php`

**Migrations:**
- [ ] `create_categories_table.php`
- [ ] `create_recipes_table.php`
- [ ] `create_modifier_groups_table.php`
- [ ] `create_modifiers_table.php`
- [ ] `create_recipe_events_table.php`
- [ ] `create_category_events_table.php`

**Projectors:**
- [ ] `RecipeCatalogProjector.php`

**Scout Configuration:**
- [ ] Meilisearch index for recipes
- [ ] Searchable attributes configuration
- [ ] Filterable attributes configuration

---

### 1.4 MenuPlanning Slice (`app/Slices/MenuPlanning/`)

**Creation Commands:**
- [ ] `CreateCycleMenu/`
  - [ ] Form wizard step 1
  - [ ] Event: `CycleMenuCreated`

- [ ] `SetCycleLength/`
  - [ ] Typically 2-4 weeks
  - [ ] Event: `CycleLengthSet`

- [ ] `ConfigurePauseBehavior/`
  - [ ] Options: skip, reset, hold
  - [ ] Event: `PauseBehaviorConfigured`

**Menu Building Commands:**
- [ ] `AddMenuDay/`
  - [ ] Event: `MenuDayAdded`

- [ ] `AssignRecipeToSlot/`
  - [ ] Day + meal period + recipe
  - [ ] Event: `RecipeAssignedToSlot`

- [ ] `RemoveRecipeFromSlot/`
  - [ ] Event: `RecipeRemovedFromSlot`

- [ ] `ReorderMenuItems/`
  - [ ] Event: `MenuItemsReordered`

**Approval Workflow Commands:**
- [ ] `SubmitForReview/`
  - [ ] Any change triggers this
  - [ ] Event: `MenuSubmittedForReview`

- [ ] `ApproveMenu/`
  - [ ] Menu Manager or Admin role required
  - [ ] Event: `MenuApproved`

- [ ] `RejectMenu/`
  - [ ] With feedback
  - [ ] Event: `MenuRejected`

- [ ] `RequestChanges/`
  - [ ] Event: `ChangesRequested`

**Publishing Commands:**
- [ ] `PublishMenu/`
  - [ ] Event: `MenuPublished`

- [ ] `SetStartDate/`
  - [ ] Event: `MenuStartDateSet`

**Pause/Resume Commands:**
- [ ] `PauseMenu/`
  - [ ] With behavior selection (skip/reset/hold)
  - [ ] Event: `MenuPaused`

- [ ] `ResumeMenu/`
  - [ ] Event: `MenuResumed`

**Lifecycle Commands:**
- [ ] `ArchiveMenu/`
  - [ ] Event: `MenuArchived`

**Queries:**
- [ ] `GetMenuBuilder/` - Calendar view for editing
- [ ] `GetApprovalQueue/` - Pending approvals
- [ ] `GetPublishedMenuCalendar/` - Active menus by date
- [ ] `GetMenuHistory/` - Archived menus

**State Machine:**
- [ ] `MenuStatusStateMachine.php`
  - States: draft, pending_review, approved, published, paused, archived

**Edit Locking:**
- [ ] Soft-lock on edit (5 minutes)
- [ ] Lock extension on save/heartbeat
- [ ] Auto-release on timeout/cancel/disconnect

**Models:**
- [ ] `CycleMenu.php`
- [ ] `MenuDay.php`
- [ ] `MenuItem.php`
- [ ] `MealPeriod.php`

**Aggregates:**
- [ ] `CycleMenuAggregate.php`

**Migrations:**
- [ ] `create_meal_periods_table.php`
- [ ] `create_cycle_menus_table.php`
- [ ] `create_menu_days_table.php`
- [ ] `create_menu_items_table.php`
- [ ] `create_menu_events_table.php`
- [ ] `create_edit_locks_table.php`

**Projectors:**
- [ ] `MenuBuilderProjector.php`
- [ ] `ApprovalQueueProjector.php`

---

### 1.5 Onboarding Flow

- [ ] Setup wizard (single session, no save/resume)
  - [ ] Step 1: Basic tenant information
  - [ ] Step 2: Configure meal periods
  - [ ] Step 3: Create first category
  - [ ] Step 4: Create first recipe (modifiers optional)
  - [ ] Step 5: Create first cycle menu
  - [ ] Step 6: Invite team members

---

## Phase 2: Customer & Ordering

### 2.1 CustomerManagement Slice (`app/Slices/CustomerManagement/`)

**Customer Commands:**
- [ ] `CreateCustomer/`
  - [ ] Freeform tags support
  - [ ] Event: `CustomerCreated`

- [ ] `UpdateCustomer/`
  - [ ] Event: `CustomerUpdated`

- [ ] `TagCustomer/`
  - [ ] Event: `CustomerTagged`

- [ ] `UntagCustomer/`
  - [ ] Event: `CustomerUntagged`

- [ ] `DeleteCustomer/`
  - [ ] Soft delete
  - [ ] Event: `CustomerDeleted`

**Dietary Profile Commands:**
- [ ] `SetDietaryProfile/`
  - [ ] Event: `DietaryProfileSet`

- [ ] `AddAllergen/`
  - [ ] Binary only (no severity)
  - [ ] Event: `AllergenAdded`

- [ ] `RemoveAllergen/`
  - [ ] Event: `AllergenRemoved`

- [ ] `AddDietaryPattern/`
  - [ ] Event: `DietaryPatternAdded`

- [ ] `RemoveDietaryPattern/`
  - [ ] Event: `DietaryPatternRemoved`

**Menu Selection Commands:**
- [ ] `SelectCycleMenu/`
  - [ ] Single menu subscription
  - [ ] Event: `CycleMenuSelected`

**Queries:**
- [ ] `GetCustomerDirectory/` - Searchable list with tag filters
- [ ] `GetCustomerProfile/` - Full details
- [ ] `GetCustomerDietaryProfile/` - Dietary info
- [ ] `GetCustomerMenuView/` - Menu with conflict indicators

**Process Managers:**
- [ ] `DietaryConflictDetector.php`
  - [ ] Triggered by: `MenuPublished`
  - [ ] Synchronous (blocks publish until complete)
  - [ ] Emits: `DietaryConflictDetected`

**Models:**
- [ ] `Customer.php`
- [ ] `DietaryProfile.php`

**Aggregates:**
- [ ] `CustomerAggregate.php`

**Migrations:**
- [ ] `create_customers_table.php`
- [ ] `create_dietary_profiles_table.php`
- [ ] `create_customer_events_table.php`

---

### 2.2 Ordering Slice (`app/Slices/Ordering/`)

**Order Placement Commands:**
- [ ] `PlaceOrder/`
  - [ ] Validate all required modifiers selected
  - [ ] Order window enforcement (UTC cutoff)
  - [ ] Event: `OrderPlaced`

**Modification Request Commands:**
- [ ] `RequestOrderModification/`
  - [ ] No expiry - remains pending until staff action
  - [ ] Event: `OrderModificationRequested`

- [ ] `ApproveModification/`
  - [ ] Event: `OrderModificationApproved`

- [ ] `RejectModification/`
  - [ ] Event: `OrderModificationRejected`

- [ ] `CancelOrder/`
  - [ ] Event: `OrderCancellationRequested`

- [ ] `ApproveCancellation/`
  - [ ] Event: `OrderCancelled`

**Fulfillment Commands:**
- [ ] `ConfirmOrder/`
  - [ ] Event: `OrderConfirmed`

- [ ] `StartPreparation/`
  - [ ] Event: `PreparationStarted`

- [ ] `MarkReady/`
  - [ ] Event: `OrderMarkedReady`

- [ ] `MarkDelivered/`
  - [ ] Explicit confirmation only
  - [ ] Event: `OrderDelivered`

- [ ] `CompleteOrder/`
  - [ ] Event: `OrderCompleted`

**Queries:**
- [ ] `GetCustomerOrderHistory/` - Past orders
- [ ] `GetActiveOrders/` - In-progress orders
- [ ] `GetKitchenDisplay/` - Real-time order feed
- [ ] `GetOrderDetail/` - Full order with line items

**State Machine:**
- [ ] `OrderStatusStateMachine.php`
  - States: placed, confirmed, in_preparation, ready, delivered, completed, cancelled

**Process Managers:**
- [ ] `OrderWindowEnforcer.php`
  - [ ] Validates cutoff before order placement

**Broadcasting:**
- [ ] `KitchenDisplayChannel.php`
  - [ ] Laravel Reverb WebSocket broadcasting
  - [ ] Heartbeat + full sync recovery

**Models:**
- [ ] `Order.php`
- [ ] `OrderItem.php`

**Aggregates:**
- [ ] `OrderAggregate.php`

**Migrations:**
- [ ] `create_orders_table.php`
- [ ] `create_order_items_table.php`
- [ ] `create_order_events_table.php`

---

### 2.3 Billing Slice (`app/Slices/Billing/`)

**Commands:**
- [ ] `GenerateInvoice/`
  - [ ] Auto-triggered by `OrderPlaced` (1:1)
  - [ ] Event: `InvoiceGenerated`

- [ ] `SendInvoice/`
  - [ ] Event: `InvoiceSent`

- [ ] `RecordPayment/`
  - [ ] Event: `PaymentRecorded`

- [ ] `MarkOverdue/`
  - [ ] Event: `InvoiceMarkedOverdue`

- [ ] `CancelInvoice/`
  - [ ] Event: `InvoiceCancelled`

- [ ] `AmendInvoice/`
  - [ ] Line adjustment for order modifications
  - [ ] Event: `InvoiceAmended`

**Queries:**
- [ ] `GetInvoiceList/` - All invoices
- [ ] `GetInvoiceDetail/` - Full invoice
- [ ] `GetOutstandingInvoices/` - Unpaid invoices
- [ ] `GetPaymentHistory/` - Payment records

**State Machine:**
- [ ] `InvoiceStatusStateMachine.php`
  - States: draft, sent, paid, overdue, cancelled

**Listeners:**
- [ ] `GenerateInvoiceOnOrderPlaced.php`

**Models:**
- [ ] `Invoice.php`

**Aggregates:**
- [ ] `InvoiceAggregate.php`

**Migrations:**
- [ ] `create_invoices_table.php`
- [ ] `create_invoice_events_table.php`

---

### 2.4 Portal Slice (`app/Slices/Portal/`)

**Commands:**
- [ ] `PlacePortalOrder/`
  - [ ] Customer-facing order flow
  - [ ] Session-only cart (no persistence)

- [ ] `UpdateProfile/`
  - [ ] Customer profile updates

- [ ] `UpdateDietaryProfile/`
  - [ ] Customer dietary updates

**Queries:**
- [ ] `GetPortalMenus/` - Available menus for customer
- [ ] `GetPortalOrders/` - Customer's order history
- [ ] `GetPortalProfile/` - Customer profile

**Authentication:**
- [ ] Customer Sanctum authentication (separate from staff)
- [ ] Portal-specific rate limiting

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

*Document Version: 1.0*
*Last Updated: 2026-01-03*
