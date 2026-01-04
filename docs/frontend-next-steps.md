# CycleBite Frontend - Next Steps Implementation Plan

This document outlines what remains to be implemented in the CycleBite frontend, prioritized according to the product specification phases.

---

## Current Status Summary

### Completed

| Area                     | Status   | Notes                                                     |
|--------------------------|----------|-----------------------------------------------------------|
| Marketing Site           | Complete | Homepage, Features, Pricing, About, Contact               |
| Authentication           | Complete | Login, Register, Forgot Password, Logout                  |
| Route Protection         | Complete | Middleware protecting /app/* and /portal/*                |
| UI Component Library     | Complete | Button, Input, Card, Badge, Modal, Select, Toast          |
| Form Components          | Complete | FormField, FormLabel, FormError, FormSelect, PriceInput   |
| Feedback Components      | Complete | LoadingSpinner, SkeletonLoader, ErrorBoundary, EmptyState |
| API Client               | Complete | JSON:API fetch wrapper with error handling                |
| State Management         | Complete | Zustand stores (UI, notifications, realtime)              |
| Real-time Infrastructure | Complete | Laravel Echo + Pusher configured                          |
| Catalog Hooks            | Partial  | useRecipes, useCategories hooks exist                     |

### Not Started (Scaffolded Only)

- All dashboard pages (`/app/*`)
- All customer portal pages (`/portal/*`)
- Onboarding wizard
- Feature UI components (recipes, menus, customers, orders, etc.)
- Testing suite

---

## Phase 1: Staff Dashboard Foundation

**Priority: HIGH**
**Dependencies: Backend API endpoints for auth/me, tenant context**

### 1.1 App Shell Layout

Create the main application layout with sidebar navigation.

**Files to create:**
```
frontend/src/app/(app)/layout.tsx
frontend/src/components/layout/AppShell.tsx
frontend/src/components/layout/Sidebar.tsx
frontend/src/components/layout/AppHeader.tsx
frontend/src/components/layout/MobileNav.tsx
```

**Requirements:**
- Collapsible sidebar with navigation groups
- User dropdown with profile/logout
- Breadcrumb navigation
- Tenant context display
- Responsive design with mobile drawer
- Dark mode support

**Navigation structure:**
```typescript
// Note: Routes use (app) route group, so URLs don't include /app prefix
const navigation = [
  { name: 'Dashboard', href: '/dashboard', icon: HomeIcon },
  {
    name: 'Menu Management',
    children: [
      { name: 'Recipes', href: '/recipes', icon: BookOpenIcon },
      { name: 'Categories', href: '/categories', icon: TagIcon },
      { name: 'Menus', href: '/menus', icon: CalendarIcon },
    ],
  },
  {
    name: 'Operations',
    children: [
      { name: 'Orders', href: '/orders', icon: ShoppingCartIcon },
      { name: 'Kitchen', href: '/kitchen', icon: FireIcon },
      { name: 'Customers', href: '/customers', icon: UserGroupIcon },
    ],
  },
  {
    name: 'Business',
    children: [
      { name: 'Invoices', href: '/invoices', icon: DocumentTextIcon },
      { name: 'Reports', href: '/reports', icon: ChartBarIcon },
    ],
  },
  { name: 'Settings', href: '/settings', icon: CogIcon },
]
```

### 1.2 Dashboard Home Page

**Files to create:**
```
frontend/src/app/(app)/dashboard/page.tsx
frontend/src/features/dashboard/components/DashboardStats.tsx
frontend/src/features/dashboard/components/RecentOrders.tsx
frontend/src/features/dashboard/components/UpcomingMenus.tsx
frontend/src/features/dashboard/components/QuickActions.tsx
frontend/src/features/dashboard/api/dashboard.ts
frontend/src/features/dashboard/hooks/useDashboardStats.ts
```

**Requirements:**
- Welcome message with user name
- Key metrics cards (orders today, pending approvals, active customers)
- Recent orders list (last 5)
- Upcoming menus preview
- Quick action buttons (Create Recipe, Create Menu, Add Customer)
- Role-based content visibility

### 1.3 Checklist

- [x] Create AppShell layout component
- [x] Create Sidebar with navigation
- [x] Create AppHeader with user dropdown
- [x] Create MobileNav drawer
- [x] Create app route group layout
- [x] Build dashboard page
- [x] Build DashboardStats component
- [x] Build RecentOrders component
- [x] Build UpcomingMenus component
- [x] Build QuickActions component
- [x] Create dashboard API endpoints (client-side)
- [x] Create dashboard hooks
- [ ] Test responsive behavior
- [ ] Test role-based visibility

---

## Phase 2: Recipe Management (Catalog)

**Priority: HIGH**
**Dependencies: Categories API, Recipes API**

### 2.1 Categories Management

**Files to create:**
```
frontend/src/app/(app)/categories/page.tsx
frontend/src/features/catalog/components/CategoryList.tsx
frontend/src/features/catalog/components/CategoryForm.tsx
frontend/src/features/catalog/components/CategoryCard.tsx
frontend/src/features/catalog/schemas/category.ts
frontend/src/features/catalog/types/index.ts
```

**Requirements:**
- List all categories with sort order
- Create new category modal
- Edit category inline or modal
- Delete category with confirmation
- Reorder categories via drag-drop
- Show recipe count per category

### 2.2 Recipe List Page

**Files to create:**
```
frontend/src/app/(app)/recipes/page.tsx
frontend/src/features/catalog/components/RecipeList.tsx
frontend/src/features/catalog/components/RecipeCard.tsx
frontend/src/features/catalog/components/RecipeFilters.tsx
frontend/src/features/catalog/components/RecipeSearch.tsx
```

**Requirements:**
- Grid/list view toggle
- Search by name/description
- Filter by category
- Filter by dietary tags
- Filter by allergens (exclude)
- Sort by name, price, date
- Pagination
- Bulk actions (future)

### 2.3 Recipe Detail/Edit Page

**Files to create:**
```
frontend/src/app/(app)/recipes/[id]/page.tsx
frontend/src/app/(app)/recipes/new/page.tsx
frontend/src/features/catalog/components/RecipeForm.tsx
frontend/src/features/catalog/components/RecipeImageUpload.tsx
frontend/src/features/catalog/components/NutritionalDataForm.tsx
frontend/src/features/catalog/components/AllergenSelector.tsx
frontend/src/features/catalog/components/DietaryTagSelector.tsx
frontend/src/features/catalog/schemas/recipe.ts
```

**Requirements:**
- Create/edit recipe form
- Image upload with preview
- Category selection
- Base price input (cents display as dollars)
- Nutritional data form (optional fields)
- Allergen multi-select
- Dietary tag multi-select
- Form validation with Zod
- Unsaved changes warning

### 2.4 Modifier Management

**Files to create:**
```
frontend/src/features/catalog/components/ModifierEditor.tsx
frontend/src/features/catalog/components/ModifierGroupForm.tsx
frontend/src/features/catalog/components/ModifierOptionForm.tsx
```

**Requirements:**
- Add modifier groups to recipe
- Add options within groups
- Set price adjustments (positive/negative/zero)
- Reorder options
- Mark groups as required
- Delete groups/options

### 2.5 Checklist

- [x] Create category types and schemas
- [x] Build CategoryList component
- [x] Build CategoryForm component
- [x] Build CategoryCard component
- [x] Create categories page
- [x] Build RecipeList component
- [x] Build RecipeCard component
- [x] Build RecipeFilters component
- [x] Build RecipeSearch component
- [x] Create recipes list page
- [x] Build RecipeForm component
- [ ] Build RecipeImageUpload component
- [x] Build NutritionalDataForm component
- [x] Build AllergenSelector component
- [x] Build DietaryTagSelector component
- [x] Create recipe detail/edit page
- [x] Create new recipe page
- [ ] Build ModifierEditor component
- [ ] Build ModifierGroupForm component
- [ ] Build ModifierOptionForm component
- [ ] Test CRUD operations
- [ ] Test image upload flow
- [ ] Test form validation

---

## Phase 3: Cycle Menu Management

**Priority: HIGH**
**Dependencies: Recipes, Categories, Meal Periods API**

### 3.1 Meal Period Configuration

**Files to create:**
```
frontend/src/app/(app)/settings/meal-periods/page.tsx
frontend/src/features/settings/components/MealPeriodList.tsx
frontend/src/features/settings/components/MealPeriodForm.tsx
```

**Requirements:**
- List meal periods (Breakfast, Lunch, Dinner, etc.)
- Create/edit meal period names
- Reorder meal periods
- Delete unused meal periods

### 3.2 Menu List Page

**Files to create:**
```
frontend/src/app/(app)/menus/page.tsx
frontend/src/features/menu-planning/components/MenuList.tsx
frontend/src/features/menu-planning/components/MenuCard.tsx
frontend/src/features/menu-planning/components/MenuStatusBadge.tsx
frontend/src/features/menu-planning/components/MenuFilters.tsx
frontend/src/features/menu-planning/api/menus.ts
frontend/src/features/menu-planning/hooks/useMenus.ts
frontend/src/features/menu-planning/types/index.ts
```

**Requirements:**
- List all cycle menus with status
- Filter by status (draft, pending, approved, published, paused, archived)
- Show cycle length, start date
- Quick actions (edit, duplicate, archive)
- Status badges with colors

### 3.3 Menu Builder (Wizard)

**Files to create:**
```
frontend/src/app/(app)/menus/new/page.tsx
frontend/src/app/(app)/menus/[id]/edit/page.tsx
frontend/src/features/menu-planning/components/MenuBuilder.tsx
frontend/src/features/menu-planning/components/MenuWizardStep1.tsx  # Basic info
frontend/src/features/menu-planning/components/MenuWizardStep2.tsx  # Meal periods
frontend/src/features/menu-planning/components/MenuWizardStep3.tsx  # Day assignments
frontend/src/features/menu-planning/components/MenuWizardStep4.tsx  # Review
frontend/src/features/menu-planning/components/MenuDayCard.tsx
frontend/src/features/menu-planning/components/RecipeAssignment.tsx
frontend/src/features/menu-planning/components/MenuCalendar.tsx
frontend/src/features/menu-planning/schemas/menu.ts
```

**Requirements:**
- Step 1: Name, description, cycle length, start date
- Step 2: Select meal periods for this menu
- Step 3: Assign recipes to day/meal period slots
- Step 4: Review and submit
- Step-by-step validation
- Recipe search within assignment
- Drag-drop recipe assignment
- Visual calendar preview
- Save draft at any step

### 3.4 Approval Workflow

**Files to create:**
```
frontend/src/app/(app)/menus/approvals/page.tsx
frontend/src/features/menu-planning/components/ApprovalQueue.tsx
frontend/src/features/menu-planning/components/ApprovalCard.tsx
frontend/src/features/menu-planning/components/ApprovalActions.tsx
```

**Requirements:**
- List menus pending approval
- View full menu details
- Approve/reject with optional comment
- Real-time updates (menu disappears when approved by another)
- Role-based access (Menu Manager+)

### 3.5 Menu Detail Page

**Files to create:**
```
frontend/src/app/(app)/menus/[id]/page.tsx
frontend/src/features/menu-planning/components/MenuDetail.tsx
frontend/src/features/menu-planning/components/MenuDayView.tsx
frontend/src/features/menu-planning/components/MenuActions.tsx
```

**Requirements:**
- Full menu view by day/meal period
- Status display with history
- Actions based on status (edit, submit, approve, publish, pause, resume)
- Publish confirmation with dietary conflict check
- Pause with behavior selection (skip, reset, hold)

### 3.6 Checklist

- [x] Create meal period settings page
- [x] Build MealPeriodList component
- [ ] Build MealPeriodForm component (integrated into MealPeriodList)
- [x] Create menu types and schemas
- [x] Create menus API
- [x] Create useMenus hook
- [x] Build MenuList component
- [x] Build MenuCard component
- [x] Build MenuStatusBadge component
- [x] Create menus list page
- [x] Build MenuBuilder wizard
- [x] Build wizard step components (Step1-4)
- [x] Build MenuDayCard component (part of wizard)
- [x] Build RecipeAssignment component (part of wizard)
- [ ] Build MenuCalendar component
- [x] Create new menu page
- [ ] Create edit menu page
- [x] Build ApprovalQueue component
- [x] Build ApprovalCard component (integrated into ApprovalQueue)
- [x] Create approvals page
- [x] Build MenuDetail component
- [x] Build MenuActions component (integrated into MenuDetail)
- [x] Create menu detail page
- [ ] Test wizard flow
- [ ] Test approval workflow
- [ ] Test real-time approval updates

---

## Phase 4: Customer Management (CRM)

**Priority: MEDIUM**
**Dependencies: Customers API, Dietary Profiles API**

### 4.1 Customer List Page

**Files to create:**
```
frontend/src/app/(app)/customers/page.tsx
frontend/src/features/customers/components/CustomerList.tsx
frontend/src/features/customers/components/CustomerCard.tsx
frontend/src/features/customers/components/CustomerFilters.tsx
frontend/src/features/customers/components/CustomerSearch.tsx
frontend/src/features/customers/api/customers.ts
frontend/src/features/customers/hooks/useCustomers.ts
frontend/src/features/customers/types/index.ts
```

**Requirements:**
- List all customers
- Search by name/email
- Filter by tags (freeform)
- Filter by dietary requirements
- Show menu subscription status
- Bulk actions (future)

### 4.2 Customer Detail/Edit Page

**Files to create:**
```
frontend/src/app/(app)/customers/[id]/page.tsx
frontend/src/app/(app)/customers/new/page.tsx
frontend/src/features/customers/components/CustomerForm.tsx
frontend/src/features/customers/components/CustomerProfile.tsx
frontend/src/features/customers/components/DietaryProfileForm.tsx
frontend/src/features/customers/components/CustomerTags.tsx
frontend/src/features/customers/components/CustomerOrderHistory.tsx
frontend/src/features/customers/components/CustomerCommunicationLog.tsx
frontend/src/features/customers/schemas/customer.ts
```

**Requirements:**
- Create/edit customer
- Contact information (name, email, phone, address)
- Dietary profile management (allergens, dietary patterns)
- Freeform tags
- Menu subscription assignment
- Order history view
- Communication log view

### 4.3 Checklist

- [ ] Create customer types and schemas
- [ ] Create customers API
- [ ] Create useCustomers hook
- [ ] Build CustomerList component
- [ ] Build CustomerCard component
- [ ] Build CustomerFilters component
- [ ] Build CustomerSearch component
- [ ] Create customers list page
- [ ] Build CustomerForm component
- [ ] Build CustomerProfile component
- [ ] Build DietaryProfileForm component
- [ ] Build CustomerTags component
- [ ] Build CustomerOrderHistory component
- [ ] Build CustomerCommunicationLog component
- [ ] Create customer detail page
- [ ] Create new customer page
- [ ] Test CRUD operations
- [ ] Test tag management

---

## Phase 5: Ordering System

**Priority: MEDIUM**
**Dependencies: Orders API, Customers, Menus**

### 5.1 Order List Page

**Files to create:**
```
frontend/src/app/(app)/orders/page.tsx
frontend/src/features/ordering/components/OrderList.tsx
frontend/src/features/ordering/components/OrderCard.tsx
frontend/src/features/ordering/components/OrderFilters.tsx
frontend/src/features/ordering/components/OrderStatusBadge.tsx
frontend/src/features/ordering/api/orders.ts
frontend/src/features/ordering/hooks/useOrders.ts
frontend/src/features/ordering/types/index.ts
```

**Requirements:**
- List all orders
- Filter by status
- Filter by date range
- Filter by customer
- Filter by menu
- Sort by date, status
- Pagination

### 5.2 Order Detail Page

**Files to create:**
```
frontend/src/app/(app)/orders/[id]/page.tsx
frontend/src/features/ordering/components/OrderDetail.tsx
frontend/src/features/ordering/components/OrderItems.tsx
frontend/src/features/ordering/components/OrderTimeline.tsx
frontend/src/features/ordering/components/OrderActions.tsx
frontend/src/features/ordering/components/ModificationRequest.tsx
```

**Requirements:**
- Full order details
- Line items with modifiers
- Status timeline
- Status update actions
- Modification request handling (approve/reject)
- Invoice link

### 5.3 Kitchen Display

**Files to create:**
```
frontend/src/app/(app)/kitchen/page.tsx
frontend/src/features/ordering/components/KitchenDisplay.tsx
frontend/src/features/ordering/components/KitchenOrderCard.tsx
frontend/src/features/ordering/components/KitchenFilters.tsx
frontend/src/features/ordering/hooks/useKitchenDisplay.ts
```

**Requirements:**
- Real-time order feed
- Filter by meal period
- Filter by status
- Visual alerts for new orders
- Quick status updates (confirm, in prep, ready, delivered)
- Auto-refresh with WebSocket
- Heartbeat + full sync recovery

### 5.4 Checklist

- [ ] Create order types and schemas
- [ ] Create orders API
- [ ] Create useOrders hook
- [ ] Build OrderList component
- [ ] Build OrderCard component
- [ ] Build OrderFilters component
- [ ] Build OrderStatusBadge component
- [ ] Create orders list page
- [ ] Build OrderDetail component
- [ ] Build OrderItems component
- [ ] Build OrderTimeline component
- [ ] Build OrderActions component
- [ ] Build ModificationRequest component
- [ ] Create order detail page
- [ ] Build KitchenDisplay component
- [ ] Build KitchenOrderCard component
- [ ] Build KitchenFilters component
- [ ] Create useKitchenDisplay hook (real-time)
- [ ] Create kitchen display page
- [ ] Test real-time updates
- [ ] Test status transitions

---

## Phase 6: Invoicing & Billing

**Priority: MEDIUM**
**Dependencies: Invoices API, Orders**

### 6.1 Invoice List Page

**Files to create:**
```
frontend/src/app/(app)/invoices/page.tsx
frontend/src/features/billing/components/InvoiceList.tsx
frontend/src/features/billing/components/InvoiceCard.tsx
frontend/src/features/billing/components/InvoiceFilters.tsx
frontend/src/features/billing/components/InvoiceStatusBadge.tsx
frontend/src/features/billing/api/invoices.ts
frontend/src/features/billing/hooks/useInvoices.ts
frontend/src/features/billing/types/index.ts
```

### 6.2 Invoice Detail Page

**Files to create:**
```
frontend/src/app/(app)/invoices/[id]/page.tsx
frontend/src/features/billing/components/InvoiceDetail.tsx
frontend/src/features/billing/components/InvoiceLineItems.tsx
frontend/src/features/billing/components/InvoiceActions.tsx
```

**Requirements:**
- Invoice details with line items
- Status management (draft, sent, paid, overdue, cancelled)
- Mark as paid action
- Send invoice action
- PDF export

### 6.3 Checklist

- [ ] Create invoice types and schemas
- [ ] Create invoices API
- [ ] Create useInvoices hook
- [ ] Build InvoiceList component
- [ ] Build InvoiceCard component
- [ ] Build InvoiceFilters component
- [ ] Build InvoiceStatusBadge component
- [ ] Create invoices list page
- [ ] Build InvoiceDetail component
- [ ] Build InvoiceLineItems component
- [ ] Build InvoiceActions component
- [ ] Create invoice detail page
- [ ] Test invoice workflow

---

## Phase 7: Customer Portal

**Priority: MEDIUM**
**Dependencies: Portal API, Customer Auth**

### 7.1 Portal Layout

**Files to create:**
```
frontend/src/app/(portal)/layout.tsx
frontend/src/app/(portal)/[tenantId]/layout.tsx
frontend/src/components/layout/PortalShell.tsx
frontend/src/components/layout/PortalHeader.tsx
frontend/src/components/layout/PortalNav.tsx
```

**Requirements:**
- Clean, customer-facing design
- "Powered by CycleBite" branding
- Simple navigation (Menus, Orders, Profile)
- Responsive mobile-first

### 7.2 Portal Menu View

**Files to create:**
```
frontend/src/app/(portal)/[tenantId]/menus/page.tsx
frontend/src/features/portal/components/PortalMenuView.tsx
frontend/src/features/portal/components/PortalMenuDay.tsx
frontend/src/features/portal/components/PortalRecipeCard.tsx
frontend/src/features/portal/components/DietaryConflictBadge.tsx
frontend/src/features/portal/api/portal.ts
frontend/src/features/portal/hooks/usePortalMenu.ts
```

**Requirements:**
- View subscribed menu for full cycle
- Browse by day/meal period
- Recipe details in modal
- Dietary conflict indicators (highlighted, still orderable)
- Add to cart functionality

### 7.3 Portal Cart & Checkout

**Files to create:**
```
frontend/src/features/portal/components/PortalCart.tsx
frontend/src/features/portal/components/CartItem.tsx
frontend/src/features/portal/components/ModifierSelection.tsx
frontend/src/features/portal/components/CheckoutForm.tsx
frontend/src/features/portal/stores/cart.ts
```

**Requirements:**
- Session-only cart (no persistence)
- Modifier selection for each item
- Cart summary with totals
- Order notes field
- Checkout confirmation
- Order cutoff enforcement

### 7.4 Portal Order History

**Files to create:**
```
frontend/src/app/(portal)/[tenantId]/orders/page.tsx
frontend/src/app/(portal)/[tenantId]/orders/[id]/page.tsx
frontend/src/features/portal/components/PortalOrderList.tsx
frontend/src/features/portal/components/PortalOrderDetail.tsx
frontend/src/features/portal/components/ModificationRequestForm.tsx
```

**Requirements:**
- View order history
- Order details with line items
- Request modification form
- Track modification request status

### 7.5 Portal Profile

**Files to create:**
```
frontend/src/app/(portal)/[tenantId]/profile/page.tsx
frontend/src/features/portal/components/PortalProfile.tsx
frontend/src/features/portal/components/PortalDietaryProfile.tsx
```

**Requirements:**
- View/edit contact information
- Manage dietary profile
- Change password

### 7.6 Checklist

- [ ] Create portal layout
- [ ] Build PortalShell component
- [ ] Build PortalHeader component
- [ ] Build PortalNav component
- [ ] Create portal API
- [ ] Create usePortalMenu hook
- [ ] Build PortalMenuView component
- [ ] Build PortalMenuDay component
- [ ] Build PortalRecipeCard component
- [ ] Build DietaryConflictBadge component
- [ ] Create portal menus page
- [ ] Build PortalCart component
- [ ] Build CartItem component
- [ ] Build ModifierSelection component
- [ ] Build CheckoutForm component
- [ ] Create cart store (Zustand)
- [ ] Build PortalOrderList component
- [ ] Build PortalOrderDetail component
- [ ] Build ModificationRequestForm component
- [ ] Create portal orders pages
- [ ] Build PortalProfile component
- [ ] Build PortalDietaryProfile component
- [ ] Create portal profile page
- [ ] Test ordering flow
- [ ] Test cutoff enforcement

---

## Phase 8: Onboarding Wizard

**Priority: HIGH**
**Dependencies: All setup APIs**

### 8.1 Onboarding Flow

**Files to create:**
```
frontend/src/app/(app)/onboarding/page.tsx
frontend/src/features/onboarding/components/OnboardingWizard.tsx
frontend/src/features/onboarding/components/StepIndicator.tsx
frontend/src/features/onboarding/components/OnboardingStep1.tsx  # Tenant info
frontend/src/features/onboarding/components/OnboardingStep2.tsx  # Meal periods
frontend/src/features/onboarding/components/OnboardingStep3.tsx  # First category
frontend/src/features/onboarding/components/OnboardingStep4.tsx  # First recipe
frontend/src/features/onboarding/components/OnboardingStep5.tsx  # First menu
frontend/src/features/onboarding/components/OnboardingStep6.tsx  # Invite team
frontend/src/features/onboarding/components/OnboardingComplete.tsx
frontend/src/features/onboarding/api/onboarding.ts
frontend/src/features/onboarding/hooks/useOnboarding.ts
frontend/src/features/onboarding/schemas/onboarding.ts
```

**Requirements:**
- Must complete in single session
- Step 1: Basic tenant info (name, timezone, locale)
- Step 2: Configure meal periods
- Step 3: Create first category
- Step 4: Create first recipe (modifiers optional)
- Step 5: Create first cycle menu
- Step 6: Invite team members
- Progress indicator
- Skip optional steps
- Redirect to dashboard on completion

### 8.2 Checklist

- [x] Create onboarding API
- [x] Create useOnboarding hook
- [x] Create onboarding schemas
- [x] Build OnboardingWizard component
- [x] Build StepIndicator component
- [x] Build TenantInfoStep (tenant info)
- [x] Build MealPeriodsStep (meal periods)
- [x] Build CategoryStep (category)
- [x] Build RecipeStep (recipe)
- [x] Build MenuStep (menu)
- [x] Build TeamStep (team invites)
- [x] Build OnboardingComplete component
- [x] Create onboarding page
- [ ] Test full onboarding flow
- [ ] Test redirect to dashboard

---

## Phase 9: Reports & Analytics

**Priority: LOW**
**Dependencies: Reports API**

### 9.1 Reports Dashboard

**Files to create:**
```
frontend/src/app/(app)/reports/page.tsx
frontend/src/features/reports/components/ReportsDashboard.tsx
frontend/src/features/reports/components/ReportCard.tsx
```

### 9.2 Individual Reports

**Files to create:**
```
frontend/src/app/(app)/reports/demand/page.tsx
frontend/src/app/(app)/reports/menu-performance/page.tsx
frontend/src/app/(app)/reports/customer-analytics/page.tsx
frontend/src/app/(app)/reports/financial/page.tsx
frontend/src/features/reports/components/DemandForecast.tsx
frontend/src/features/reports/components/MenuPerformance.tsx
frontend/src/features/reports/components/CustomerAnalytics.tsx
frontend/src/features/reports/components/FinancialReport.tsx
frontend/src/features/reports/components/ReportExport.tsx
frontend/src/features/reports/api/reports.ts
frontend/src/features/reports/hooks/useReports.ts
```

**Requirements:**
- Demand forecast (quantities by item)
- Menu performance (popular/unpopular items)
- Customer analytics (patterns, preferences)
- Financial reports (revenue by menu/customer/cycle)
- CSV export for all reports
- Date range selection
- Queued generation for complex reports

### 9.3 Checklist

- [ ] Create reports API
- [ ] Create useReports hooks
- [ ] Build ReportsDashboard component
- [ ] Build ReportCard component
- [ ] Build DemandForecast component
- [ ] Build MenuPerformance component
- [ ] Build CustomerAnalytics component
- [ ] Build FinancialReport component
- [ ] Build ReportExport component
- [ ] Create reports pages
- [ ] Test CSV export
- [ ] Test queued report generation

---

## Phase 10: Settings

**Priority: LOW**
**Dependencies: Settings API**

### 10.1 Settings Pages

**Files to create:**
```
frontend/src/app/(app)/settings/page.tsx
frontend/src/app/(app)/settings/profile/page.tsx
frontend/src/app/(app)/settings/team/page.tsx
frontend/src/app/(app)/settings/tenant/page.tsx
frontend/src/features/settings/components/SettingsLayout.tsx
frontend/src/features/settings/components/ProfileSettings.tsx
frontend/src/features/settings/components/TeamManagement.tsx
frontend/src/features/settings/components/TenantSettings.tsx
frontend/src/features/settings/components/UserInviteForm.tsx
frontend/src/features/settings/api/settings.ts
```

**Requirements:**
- Profile: Name, email, password change
- Team: List users, invite new, manage roles, remove
- Tenant: Name, timezone, locale, order window rules
- Role-based access (Admin only for team/tenant)

### 10.2 Checklist

- [ ] Create settings API
- [ ] Build SettingsLayout component
- [ ] Build ProfileSettings component
- [ ] Build TeamManagement component
- [ ] Build TenantSettings component
- [ ] Build UserInviteForm component
- [ ] Create settings pages
- [ ] Test role-based access
- [ ] Test invite flow

---

## Phase 11: Testing Suite

**Priority: MEDIUM**
**Dependencies: All components**

### 11.1 Test Setup

**Files to create/update:**
```
frontend/tests/setup.ts
frontend/tests/utils.tsx
frontend/tests/mocks/handlers.ts
frontend/tests/mocks/data.ts
frontend/vitest.config.ts
```

### 11.2 Component Tests

- UI components (Button, Input, Modal, etc.)
- Form components
- Feature components (RecipeCard, OrderList, etc.)
- Page layouts

### 11.3 Integration Tests

- Auth flow
- CRUD operations
- Real-time updates
- Form submissions

### 11.4 Checklist

- [ ] Configure Vitest properly
- [ ] Set up MSW handlers
- [ ] Create test utilities
- [ ] Create mock data factories
- [ ] Write UI component tests
- [ ] Write form component tests
- [ ] Write feature component tests
- [ ] Write integration tests
- [ ] Set up CI test pipeline

---

## Implementation Priority Order

Based on the product specification phases:

### Sprint 1 (Foundation)
1. **App Shell Layout** - Required for all dashboard pages
2. **Dashboard Home** - Entry point after login
3. **Onboarding Wizard** - Required for new tenant setup

### Sprint 2 (Menu Management Core)
4. **Categories Management** - Required for recipes
5. **Recipe Management** - Core catalog functionality
6. **Modifier Management** - Part of recipes

### Sprint 3 (Menu Planning)
7. **Meal Period Configuration** - Required for menus
8. **Menu Builder Wizard** - Core feature
9. **Approval Workflow** - Required for publishing

### Sprint 4 (Customer & Ordering)
10. **Customer Management** - CRM features
11. **Order Management** - Order handling
12. **Kitchen Display** - Real-time operations

### Sprint 5 (Portal & Billing)
13. **Customer Portal** - Customer-facing ordering
14. **Invoice Management** - Billing features

### Sprint 6 (Polish)
15. **Reports & Analytics** - Business intelligence
16. **Settings** - Configuration
17. **Testing Suite** - Quality assurance

---

## Technical Considerations

### State Management Strategy

- **Server State**: TanStack Query for all API data
- **Client State**: Zustand for UI state, cart, notifications
- **Form State**: React Hook Form + Zod

### Real-time Architecture

- **Kitchen Display**: WebSocket subscription to `tenant.{id}` channel
- **Approval Queue**: WebSocket for live updates
- **Notifications**: User-specific channel `user.{id}`
- **Recovery**: Heartbeat every 30s, full sync every 5 min

### API Integration Pattern

```typescript
// Standard pattern for all features
// 1. Types in types/index.ts
// 2. Zod schemas in schemas/*.ts
// 3. API functions in api/*.ts
// 4. TanStack Query hooks in hooks/*.ts
// 5. Components consume hooks
```

### Error Handling

- API errors displayed via toast notifications
- Form errors displayed inline
- Network errors trigger retry logic
- 401 errors redirect to login

### Performance Targets

| Metric | Target |
|--------|--------|
| Initial page load | < 1.5s |
| Navigation | < 300ms |
| Form submission | < 500ms |
| Real-time update | < 100ms |

---

*Document Version: 1.0*
*Last Updated: 2026-01-04*
