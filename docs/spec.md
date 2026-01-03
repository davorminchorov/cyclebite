# CycleBite Product Specification

## Executive Summary

CycleBite is a multi-tenant SaaS platform for cycle menu management with integrated CRM capabilities. The platform serves multiple food service verticals (institutional, meal prep, corporate catering) with a menu-centric design where the cycle menu is the core product and CRM features support menu distribution, ordering, and customer relationship management.

---

## 1. Core Concepts

### 1.1 Cycle Menu Model

A **cycle menu** is a rotating menu that repeats over a configurable period (typically 2-4 weeks). Unlike static menus, cycle menus provide variety while maintaining operational predictability.

- **Cycle Length**: Configurable, typically 2-4 weeks
- **Cycle-Calendar Mapping**: Flexible/configurable - tenants define how cycles map to calendar dates
- **Cycle Exceptions**: Support for pause/resume with configurable behavior:
  - Skip: Paused days are skipped, cycle resumes where it left off (skipped days logged to audit only, not visible in UI)
  - Reset: After pause, cycle restarts from Day 1
  - Hold: Pause freezes position, same menu continues after unpause
  - Tenant chooses behavior when initiating a pause

### 1.2 Menu-Centric Design

The cycle menu is the central entity. All other features (CRM, ordering, reporting) exist to support menu creation, distribution, and consumption tracking.

### 1.3 Multi-Tenancy

- **Architecture**: Shared database with `tenant_id` on all tables
- **Isolation**: Logical isolation - tenants cannot access other tenants' data
- **Churn Handling**: Soft delete/archive - data retained indefinitely for potential reactivation
- **Reactivation**: All entity links are automatically restored when a tenant reactivates

---

## 2. Architecture

### 2.1 Technology Stack

| Layer | Technology |
|-------|------------|
| Backend API | Laravel 12 with Octane (FrankenPHP) |
| Database | MySQL 8.4 (shared) |
| Cache/Queue | Redis 8.4 via Laravel Horizon |
| Real-time | Laravel Reverb (WebSockets) |
| Search | Meilisearch via Laravel Scout |
| Frontend (Web) | Next.js on Vercel |
| Frontend (Mobile) | React Native (future) |
| Authentication | Laravel Sanctum (all user types, shared guard) |
| File Storage | AWS S3 |
| Email Service | Postmark/Sendgrid (transactional) |
| Deployment | Laravel Cloud (API) / Vercel (Frontend) |
| Infrastructure | Single region |

### 2.2 API-First Design

- Laravel API serves all data
- Next.js frontend proxies API calls (same domain, no CORS needed)
- Same API will serve React Native mobile app
- Sanctum token-based authentication for both staff and customer portals
- **JSON:API Full Specification** compliance
  - Relationships returned as links only (client fetches separately)
  - Sparse fieldsets supported via `?fields[resource]=field1,field2`
  - Standard JSON:API error object format
- **API Versioning**: URL prefix (`/api/v1/`, `/api/v2/`)

### 2.3 Real-Time Features

Using Laravel Reverb for WebSocket connections:
- Kitchen display updates (orders in real-time)
- In-app notifications (instant delivery)
- Order status changes
- Approval queue live updates (menus disappear when approved by another user)
- **Recovery Strategy**: Heartbeat + full sync - periodic heartbeat with full state sync every N minutes

### 2.4 Event-Sourced Architecture

CycleBite uses **event sourcing** as its core persistence pattern:

- **Library**: EventSauce via `eventsauce/laravel-eventsauce`
- **Storage Backend**: Illuminate repository (default Laravel)
- **Event Tables**: Per-aggregate tables (`menu_events`, `order_events`, `customer_events`, etc.)
- **Snapshots**: Not used - aggregates always replay from event history
- **Invariant Enforcement**: All business invariants enforced in aggregate before events are recorded
- **Projector Queue**: Dedicated Horizon queue for projectors (separate from main job queue)
- **Projector Failures**: Checkpoint-based resume (store last processed event ID)
- **Projection Rebuild**: Manual via artisan command when projector logic changes
- **Event Dispatch**: Queued by default (eventual consistency)

