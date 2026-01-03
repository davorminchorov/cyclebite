# CycleBite Event Model

This document describes the event-driven architecture of CycleBite using Event Modeling methodology. It identifies bounded contexts, commands, events, read models, and process managers.

---

## Bounded Contexts Overview

| Context               | Description                                  |
|-----------------------|----------------------------------------------|
| Tenant Lifecycle      | Organization setup, configuration, billing   |
| User Management       | Staff authentication, roles, permissions     |
| Recipe Management     | Recipes, categories, modifiers               |
| Cycle Menu Management | Menu creation, approval workflow, publishing |
| Customer Management   | CRM, dietary profiles                        |
| Ordering              | Order placement, modifications, fulfillment  |
| Invoicing             | Invoice generation, payment tracking         |
| Notifications         | Email and in-app communications              |
| Audit Trail           | Complete change history                      |
| Reporting             | Analytics and projections                    |

---

## 1. Tenant Lifecycle

### Commands & Events

| Command                 | Event                    |
|-------------------------|--------------------------|
| RegisterTenant          | TenantRegistered         |
| ConfigureTenantSettings | TenantSettingsConfigured |
| ConfigureMealPeriods    | MealPeriodsConfigured    |
| UpdateBillingStatus     | BillingStatusUpdated     |
| ArchiveTenant           | TenantArchived           |
| ReactivateTenant        | TenantReactivated        |

### Read Models

- **TenantDashboard** - Overview of tenant activity and metrics
- **TenantSettings** - Current configuration values
- **BillingOverview** - Usage metrics and billing status

---

## 2. User Management

### Commands & Events

| Command           | Event                 |
|-------------------|-----------------------|
| InviteStaffMember | StaffMemberInvited    |
| AcceptInvitation  | StaffMemberRegistered |
| AssignRole        | RoleAssigned          |
| LoginUser         | UserLoggedIn          |
| LogoutUser        | UserLoggedOut         |
| RefreshToken      | TokenRefreshed        |
| DeactivateUser    | UserDeactivated       |

### Read Models

- **StaffDirectory** - List of all staff members with roles
- **UserPermissions** - Computed permissions per user
- **ActiveSessions** - Currently logged-in users

---

## 3. Recipe Management

### Commands & Events

#### Categories

| Command           | Event               |
|-------------------|---------------------|
| CreateCategory    | CategoryCreated     |
| UpdateCategory    | CategoryUpdated     |
| ReorderCategories | CategoriesReordered |
| DeleteCategory    | CategoryDeleted     |

#### Recipes

| Command            | Event                 |
|--------------------|-----------------------|
| CreateRecipe       | RecipeCreated         |
| UpdateRecipe       | RecipeUpdated         |
| UploadRecipeImage  | RecipeImageUploaded   |
| SetNutritionalData | NutritionalDataSet    |
| TagAllergens       | AllergensTagged       |
| TagDietaryPatterns | DietaryPatternsTagged |
| DuplicateRecipe    | RecipeDuplicated      |
| DeleteRecipe       | RecipeDeleted         |

#### Modifiers

| Command             | Event                |
|---------------------|----------------------|
| CreateModifierGroup | ModifierGroupCreated |
| AddModifier         | ModifierAdded        |
| UpdateModifier      | ModifierUpdated      |
| ReorderModifiers    | ModifiersReordered   |
| RemoveModifier      | ModifierRemoved      |
| DeleteModifierGroup | ModifierGroupDeleted |

### Read Models

- **RecipeCatalog** - Searchable list with faceted filters (category, allergens, dietary tags, price)
- **RecipeDetail** - Full recipe with modifiers and nutritional data
- **CategoryTree** - Hierarchical category structure
- **ModifierConfiguration** - Modifier groups and options per recipe

---

## 4. Cycle Menu Management

This is the **core aggregate** of CycleBite.

### Commands & Events

#### Creation

| Command                | Event                   |
|------------------------|-------------------------|
| CreateCycleMenu        | CycleMenuCreated        |
| SetCycleLength         | CycleLengthSet          |
| ConfigurePauseBehavior | PauseBehaviorConfigured |

#### Menu Building