### 2.5 CQRS Pattern

Commands and Queries are strictly separated:

- **Command Bus**: Explicit handler map registration (command → handler mappings in provider)
- **Query Bus**: Explicit handler map registration
- **Handler Returns**: Custom simple `Result` type with `isSuccess()`, `getValue()`, `getError()`
- **Read Models**: Dedicated regular database tables updated by projectors + Redis caching layer
- **Eloquent Models**: Used for queries only - completely separate from domain aggregates

### 2.6 Vertical Slices Architecture

Code organized by feature, not technical layer:

- Each slice owns its entire stack from HTTP to database
- **Migrations**: Per-slice (live within slice directory, loaded by provider)
- **Tests**: In-slice (tests live within slice directories)
- **Form Requests**: Co-located with their command in the slice
- **Cross-Slice Communication**: Event projection (each slice maintains its own projections from events)
- **Database Transactions**: Handler manages its own transactions

---

## 3. Data Model

### 3.1 Identity Strategy

- **Primary Keys**: Twitter Snowflake IDs via Laravel package (`godruoyi/php-snowflake`)
- **Soft Deletes**: All entities use soft deletes for full recoverability

### 3.2 Core Entities

#### Tenant
```
- id (snowflake)
- name
- timezone
- locale
- settings (JSON) - app-only validation
- billing_status
- created_at / updated_at
- deleted_at (soft delete)
```

#### User (Staff)
```
- id (snowflake)
- tenant_id
- email
- password_hash
- name
- role (enum: admin, menu_manager, sales_manager, kitchen_staff)
- created_at / updated_at
- deleted_at
```

#### Customer
```
- id (snowflake)
- tenant_id
- email
- name
- phone
- address
- dietary_profile_id
- tags (JSON array) - freeform strings, created on-the-fly
- created_at / updated_at
- deleted_at
```

#### DietaryProfile
```
- id (snowflake)
- tenant_id
- customer_id (nullable - can be template)
- allergens (JSON array) - binary only, no severity levels
- dietary_patterns (JSON array) - vegetarian, keto, halal, etc.
- notes
- deleted_at
```

#### Category
```
- id (snowflake)
- tenant_id
- name
- sort_order
- translations (JSON - for i18n)
- deleted_at
```

**Note**: Categories are flat (single level only). The `parent_id` field has been removed.

#### Recipe (Item)
```
- id (snowflake)
- tenant_id
- category_id
- name
- description
- image_path
- base_price (integer cents - 1299 = $12.99)
- nutritional_data (JSON - fixed schema: calories, protein_g, carbs_g, fat_g, fiber_g, sodium_mg)
- allergens (JSON array)
- dietary_tags (JSON array)
- translations (JSON - for i18n)
- created_by
- created_at / updated_at
- deleted_at
```

**Note on Deleted Recipes**: When referenced in historical orders, display shows "Deleted Recipe" placeholder (reference only, no snapshot).

#### ModifierGroup
```
- id (snowflake)
- tenant_id
- recipe_id
- name
- is_required (boolean - flat required model)
- translations (JSON)
- deleted_at
```

#### Modifier
```
- id (snowflake)
- modifier_group_id
- name
- price_adjustment (integer cents - can be positive, negative, or zero)
- translations (JSON)
- sort_order
- deleted_at
```

#### CycleMenu
```
- id (snowflake)
- tenant_id
- name
- description
- cycle_length_days
- status (enum: draft, pending_review, approved, published, paused, archived)
- starts_on (date)
- pause_behavior (enum: skip, reset, hold)
- created_by
- approved_by
- published_at
- created_at / updated_at
- deleted_at
```

**Note**: Multiple menus can be published/paused simultaneously per tenant.

#### MealPeriod
```
- id (snowflake)
- tenant_id
- name (Breakfast, Lunch, Dinner, Morning Snack, etc.)
- sort_order
- translations (JSON)
- deleted_at
```

**Note**: Meal periods are time-agnostic (just labels). The `start_time` and `end_time` fields have been removed.

#### MenuDay
```
- id (snowflake)
- cycle_menu_id
- day_number (1 to cycle_length_days)
```

#### MenuItem
```
- id (snowflake)
- menu_day_id
- meal_period_id
- recipe_id
- sort_order
```

#### Order
```
- id (snowflake)
- tenant_id
- customer_id
- cycle_menu_id
- order_date
- status (enum: placed, confirmed, in_preparation, ready, delivered, completed, cancelled)
- subtotal (integer cents)
- total (integer cents)
- notes
- change_request (text - for modification requests)
- change_request_status (enum: pending, approved, rejected)
- created_at / updated_at
- deleted_at
```

**Note**: Modification requests never expire - remain pending until staff actions.

#### OrderItem
```
- id (snowflake)
- order_id
- recipe_id
- meal_period_id
- quantity
- unit_price (integer cents)
- modifiers (JSON - selected modifier options)
- modifier_adjustments (integer cents)
- line_total (integer cents)
```

#### Invoice
```
- id (snowflake)
- tenant_id
- order_id (1:1 relationship)
- customer_id
- invoice_number
- status (enum: draft, sent, paid, overdue, cancelled)
- subtotal (integer cents)
- total (integer cents) - no tax calculation in system
- due_date
- paid_at
- created_at
- deleted_at
```

**Note on Modifications**: When order modification changes price, existing invoice is amended with a line adjustment (positive or negative).

#### CommunicationLog
```
- id (snowflake)
- tenant_id
- customer_id
- type (enum: menu_sent, order_confirmation, order_status, reminder, system_alert)
- channel (enum: email, in_app)
- subject
- content_hash (SHA256 hash of rendered content)
- content_storage_path (S3 path to full rendered content in cold storage)
- sent_at
```

**Note**: No delivery/open tracking - only records that email was sent.

#### AuditLog
```
- id (snowflake)
- tenant_id
- user_id
- auditable_type
- auditable_id
- action (enum: created, updated, deleted)
- old_values (JSON)
- new_values (JSON)
- ip_address
- user_agent
- created_at
```

**Note on Capture**: Request context available at middleware level; each event explicitly pulls what it needs for its audit entry.

### 3.3 Value Objects

Implemented as PHP 8.2 readonly classes with validation in constructor:

```php
readonly class Money
{
    public function __construct(
        public int $amountInCents,
        public string $currency = 'USD',
    ) {
        if ($amountInCents < 0) {
            throw new InvalidArgumentException('Amount cannot be negative');
        }
    }
}
```

### 3.4 Menu Inheritance

**No inheritance model** - each menu is standalone. This prioritizes simplicity over DRY principles. Recipes can be duplicated to create variants (via modal prompt for new name).

---

## 4. User Roles & Permissions

### 4.1 Staff Roles (Within Tenant)

| Role | Permissions |
|------|-------------|
| **Admin** | Full access, manage users, billing, tenant settings, approve menus |
| **Menu Manager** | Create/edit recipes, create/edit menus, submit for approval, approve menus |
| **Sales/Account Manager** | Manage customers, view menus, handle orders, communication logs |
| **Kitchen Staff** | View published menus, view orders, update fulfillment status |

### 4.2 Customer Role

- Access customer portal
- Select one cycle menu to follow (single menu subscription)
- View menu for full cycle (all days in the cycle)
- Place orders
- View order history
- Manage dietary profile
- Request order modifications

### 4.3 Approval Workflow

1. **Draft**: Menu being created/edited
2. **Pending Review**: Submitted for approval (any change triggers this - including metadata-only changes)
3. **Approved**: Approved by Menu Manager or Admin
4. **Published**: Live and visible to customers

- **All changes** to approved/published menus require re-approval (no exceptions for metadata)
- Approvers: Any user with Menu Manager role or higher
- Shared access model: All Menu Managers can edit all recipes (collaborative)