| Command              | Event                 |
|----------------------|-----------------------|
| AddMenuDay           | MenuDayAdded          |
| AssignRecipeToSlot   | RecipeAssignedToSlot  |
| RemoveRecipeFromSlot | RecipeRemovedFromSlot |
| ReorderMenuItems     | MenuItemsReordered    |

#### Approval Workflow

| Command         | Event                  |
|-----------------|------------------------|
| SubmitForReview | MenuSubmittedForReview |
| ApproveMenu     | MenuApproved           |
| RejectMenu      | MenuRejected           |
| RequestChanges  | ChangesRequested       |

#### Publishing

| Command      | Event            |
|--------------|------------------|
| PublishMenu  | MenuPublished    |
| SetStartDate | MenuStartDateSet |

#### Pause/Resume

| Command    | Event       |
|------------|-------------|
| PauseMenu  | MenuPaused  |
| ResumeMenu | MenuResumed |

The `MenuPaused` event includes a `behavior` property with one of:
- `skip` - Paused days are skipped, cycle resumes where it left off
- `reset` - After pause, cycle restarts from Day 1
- `hold` - Pause freezes position, same menu continues after unpause

#### Lifecycle

| Command     | Event        |
|-------------|--------------|
| ArchiveMenu | MenuArchived |

### State Machine

```
Draft → PendingReview → Approved → Published ⇄ Paused
              ↓                         ↓
          Rejected                  Archived
              ↓
           Draft
```

### Read Models

- **MenuBuilder** - Calendar view for constructing menus
- **MenuApprovalQueue** - Menus pending review
- **PublishedMenuCalendar** - Active menus mapped to dates
- **MenuHistory** - Archived and historical menus

---

## 5. Customer Management

### Commands & Events

#### Customer

| Command        | Event            |
|----------------|------------------|
| CreateCustomer | CustomerCreated  |
| UpdateCustomer | CustomerUpdated  |
| TagCustomer    | CustomerTagged   |
| UntagCustomer  | CustomerUntagged |
| DeleteCustomer | CustomerDeleted  |

#### Dietary Profile

| Command              | Event                 |
|----------------------|-----------------------|
| SetDietaryProfile    | DietaryProfileSet     |
| AddAllergen          | AllergenAdded         |
| RemoveAllergen       | AllergenRemoved       |
| AddDietaryPattern    | DietaryPatternAdded   |
| RemoveDietaryPattern | DietaryPatternRemoved |

#### Menu Selection

| Command         | Event             |
|-----------------|-------------------|
| SelectCycleMenu | CycleMenuSelected |

### Process Manager: Dietary Conflict Detection

**Trigger:** `MenuPublished` + Customer has dietary profile

**Action:** For each menu item that conflicts with customer's dietary restrictions, emit `DietaryConflictDetected`

### Read Models

- **CustomerDirectory** - Searchable list with tag filters
- **CustomerProfile** - Full customer details
- **CustomerDietaryProfile** - Allergens and dietary patterns
- **CustomerMenuView** - Menu with conflict indicators highlighted

---

## 6. Ordering

### Commands & Events

#### Order Placement

| Command            | Event               |
|--------------------|---------------------|
| AddItemToCart      | ItemAddedToCart     |
| SelectModifiers    | ModifiersSelected   |
| RemoveItemFromCart | ItemRemovedFromCart |
| PlaceOrder         | OrderPlaced         |

#### Modification Requests

| Command                  | Event                      |
|--------------------------|----------------------------|
| RequestOrderModification | OrderModificationRequested |
| ApproveModification      | OrderModificationApproved  |
| RejectModification       | OrderModificationRejected  |
| CancelOrder              | OrderCancellationRequested |
| ApproveCancellation      | OrderCancelled             |

#### Fulfillment

| Command          | Event              |
|------------------|--------------------|
| ConfirmOrder     | OrderConfirmed     |
| StartPreparation | PreparationStarted |
| MarkReady        | OrderMarkedReady   |
| MarkDelivered    | OrderDelivered     |
| CompleteOrder    | OrderCompleted     |

### State Machine

```
Placed → Confirmed → InPreparation → Ready → Delivered → Completed
                                                  ↓
                                             Cancelled
```