### 4.4 Edit Locking

- **Soft-lock on edit**: When a user starts editing, a lock is acquired
- **Lock Duration**: 5 minutes, extended by save action or heartbeat
- **Lock Race Condition**: If two users try to edit before lock established, last write wins (optimistic concurrency)
- **Lock Release**: Automatic on timeout, save, cancel, or session disconnect

---

## 5. Features - Menu Management

### 5.1 Recipe Management

- **Creation**: From scratch or duplicate existing recipe (modal prompt for new name)
- **Categories**: Flat list (single level, no hierarchy)
- **Images**: Single hero image per recipe (stored in S3)
  - **Image Pipeline**: Transform on upload - generate multiple sizes, store all variants in S3
- **Pricing**: Base price with modifier adjustments (all amounts in integer cents)
- **Nutritional Data**: Manual entry with fixed schema
  - Required fields: `calories`, `protein_g`, `carbs_g`, `fat_g`, `fiber_g`, `sodium_mg`
- **Dietary Tags**: Allergens (binary, no severity levels) + dietary patterns (vegetarian, vegan, keto, halal, kosher, etc.)
- **Recently Used Filter**: Per-user (each user sees their own recently used recipes)

### 5.2 Modifier System

- **Structure**: Flat modifier groups (no nesting)
- **Required**: All modifier groups are required (customer must choose one from each)
  - If recipe has multiple required groups, customer must select from ALL before adding to cart
- **Pricing**: Replacement pricing model (amounts in integer cents)
  - Modifiers can adjust price up (premium option)
  - Modifiers can adjust price down (substitution)
  - Modifiers can have zero adjustment

Example:
```
Recipe: Caesar Salad (1200 cents = $12.00)
  Modifier Group: Protein (required)
    - Grilled Chicken (+0)
    - Shrimp (+400)
    - Salmon (+600)
    - No Protein (-300)
```

### 5.3 Cycle Menu Builder

- **Interface**: Form wizard (step-by-step guided creation)
- **Validation**: Step-by-step (API endpoint per step validates before allowing next)
- **Cycle Length**: Configurable, typically 2-4 weeks
- **Meal Periods**: Configurable labels (time-agnostic)
- **Assignment**: Drag/drop or form-based assignment of recipes to day/meal slots

### 5.4 Search & Discovery

Using Meilisearch:

- **Smart Faceted Search**: Multiple filters combinable
  - By category
  - By allergens (exclude items containing)
  - By dietary tags
  - By price range
  - By recently used (per-user)
  - Full-text search on name, description
- **Search Ranking**: Relevance only (pure text-match scoring, no business logic weighting)
- **Soft Delete Handling**: Immediate removal from search index when recipe is soft-deleted

---

## 6. Features - CRM

### 6.1 Customer Management

- **Organization**: Flat list with freeform tags for filtering
- **Dietary Profiles**: Per-customer allergens (binary, no severity) and dietary patterns
- **Menu Assignment**: Customer self-selection (customers choose one cycle menu to follow)

### 6.2 Dietary Conflict Handling

- **Detection**: System identifies when a customer's dietary profile conflicts with menu items
- **Timing**: Synchronous - runs when menu is published, blocking the publish action until complete
- **Response**: Alert only - flags for human review
- **Portal Behavior**: Visual indicators on conflicting items (highlighted/badged but still orderable)

### 6.3 Communication Log

- **Scope**: System-sent communications only (no manual notes)
- **Types**: Menu distribution, order confirmations, status updates, reminders
- **Channels**: Email + in-app notifications
- **Content Storage**: Hash + external storage (SHA256 hash in database, full rendered content in S3 cold storage)
- **Tracking**: Sent only - no delivery or open tracking

### 6.4 Order History

- Full order history per customer
- Used for demand forecasting and personalization

---

## 7. Features - Ordering

### 7.1 Order Placement

- **Portal**: Simple selection interface
  - Browse available menu items for full cycle
  - Select modifiers (all required groups must be completed)
  - Basic cart functionality (session-only, no draft orders or persistence)
  - Checkout with order confirmation
- **Order Windows**: Tenant-wide configuration (single cutoff rule applies to all orders)
- **Cutoff Timezone**: UTC only (stored/calculated in UTC, displayed in user's local timezone)

### 7.2 Pricing

- **Format**: All amounts stored as integer cents (1299 = $12.99)
- **Base Price**: From recipe
- **Modifiers**: Replacement pricing (can increase or decrease)
- **Invoice Generation**: Automatic 1:1 (one order = one invoice)
- **Tax**: Not calculated in CycleBite - external handling expected

### 7.3 Order Modifications

- **Customer Request**: Customer submits modification/cancellation request
- **Staff Approval**: Required for all changes
- **Expiry**: No expiry - requests remain pending until staff actions
- **Workflow**: Request submitted → Staff reviews → Approve/Reject → Customer notified
- **Invoice Impact**: When modification changes price, existing invoice is amended with line adjustment

### 7.4 Capacity/Limits

- **Model**: No limits enforced in system
- **Rationale**: Capacity managed externally by operations team

---

## 8. Features - Fulfillment

### 8.1 Status Tracking

Full fulfillment workflow:

```
Placed → Confirmed → In Preparation → Ready → Delivered → Completed
                                                    ↓
                                               Cancelled
```

- **Delivery Confirmation**: Explicit only - staff must manually mark as delivered

### 8.2 Kitchen Display

- Real-time order feed for kitchen staff via Laravel Reverb
- Orders appear as they're placed/confirmed
- Update status directly from kitchen view
- Filter by meal period, status, date
- **Alerts**: Visual only (new orders highlighted/animated, no audio)
- **Recovery**: Heartbeat + full sync - periodic heartbeat, full state sync every N minutes regardless of connection state

### 8.3 Item Availability

- **Issue**: Published item becomes unavailable (supply issue)
- **Resolution**: Manual substitution
  - Staff swaps the unavailable item
  - Affected customers notified via communication log
  - Menu updated through approval workflow

---

## 9. Features - Notifications

### 9.1 Channels

- **Email**: Via Postmark/Sendgrid (transactional with delivery tracking)
- **In-App**: Notification center in portal via Laravel Reverb

### 9.2 Notification Types

**Approval Workflow**:
- Menu submitted for review
- Menu approved/rejected
- Comments on pending menus

**Customer Alerts**:
- Menu published for upcoming cycle
- Order confirmation
- Order status changes
- Upcoming menu reminders

**Operational Alerts**:
- Order cutoff approaching
- Order modification requests
- Dietary conflicts detected

---

## 10. Features - Reporting

### 10.1 Report Types

| Report | Description |
|--------|-------------|
| **Demand Forecast** | Total quantity needed per item for upcoming periods (confirmed orders only) |
| **Menu Performance** | Popular/unpopular items, ordering patterns |
| **Customer Analytics** | Ordering patterns, preferences, dietary distribution |
| **Financial** | Revenue per menu/customer/cycle, order totals (no tax) |

### 10.2 Export Formats

- CSV export for all report types
- **Format**: Column headers included, dates in tenant's locale format
- Designed for import into external tools (Excel, BI tools)

### 10.3 Performance

- UI and operational features: Fast (sub-second)
- Complex reports: Queued/async (minutes acceptable)

---

## 11. Features - Data Import/Export

### 11.1 Import (CSV)

Supported imports:
- Recipes (name, description, category, price, allergens)
- Customers (name, email, phone, address, dietary info)
- Historical menus (for migration)

**Validation**: All or nothing - any error fails entire import, user must fix and retry.

### 11.2 Export (CSV/Excel)

- Orders (with line items)
- Customer lists
- Menu data
- All report types
- **Format**: Headers + tenant locale date formatting

---

## 12. Tenant Configuration

### 12.1 Tenant Settings

| Setting | Description |
|---------|-------------|
| Timezone | For date/time display (cutoffs calculated in UTC) |
| Locale | For number/currency formatting and export date formats |
| Order Window Rules | Tenant-wide cutoff for when customers can place/modify orders |
| Meal Periods | Custom meal period names (time-agnostic labels) |
| Pause Behavior Default | Default action when pausing cycles |

### 12.2 Onboarding

- **Model**: Full self-service signup
- **Session**: Must complete in single session (no save/resume)
- **Flow**: Setup wizard guiding through:
  1. Basic tenant information
  2. Configure meal periods
  3. Create first category
  4. Create first recipe (modifiers optional, can add later)
  5. Create first cycle menu
  6. Invite team members

---

## 13. Business Model

### 13.1 Billing

- **Model**: Usage-based pricing
- **Metric**: Subscription-based (customers assigned to a menu count as active, regardless of orders)
- **Tracking**: Monthly billing cycle
- **Limits**: Soft warn + grace period (allow overage with warnings, settle in next billing cycle)

### 13.2 Branding

- CycleBite branded throughout (no customization)
- "Powered by CycleBite" on customer portal
- No white-label option

---

## 14. Technical Requirements

### 14.1 Internationalization (i18n)

- **Scope**: Full i18n for both UI and menu content
- **Launch**: English only
- **Architecture**: Translation-ready from day one
  - UI strings extracted for translation
  - Content entities have `translations` JSON column
  - Locale preference per user and per tenant
- **API Response**: Current locale only (API always returns strings in user's locale)

### 14.2 Audit Trail

- **Scope**: Complete change history on all records
- **Data Captured**:
  - Before/after values for all changes
  - User who made the change
  - Timestamp
  - IP address and user agent
- **Capture Method**: Request context available at middleware level; events explicitly pull what they need
- **Retention**: Keep everything indefinitely

### 14.3 Data Retention

- **Policy**: Retain all historical data
- **Soft Deletes**: All entities use soft deletes
- **Archived Menus**: Kept for reference and reporting
- **Order History**: Kept indefinitely

### 14.4 Performance Targets

| Operation | Target |
|-----------|--------|
| Page loads | < 1 second |
| Search results | < 500ms |
| Order placement | < 2 seconds |
| Report generation | Queued (minutes acceptable) |
| Real-time updates | < 100ms latency |

### 14.5 Security

- Standard Laravel security practices
- HTTPS everywhere
- Password hashing (bcrypt)
- Password requirements: Minimal (8+ characters, no other requirements)
- CSRF protection
- SQL injection prevention (Eloquent)
- XSS prevention (Blade escaping)
- **Rate Limiting**:
  - Auth endpoints: Per-IP sliding window (5 attempts per minute)
  - API endpoints: Per-endpoint limits (different limits for search, CRUD, export)
- **Token Management**: Short-lived (15 minutes) with silent refresh on activity

### 14.6 Disaster Recovery

- **RPO (Recovery Point Objective)**: 24 hours (daily backups sufficient)
- **Infrastructure**: Single region deployment

---

## 15. Testing Strategy

### 15.1 Approach

- **Philosophy**: Test-Driven Development (TDD)
- **Framework**: PHPUnit for all tests
- **Coverage**: Comprehensive including edge cases
- **Location**: Tests live within slice directories (in-slice testing)
- **Factories**: Realistic data generation (curated food names, realistic prices, sensible relationships)

### 15.2 Test Types

| Type | Scope |
|------|-------|
| Unit | Individual classes, helpers, services, value objects |
| Feature | Full request/response cycles, API endpoints |
| Integration | Database, queue, cache, event store interactions |

### 15.3 Key Test Scenarios

**Authentication**:
- Staff login/logout
- Customer portal login
- Token refresh (silent)
- Invalid credentials
- Rate limiting enforcement
- Invitation expiry (7 days)

**Menu Management**:
- Recipe CRUD
- Flat category list
- Cycle menu creation
- Approval workflow transitions (all changes require re-approval)
- Pause/resume behavior
- Edit locking (5 min + heartbeat)

**Ordering**:
- Order placement with all required modifiers
- Order cutoff enforcement (UTC-based)
- Modification requests (no expiry)
- Status transitions
- Invoice amendment on modification

**Multi-tenancy**:
- Data isolation verification
- Cross-tenant access prevention
- Tenant reactivation link restoration

**Event Sourcing**:
- Aggregate invariant enforcement
- Event projection consistency
- Checkpoint-based projector recovery
- Cross-slice event projection

---

## 16. Queue & Background Jobs

### 16.1 Queue Configuration

- **Queue System**: Laravel Horizon
- **Dedicated Queues**:
  - `default` - Standard application jobs
  - `projections` - EventSauce projectors (dedicated workers)
  - `notifications` - Email and in-app notifications
  - `reports` - Long-running report generation

### 16.2 Failure Handling

- **Retry Strategy**: 5 retries with linear delays
- **Dead Letter**: Jobs moved to failed_jobs table after final retry, alert on failure
- **Horizon Access**: Internal only (via separate admin app)

---

## 17. v1 Scope & Priorities

### 17.1 Phase 1: Menu Management Core (MVP)

**Must Have**:
- Tenant registration and setup wizard (single session)
- User management with roles
- Recipe CRUD with flat categories
- Modifier groups and modifiers
- Cycle menu builder with step validation
- Meal period configuration (time-agnostic)
- Approval workflow (all changes require re-approval)
- Menu publishing

### 17.2 Phase 2: Customer & Ordering

- Customer management with freeform tags
- Dietary profiles (binary allergens)
- Customer portal (view full cycle)
- Order placement (single menu subscription)
- Order management
- Basic fulfillment tracking

### 17.3 Phase 3: Operations & Reporting

- Kitchen display (real-time with visual alerts)
- Full fulfillment workflow
- Demand forecasting reports (confirmed orders only)
- Financial reports (no tax)
- Menu performance analytics

### 17.4 Phase 4: Advanced Features

- CSV import/export (all-or-nothing validation)
- Full i18n (additional languages)
- Customer analytics
- Advanced search
- Mobile app (React Native)

### 17.5 Explicitly Not in v1

- Webhooks for external integrations
- Tax calculation
- White-label/custom branding
- OAuth for customers
- Draft orders
- Email open/click tracking
- Allergy severity levels
- Multiple menu subscriptions per customer

---

## 18. API Design

### 18.1 JSON:API Specification

Full compliance with JSON:API specification:

- **Content-Type**: `application/vnd.api+json`
- **Relationships**: Links only (client fetches related resources separately)
- **Sparse Fieldsets**: Supported via `?fields[resource]=field1,field2`
- **Versioning**: URL prefix (`/api/v1/`, `/api/v2/`)

### 18.2 Endpoint Structure

```
# Authentication
POST   /api/v1/auth/login
POST   /api/v1/auth/logout
POST   /api/v1/auth/refresh

# Recipes
GET    /api/v1/recipes
POST   /api/v1/recipes
GET    /api/v1/recipes/{id}
PATCH  /api/v1/recipes/{id}
DELETE /api/v1/recipes/{id}
POST   /api/v1/recipes/{id}/duplicate

# Categories
GET    /api/v1/categories
POST   /api/v1/categories
PATCH  /api/v1/categories/{id}
DELETE /api/v1/categories/{id}

# Cycle Menus
GET    /api/v1/cycle-menus
POST   /api/v1/cycle-menus
GET    /api/v1/cycle-menus/{id}
PATCH  /api/v1/cycle-menus/{id}
POST   /api/v1/cycle-menus/{id}/submit-for-review
POST   /api/v1/cycle-menus/{id}/approve
POST   /api/v1/cycle-menus/{id}/reject
POST   /api/v1/cycle-menus/{id}/publish
POST   /api/v1/cycle-menus/{id}/pause
POST   /api/v1/cycle-menus/{id}/resume

# Customers
GET    /api/v1/customers
POST   /api/v1/customers
GET    /api/v1/customers/{id}
PATCH  /api/v1/customers/{id}
DELETE /api/v1/customers/{id}

# Orders
GET    /api/v1/orders
POST   /api/v1/orders
GET    /api/v1/orders/{id}
POST   /api/v1/orders/{id}/request-modification
POST   /api/v1/orders/{id}/approve-modification
POST   /api/v1/orders/{id}/reject-modification
PATCH  /api/v1/orders/{id}/status

# Customer Portal (separate namespace)
GET    /api/v1/portal/menus
GET    /api/v1/portal/menus/{id}
POST   /api/v1/portal/orders
GET    /api/v1/portal/orders
GET    /api/v1/portal/profile
PATCH  /api/v1/portal/profile
PATCH  /api/v1/portal/dietary-profile
```

### 18.3 Response Format (JSON:API)

```json
{
  "data": {
    "type": "recipes",
    "id": "1234567890123456789",
    "attributes": {
      "name": "Caesar Salad",
      "base_price": 1200
    },
    "relationships": {
      "category": {
        "links": {
          "related": "/api/v1/categories/9876543210987654321"
        }
      }
    }
  },
  "links": {
    "self": "/api/v1/recipes/1234567890123456789"
  }
}
```

### 18.4 Error Format (JSON:API)

```json
{
  "errors": [
    {
      "status": "422",
      "source": {
        "pointer": "/data/attributes/name"
      },
      "title": "Validation Error",
      "detail": "The name field is required."
    }
  ]
}
```

**Error Detail Policy**: Context-based - specific messages for validation errors, generic for system errors.

---

## 19. Bulk Operations

Bulk operations are supported but decompose into individual queued jobs:

- Bulk update recipes → Individual update jobs
- Bulk assign customers to menu → Individual assignment jobs
- Each job produces its own events and audit entries
- Progress trackable via job status

---

## 20. Admin Application

A separate internal admin application handles CycleBite operations:

- Super-admin access to all tenants (read-only by default)
- Laravel Horizon dashboard access
- Tenant support and troubleshooting
- Billing management
- System monitoring

This is completely separate from the main CycleBite application.

---

## 21. Glossary

| Term | Definition |
|------|------------|
| **Cycle Menu** | A rotating menu that repeats over a defined period |
| **Cycle Length** | Number of days in one complete menu rotation |
| **Meal Period** | A defined eating occasion label (Breakfast, Lunch, Dinner, Snack) |
| **Recipe** | A menu item with name, description, price, and attributes |
| **Modifier Group** | A set of options for customizing a recipe (all required) |
| **Modifier** | A single option within a modifier group |
| **Tenant** | An organization using CycleBite (multi-tenant model) |
| **Dietary Profile** | A customer's allergens and dietary patterns |
| **Order Window** | The time period during which orders can be placed |
| **Cutoff** | The deadline for placing/modifying orders (UTC-based) |
| **Aggregate** | Domain object that ensures business invariants (event-sourced) |
| **Projection** | Read model built from events for query optimization |
| **Slice** | Self-contained vertical feature module |
| **Snowflake ID** | Twitter-style distributed unique identifier |

---

## Appendix A: Allergen List

Standard allergens tracked (binary only, no severity levels):
- Milk/Dairy
- Eggs
- Fish
- Shellfish
- Tree Nuts
- Peanuts
- Wheat/Gluten
- Soybeans
- Sesame

## Appendix B: Dietary Patterns

Common dietary patterns:
- Vegetarian
- Vegan
- Pescatarian
- Keto/Low-Carb
- Paleo
- Halal
- Kosher
- Gluten-Free
- Dairy-Free

## Appendix C: Nutritional Data Schema

Fixed schema for nutritional data JSON:

```json
{
  "calories": 450,
  "protein_g": 25.5,
  "carbs_g": 30.0,
  "fat_g": 22.0,
  "fiber_g": 5.5,
  "sodium_mg": 890
}
```

All fields are optional but when provided must be numeric.

---

*Document Version: 2.0*
*Last Updated: 2026-01-03*