### Process Manager: Order Window Enforcement

**Trigger:** `PlaceOrder` command received

**Check:** Current time vs `tenant.orderWindowRules`

**Outcome:**
- If within window: `OrderPlaced`
- If past cutoff: `OrderRejected { reason: "cutoff_passed" }`

### Read Models

- **CustomerOrderHistory** - Past orders for a customer
- **ActiveOrders** - Orders in progress
- **KitchenDisplay** - Real-time order feed (via Laravel Reverb)
- **OrderDetail** - Full order with line items and modifiers

---

## 7. Invoicing

### Commands & Events

| Command         | Event                |
|-----------------|----------------------|
| GenerateInvoice | InvoiceGenerated     |
| SendInvoice     | InvoiceSent          |
| RecordPayment   | PaymentRecorded      |
| MarkOverdue     | InvoiceMarkedOverdue |
| CancelInvoice   | InvoiceCancelled     |

`GenerateInvoice` is automatically triggered by `OrderPlaced` (1:1 relationship).

### State Machine

```
Draft → Sent → Paid
         ↓
      Overdue → Paid
         ↓
     Cancelled
```

### Read Models

- **InvoiceList** - All invoices with filters
- **InvoiceDetail** - Full invoice with line items
- **PaymentHistory** - Payment records
- **OutstandingInvoices** - Unpaid invoices

---

## 8. Notifications & Communications

### Event-Triggered Notifications

| Triggering Event           | Notification                                 |
|----------------------------|----------------------------------------------|
| MenuSubmittedForReview     | ApprovalNotificationSent                     |
| MenuApproved               | MenuApprovedNotificationSent                 |
| MenuPublished              | MenuPublishedNotificationSent (to customers) |
| OrderPlaced                | OrderConfirmationSent                        |
| OrderConfirmed             | OrderStatusNotificationSent                  |
| PreparationStarted         | OrderStatusNotificationSent                  |
| OrderMarkedReady           | OrderReadyNotificationSent                   |
| OrderModificationRequested | ModificationRequestNotificationSent          |
| DietaryConflictDetected    | DietaryConflictAlertSent                     |

### Process Manager: Notification Dispatcher

**Subscribes to:** All notification-triggering events

**Channels:**
- Email
- In-App (via Laravel Reverb WebSockets)

**Side Effect:** `CommunicationLogged` for each notification sent

### Read Models

- **NotificationCenter** - In-app notification feed
- **CommunicationLog** - History of all communications per customer

---

## 9. Audit Trail

### Event Handler

**Subscribes to:** All domain events

**Produces:** `AuditEntryRecorded`

```json
{
  "entity_type": "CycleMenu",
  "entity_id": "uuid",
  "action": "updated",
  "old_values": {},
  "new_values": {},
  "user_id": "uuid",
  "ip_address": "192.168.1.1",
  "user_agent": "Mozilla/5.0...",
  "timestamp": "2026-01-03T12:00:00Z"
}
```

### Read Models

- **AuditLog** - Change history per entity
- **UserActivityLog** - All actions by a user
- **ChangeHistory** - Timeline view of changes

---

## 10. Reporting (Projections)

Reports are built as projections from domain events.

| Source Events                     | Projection                            |
|-----------------------------------|---------------------------------------|
| OrderPlaced, OrderItem events     | DemandForecast                        |
| OrderCompleted                    | MenuPerformance (popularity scores)   |
| OrderPlaced + Customer data       | CustomerAnalytics (ordering patterns) |
| InvoiceGenerated, PaymentRecorded | FinancialReports                      |

### Read Models

- **DemandForecast** - Quantity needed per item for upcoming periods
- **MenuPerformance** - Popular/unpopular items, trends
- **CustomerAnalytics** - Ordering patterns, preferences
- **FinancialReports** - Revenue per menu/customer/cycle

---

## Timeline View

```
TIME →

[Tenant Setup] ───────────────────────────────────────────────────────────────→
    │
    ├─→ [User Invited] → [User Registered] → [Role Assigned]
    │
    ├─→ [Category Created] → [Recipe Created] → [Modifiers Added]
    │                              │
    │                              ↓
    ├─→ [CycleMenu Created] → [Recipes Assigned] → [Submitted] → [Approved] → [Published]
    │                                                                              │
    │                                                                              ↓
    ├─→ [Customer Created] → [Dietary Profile Set] → [Menu Selected] ←────────────┘
    │                                                      │
    │                                                      ↓
    │                        [Order Placed] → [Confirmed] → [InPreparation] → [Ready] → [Delivered]
    │                              │
    │                              ↓
    │                        [Invoice Generated] → [Sent] → [Paid]
    │
    └─→ [Audit Entries] ──────────────────────────────────────────────────────────→
```

---

## Key Aggregates

| Aggregate | Root Entity | Key Invariants                                                                |
|-----------|-------------|-------------------------------------------------------------------------------|
| Tenant    | Tenant      | Must have valid billing status                                                |
| CycleMenu | CycleMenu   | Status transitions must follow approval workflow                              |
| Recipe    | Recipe      | Must belong to a category                                                     |
| Order     | Order       | Cannot be placed after cutoff; status transitions follow fulfillment workflow |
| Customer  | Customer    | Dietary profile is optional but linked when present                           |
| Invoice   | Invoice     | 1:1 relationship with Order                                                   |

---

## Process Managers / Sagas

### 1. Menu Publishing Saga

**Trigger:** `MenuApproved`

**Steps:**
1. Set start date if not already set
2. Find all customers subscribed to this menu
3. Send `MenuPublishedNotificationSent` to each customer
4. Run dietary conflict detection

### 2. Order Placement Saga

**Trigger:** `PlaceOrder` command

**Steps:**
1. Validate order window (cutoff check)
2. Create order with line items
3. Generate invoice
4. Send order confirmation

### 3. Dietary Conflict Detector

**Trigger:** `MenuPublished`

**Steps:**
1. Load all customers with dietary profiles who follow this menu
2. For each customer, compare profile against menu items
3. Emit `DietaryConflictDetected` for each conflict

### 4. Reminder Scheduler

**Trigger:** Scheduled job (cron)

**Steps:**
1. Find menus starting within configured reminder window
2. Find customers following those menus
3. Send reminder notifications

---

## Implementation Notes

### Event Storage

Events are stored using **EventSauce** (`eventsauce/laravel-eventsauce`):

- **Storage Backend**: Illuminate repository (Laravel's default database layer)
- **Table Structure**: Per-aggregate tables (`menu_events`, `order_events`, `customer_events`, etc.)
- **Snapshots**: Not used - aggregates always replay from event history
- **Identity**: Twitter Snowflake IDs via `godruoyi/php-snowflake`

### Aggregates

- **Separate from Eloquent**: Eloquent models are query-only; aggregates are pure domain objects
- **Invariant Enforcement**: All business invariants enforced in aggregate before events are recorded
- **Persistence**: Aggregates rebuilt from events on each load (no snapshots)

### Command/Query Bus

- **Handler Registration**: Explicit handler map (command → handler mappings in provider)
- **Handler Returns**: Custom simple `Result` type with `isSuccess()`, `getValue()`, `getError()`
- **Transactions**: Each handler manages its own database transactions

### Projections

Read models are:
- **Regular database tables** updated by projectors
- **Cached**: Redis caching layer for frequently accessed projections
- **Failure Recovery**: Checkpoint-based resume (store last processed event ID)
- **Rebuild**: Manual via artisan command when projector logic changes

### Projector Queue

- **Dedicated Queue**: Projectors run on `projections` queue with dedicated Horizon workers
- **Event Dispatch**: Queued by default (eventual consistency)
- **Retry Strategy**: 5 retries with linear delays

For real-time features (Kitchen Display), use Laravel Reverb WebSockets with heartbeat + full sync recovery.

### Multi-Tenancy

All events and read models are scoped by `tenant_id`. Events include `tenant_id` in their payload for proper isolation.

### Cross-Slice Communication

- Slices communicate through event projections
- Each slice maintains its own projections from events
- No direct dependencies between slices

---

*Document Version: 2.0*
*Last Updated: 2026-01-03*
