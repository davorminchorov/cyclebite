# CycleBite Brand Identity & Design System

This document establishes the brand identity, visual language, and design system for CycleBite - a multi-tenant SaaS platform for cycle menu management.

---

## 1. Brand Identity

### 1.1 Brand Essence

**CycleBite** combines two core concepts:
- **Cycle**: The rotating, repeating nature of menu planning
- **Bite**: Food, meals, and the eating experience

**Brand Promise**: Simplify cycle menu management so food service teams can focus on what matters - great food and happy customers.

### 1.2 Brand Personality

| Trait | Expression |
|-------|------------|
| **Professional** | Clean interfaces, precise functionality, reliable performance |
| **Approachable** | Friendly without being cutesy, accessible to non-technical users |
| **Efficient** | Streamlined workflows, no wasted clicks, purposeful design |
| **Fresh** | Modern aesthetic, represents the freshness of well-planned meals |
| **Trustworthy** | Consistent behavior, clear feedback, data you can rely on |

### 1.3 Brand Voice

**Tone Guidelines:**
- Clear and direct, not corporate jargon
- Helpful and instructive, not condescending
- Confident but not boastful
- Warm but professional

**Writing Style:**
- Use active voice
- Keep sentences concise
- Lead with benefits, not features
- Avoid food puns (they get stale quickly)

**Examples:**

| Instead of... | Write... |
|---------------|----------|
| "Utilize our revolutionary menu optimization paradigm" | "Plan menus faster with drag-and-drop" |
| "Error: Invalid input detected in field" | "Please enter a valid price (e.g., 12.99)" |
| "Your delicious menu is ready to serve!" | "Menu published successfully" |

### 1.4 Logo Concept

**Primary Mark**: A stylized "C" formed by two arrows in a circular motion, suggesting both "cycle" and "continuity". The negative space hints at a plate or bowl.

**Wordmark**: "CycleBite" in a clean, modern sans-serif typeface with slightly rounded terminals for approachability.

**Logo Variants:**
- Full logo (mark + wordmark) - primary use
- Mark only - app icons, favicons, loading states
- Wordmark only - narrow horizontal spaces

**Clear Space**: Minimum clear space around logo equals the height of the "C" in the wordmark.

---

## 2. Color System

### 2.1 Primary Palette

The primary palette centers on a fresh green that evokes freshness, health, and growth - appropriate for a food service platform without being overly "organic" or casual.

```css
@theme {
  /* Primary - Fresh Green */
  --color-primary-50: oklch(0.97 0.02 145);
  --color-primary-100: oklch(0.94 0.04 145);
  --color-primary-200: oklch(0.88 0.08 145);
  --color-primary-300: oklch(0.80 0.12 145);
  --color-primary-400: oklch(0.70 0.15 145);
  --color-primary-500: oklch(0.60 0.16 145);  /* Base */
  --color-primary-600: oklch(0.50 0.14 145);
  --color-primary-700: oklch(0.42 0.12 145);
  --color-primary-800: oklch(0.35 0.10 145);
  --color-primary-900: oklch(0.28 0.08 145);
  --color-primary-950: oklch(0.18 0.06 145);
}
```

### 2.2 Secondary Palette

A warm amber complements the primary green, used for highlights, warnings, and call-to-action elements.

```css
@theme {
  /* Secondary - Warm Amber */
  --color-secondary-50: oklch(0.98 0.02 85);
  --color-secondary-100: oklch(0.95 0.05 85);
  --color-secondary-200: oklch(0.90 0.10 85);
  --color-secondary-300: oklch(0.83 0.14 85);
  --color-secondary-400: oklch(0.75 0.16 85);
  --color-secondary-500: oklch(0.68 0.15 85);  /* Base */
  --color-secondary-600: oklch(0.58 0.14 85);
  --color-secondary-700: oklch(0.48 0.12 85);
  --color-secondary-800: oklch(0.40 0.10 85);
  --color-secondary-900: oklch(0.32 0.08 85);
  --color-secondary-950: oklch(0.22 0.06 85);
}
```

### 2.3 Neutral Palette

A cool gray palette with a subtle blue undertone for a professional, modern feel.

```css
@theme {
  /* Neutrals - Cool Gray */
  --color-gray-50: oklch(0.98 0.005 260);
  --color-gray-100: oklch(0.96 0.008 260);
  --color-gray-200: oklch(0.92 0.010 260);
  --color-gray-300: oklch(0.87 0.012 260);
  --color-gray-400: oklch(0.70 0.015 260);
  --color-gray-500: oklch(0.55 0.015 260);  /* Base */
  --color-gray-600: oklch(0.45 0.015 260);
  --color-gray-700: oklch(0.37 0.015 260);
  --color-gray-800: oklch(0.27 0.012 260);
  --color-gray-900: oklch(0.20 0.010 260);
  --color-gray-950: oklch(0.13 0.008 260);
}
```

### 2.4 Semantic Colors

```css
@theme {
  /* Success */
  --color-success-light: oklch(0.90 0.10 145);
  --color-success: oklch(0.60 0.16 145);
  --color-success-dark: oklch(0.40 0.12 145);

  /* Warning */
  --color-warning-light: oklch(0.92 0.12 85);
  --color-warning: oklch(0.75 0.15 85);
  --color-warning-dark: oklch(0.55 0.14 85);

  /* Error */
  --color-error-light: oklch(0.90 0.08 25);
  --color-error: oklch(0.60 0.20 25);
  --color-error-dark: oklch(0.45 0.18 25);

  /* Info */
  --color-info-light: oklch(0.92 0.06 240);
  --color-info: oklch(0.65 0.12 240);
  --color-info-dark: oklch(0.50 0.12 240);
}
```

### 2.5 Dark Mode Colors

```css
@theme {
  /* Dark mode surface colors */
  --color-surface-dark: oklch(0.16 0.008 260);
  --color-surface-dark-elevated: oklch(0.20 0.010 260);
  --color-surface-dark-overlay: oklch(0.24 0.012 260);

  /* Dark mode text */
  --color-text-dark-primary: oklch(0.95 0.005 260);
  --color-text-dark-secondary: oklch(0.75 0.010 260);
  --color-text-dark-muted: oklch(0.55 0.010 260);
}
```

### 2.6 Color Usage Guidelines

| Element | Light Mode | Dark Mode |
|---------|------------|-----------|
| Background | `gray-50` | `surface-dark` |
| Card/Panel | `white` | `surface-dark-elevated` |
| Primary text | `gray-900` | `text-dark-primary` |
| Secondary text | `gray-600` | `text-dark-secondary` |
| Muted text | `gray-400` | `text-dark-muted` |
| Primary button | `primary-600` | `primary-500` |
| Primary button hover | `primary-700` | `primary-400` |
| Border | `gray-200` | `gray-800` |
| Divider | `gray-100` | `gray-900` |

---

## 3. Typography

### 3.1 Font Stack

**Primary Font**: Inter
- Clean, highly legible sans-serif
- Excellent support for UI use cases
- Variable font for optimal performance

**Monospace Font**: JetBrains Mono
- Used for prices, IDs, technical data
- Clear distinction between similar characters

```css
@theme {
  --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
  --font-mono: 'JetBrains Mono', ui-monospace, monospace;
}
```

### 3.2 Type Scale

Based on a 1.25 ratio (Major Third) for harmonious scaling:

```css
@theme {
  --text-xs: 0.75rem;      /* 12px */
  --text-sm: 0.875rem;     /* 14px */
  --text-base: 1rem;       /* 16px */
  --text-lg: 1.125rem;     /* 18px */
  --text-xl: 1.25rem;      /* 20px */
  --text-2xl: 1.5rem;      /* 24px */
  --text-3xl: 1.875rem;    /* 30px */
  --text-4xl: 2.25rem;     /* 36px */
  --text-5xl: 3rem;        /* 48px */
}
```

### 3.3 Font Weights

```css
@theme {
  --font-normal: 400;
  --font-medium: 500;
  --font-semibold: 600;
  --font-bold: 700;
}
```

### 3.4 Line Heights

```css
@theme {
  --leading-none: 1;
  --leading-tight: 1.25;
  --leading-snug: 1.375;
  --leading-normal: 1.5;
  --leading-relaxed: 1.625;
}
```

### 3.5 Typography Usage

| Element | Size | Weight | Line Height |
|---------|------|--------|-------------|
| Page title | `text-3xl` | `font-bold` | `leading-tight` |
| Section heading | `text-xl` | `font-semibold` | `leading-tight` |
| Card title | `text-lg` | `font-semibold` | `leading-snug` |
| Body text | `text-base` | `font-normal` | `leading-normal` |
| Small/helper text | `text-sm` | `font-normal` | `leading-normal` |
| Label | `text-sm` | `font-medium` | `leading-none` |
| Button | `text-sm` | `font-medium` | `leading-none` |
| Price | `text-lg` | `font-semibold` | `leading-none` |
| Badge | `text-xs` | `font-medium` | `leading-none` |

---

## 4. Spacing System

### 4.1 Base Scale

Using a 4px base unit for consistent spacing:

```css
@theme {
  --spacing-0: 0;
  --spacing-0.5: 0.125rem;  /* 2px */
  --spacing-1: 0.25rem;     /* 4px */
  --spacing-1.5: 0.375rem;  /* 6px */
  --spacing-2: 0.5rem;      /* 8px */
  --spacing-2.5: 0.625rem;  /* 10px */
  --spacing-3: 0.75rem;     /* 12px */
  --spacing-3.5: 0.875rem;  /* 14px */
  --spacing-4: 1rem;        /* 16px */
  --spacing-5: 1.25rem;     /* 20px */
  --spacing-6: 1.5rem;      /* 24px */
  --spacing-8: 2rem;        /* 32px */
  --spacing-10: 2.5rem;     /* 40px */
  --spacing-12: 3rem;       /* 48px */
  --spacing-16: 4rem;       /* 64px */
  --spacing-20: 5rem;       /* 80px */
  --spacing-24: 6rem;       /* 96px */
}
```

### 4.2 Spacing Guidelines

| Context | Spacing |
|---------|---------|
| Between related elements | `spacing-2` (8px) |
| Between form fields | `spacing-4` (16px) |
| Card padding | `spacing-4` to `spacing-6` |
| Section padding | `spacing-6` to `spacing-8` |
| Page padding | `spacing-6` (mobile), `spacing-8` (desktop) |
| Gap between cards in grid | `spacing-4` to `spacing-6` |

---

## 5. Border & Radius

### 5.1 Border Radius

```css
@theme {
  --radius-none: 0;
  --radius-sm: 0.25rem;    /* 4px - subtle rounding */
  --radius-md: 0.375rem;   /* 6px - default */
  --radius-lg: 0.5rem;     /* 8px - cards, modals */
  --radius-xl: 0.75rem;    /* 12px - larger panels */
  --radius-2xl: 1rem;      /* 16px - hero cards */
  --radius-full: 9999px;   /* pills, avatars */
}
```

### 5.2 Border Width

```css
@theme {
  --border-0: 0;
  --border-1: 1px;
  --border-2: 2px;
}
```

### 5.3 Usage Guidelines

| Element | Radius |
|---------|--------|
| Buttons | `radius-md` |
| Input fields | `radius-md` |
| Cards | `radius-lg` |
| Modals | `radius-xl` |
| Avatars | `radius-full` |
| Badges/Tags | `radius-full` |
| Dropdown menus | `radius-md` |
| Tooltips | `radius-sm` |

---

## 6. Shadows

### 6.1 Shadow Scale

```css
@theme {
  --shadow-sm: 0 1px 2px 0 rgb(0 0 0 / 0.05);
  --shadow-md: 0 4px 6px -1px rgb(0 0 0 / 0.1), 0 2px 4px -2px rgb(0 0 0 / 0.1);
  --shadow-lg: 0 10px 15px -3px rgb(0 0 0 / 0.1), 0 4px 6px -4px rgb(0 0 0 / 0.1);
  --shadow-xl: 0 20px 25px -5px rgb(0 0 0 / 0.1), 0 8px 10px -6px rgb(0 0 0 / 0.1);
}
```

### 6.2 Dark Mode Shadows

In dark mode, use reduced opacity shadows or rely more on border contrast:

```css
@theme {
  --shadow-dark-sm: 0 1px 2px 0 rgb(0 0 0 / 0.2);
  --shadow-dark-md: 0 4px 6px -1px rgb(0 0 0 / 0.3);
  --shadow-dark-lg: 0 10px 15px -3px rgb(0 0 0 / 0.4);
}
```

### 6.3 Usage Guidelines

| Element | Shadow |
|---------|--------|
| Cards (resting) | `shadow-sm` |
| Cards (hover) | `shadow-md` |
| Dropdowns | `shadow-lg` |
| Modals | `shadow-xl` |
| Buttons | none (use background) |

---

## 7. Components

### 7.1 Buttons

**Primary Button**
```html
<button class="bg-primary-600 hover:bg-primary-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:bg-primary-500 dark:hover:bg-primary-400">
  Save Menu
</button>
```

**Secondary Button**
```html
<button class="bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 px-4 py-2 rounded-md text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-200 dark:border-gray-600">
  Cancel
</button>
```

**Danger Button**
```html
<button class="bg-error hover:bg-error-dark text-white px-4 py-2 rounded-md text-sm font-medium transition-colors focus:outline-none focus:ring-2 focus:ring-error focus:ring-offset-2">
  Delete Recipe
</button>
```

**Button Sizes**
| Size | Padding | Font Size |
|------|---------|-----------|
| Small | `px-3 py-1.5` | `text-xs` |
| Default | `px-4 py-2` | `text-sm` |
| Large | `px-6 py-3` | `text-base` |

### 7.2 Form Fields

**Text Input**
```html
<div class="space-y-1">
  <label class="block text-sm font-medium text-gray-700 dark:text-gray-200">
    Recipe Name
  </label>
  <input
    type="text"
    class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm placeholder-gray-400 focus:outline-none focus:ring-1 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white dark:placeholder-gray-500"
    placeholder="Enter recipe name"
  />
</div>
```

**Select**
```html
<select class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-primary-500 focus:border-primary-500 dark:bg-gray-800 dark:border-gray-600 dark:text-white">
  <option>Select category</option>
</select>
```

**Error State**
```html
<input class="w-full px-3 py-2 border border-error rounded-md shadow-sm focus:outline-none focus:ring-1 focus:ring-error focus:border-error" />
<p class="mt-1 text-sm text-error">Recipe name is required</p>
```

### 7.3 Cards

**Standard Card**
```html
<div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 dark:bg-gray-800 dark:border-gray-700">
  <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Card Title</h3>
  <p class="mt-2 text-gray-600 dark:text-gray-300">Card content goes here.</p>
</div>
```

**Recipe Card**
```html
<div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden hover:shadow-md transition-shadow dark:bg-gray-800 dark:border-gray-700">
  <img src="recipe.jpg" alt="Recipe" class="w-full h-40 object-cover" />
  <div class="p-4">
    <h3 class="font-semibold text-gray-900 dark:text-white">Caesar Salad</h3>
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Appetizers</p>
    <p class="text-lg font-semibold text-primary-600 dark:text-primary-400 mt-2">$12.99</p>
  </div>
</div>
```

### 7.4 Badges & Tags

**Status Badge**
```html
<!-- Draft -->
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800 dark:bg-gray-700 dark:text-gray-200">
  Draft
</span>

<!-- Pending Review -->
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-warning-light text-warning-dark">
  Pending Review
</span>

<!-- Published -->
<span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-success-light text-success-dark">
  Published
</span>
```

**Dietary Tag**
```html
<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300">
  Vegetarian
</span>
```

**Allergen Warning**
```html
<span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-error-light text-error-dark">
  Contains: Nuts
</span>
```

### 7.5 Tables

```html
<div class="overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
  <table class="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
    <thead class="bg-gray-50 dark:bg-gray-800">
      <tr>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
          Recipe
        </th>
        <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
          Category
        </th>
        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider dark:text-gray-400">
          Price
        </th>
      </tr>
    </thead>
    <tbody class="bg-white divide-y divide-gray-200 dark:bg-gray-900 dark:divide-gray-700">
      <tr class="hover:bg-gray-50 dark:hover:bg-gray-800">
        <td class="px-6 py-4 text-sm text-gray-900 dark:text-white">Caesar Salad</td>
        <td class="px-6 py-4 text-sm text-gray-500 dark:text-gray-400">Appetizers</td>
        <td class="px-6 py-4 text-sm text-gray-900 font-mono text-right dark:text-white">$12.99</td>
      </tr>
    </tbody>
  </table>
</div>
```

### 7.6 Modals

```html
<div class="fixed inset-0 z-50 overflow-y-auto">
  <!-- Backdrop -->
  <div class="fixed inset-0 bg-black/50 transition-opacity"></div>

  <!-- Modal -->
  <div class="relative min-h-screen flex items-center justify-center p-4">
    <div class="relative bg-white rounded-xl shadow-xl max-w-md w-full dark:bg-gray-800">
      <div class="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
        <h3 class="text-lg font-semibold text-gray-900 dark:text-white">Modal Title</h3>
      </div>
      <div class="px-6 py-4">
        <p class="text-gray-600 dark:text-gray-300">Modal content goes here.</p>
      </div>
      <div class="px-6 py-4 border-t border-gray-200 flex justify-end gap-3 dark:border-gray-700">
        <button class="...">Cancel</button>
        <button class="...">Confirm</button>
      </div>
    </div>
  </div>
</div>
```

### 7.7 Navigation

**Sidebar Navigation Item**
```html
<!-- Active -->
<a class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md bg-primary-50 text-primary-700 dark:bg-primary-900/50 dark:text-primary-300">
  <svg class="w-5 h-5">...</svg>
  Menus
</a>

<!-- Inactive -->
<a class="flex items-center gap-3 px-3 py-2 text-sm font-medium rounded-md text-gray-600 hover:bg-gray-50 hover:text-gray-900 dark:text-gray-400 dark:hover:bg-gray-800 dark:hover:text-white">
  <svg class="w-5 h-5">...</svg>
  Recipes
</a>
```

### 7.8 Empty States

```html
<div class="text-center py-12">
  <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
    <!-- Icon -->
  </svg>
  <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">No recipes</h3>
  <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">Get started by creating a new recipe.</p>
  <div class="mt-6">
    <button class="...">
      Create Recipe
    </button>
  </div>
</div>
```

---

## 8. Iconography

### 8.1 Icon Style

- **Library**: Heroicons (outline style for navigation, solid for emphasis)
- **Size**: 20px default, 16px for inline, 24px for featured
- **Stroke Width**: 1.5px for outline icons

### 8.2 Common Icons

| Action | Icon Name |
|--------|-----------|
| Menu | `Bars3Icon` |
| Add | `PlusIcon` |
| Edit | `PencilIcon` |
| Delete | `TrashIcon` |
| Search | `MagnifyingGlassIcon` |
| Filter | `FunnelIcon` |
| Settings | `Cog6ToothIcon` |
| User | `UserIcon` |
| Notifications | `BellIcon` |
| Calendar | `CalendarIcon` |
| Clock | `ClockIcon` |
| Check | `CheckIcon` |
| Close | `XMarkIcon` |
| Arrow Right | `ArrowRightIcon` |
| Chevron Down | `ChevronDownIcon` |

### 8.3 Domain-Specific Icons

| Concept | Icon |
|---------|------|
| Recipe | `BookOpenIcon` |
| Category | `TagIcon` |
| Cycle Menu | `ArrowPathIcon` |
| Order | `ShoppingCartIcon` |
| Customer | `UserGroupIcon` |
| Kitchen | `FireIcon` |
| Reports | `ChartBarIcon` |
| Invoice | `DocumentTextIcon` |

---

## 9. Motion & Animation

### 9.1 Timing

```css
@theme {
  --duration-fast: 150ms;
  --duration-normal: 200ms;
  --duration-slow: 300ms;
}
```

### 9.2 Easing

```css
@theme {
  --ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
  --ease-out: cubic-bezier(0, 0, 0.2, 1);
  --ease-in: cubic-bezier(0.4, 0, 1, 1);
}
```

### 9.3 Animation Guidelines

| Element | Duration | Easing |
|---------|----------|--------|
| Button hover | `fast` | `ease-out` |
| Dropdown open | `normal` | `ease-out` |
| Modal enter | `slow` | `ease-out` |
| Modal exit | `normal` | `ease-in` |
| Toast enter | `normal` | `ease-out` |
| Loading spinner | continuous | linear |

### 9.4 Principles

- **Purposeful**: Animation should provide feedback or guide attention
- **Subtle**: Avoid flashy or distracting movements
- **Consistent**: Same types of actions should have same animations
- **Performant**: Use `transform` and `opacity` for smooth performance

---

## 10. Accessibility

### 10.1 Color Contrast

- Text on backgrounds: Minimum 4.5:1 contrast ratio (WCAG AA)
- Large text (18px+): Minimum 3:1 contrast ratio
- UI components and graphics: Minimum 3:1 contrast ratio

### 10.2 Focus States

All interactive elements must have visible focus indicators:

```css
.focus-ring {
  @apply focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2;
}
```

### 10.3 Keyboard Navigation

- All interactive elements accessible via Tab
- Escape closes modals and dropdowns
- Arrow keys navigate within menus
- Enter/Space activate buttons and links

### 10.4 Screen Reader Support

- Use semantic HTML elements
- Provide `aria-label` for icon-only buttons
- Use `aria-describedby` for form field errors
- Announce dynamic content changes with `aria-live`

---

## 11. Layout Patterns

### 11.1 Page Structure

```
+------------------+
|     Header       |
+------+----------+
| Side |  Main    |
| bar  |  Content |
|      |          |
+------+----------+
```

### 11.2 Responsive Breakpoints

```css
@theme {
  --screen-sm: 640px;
  --screen-md: 768px;
  --screen-lg: 1024px;
  --screen-xl: 1280px;
  --screen-2xl: 1536px;
}
```

### 11.3 Container Widths

```css
@theme {
  --container-sm: 640px;
  --container-md: 768px;
  --container-lg: 1024px;
  --container-xl: 1280px;
}
```

### 11.4 Grid System

Use CSS Grid with Tailwind utilities:

```html
<!-- 3-column card grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
  <!-- Cards -->
</div>

<!-- Menu calendar grid -->
<div class="grid grid-cols-7 gap-1">
  <!-- Days -->
</div>
```

---

## 12. Domain-Specific Patterns

### 12.1 Menu Day Card

For the cycle menu builder, each day in the calendar:

```html
<div class="bg-white border border-gray-200 rounded-lg p-3 min-h-[120px] dark:bg-gray-800 dark:border-gray-700">
  <div class="text-sm font-medium text-gray-900 dark:text-white mb-2">Day 1</div>
  <div class="space-y-2">
    <!-- Meal period slots -->
    <div class="text-xs text-gray-500 dark:text-gray-400">Breakfast</div>
    <div class="bg-gray-50 rounded p-2 text-sm dark:bg-gray-700">
      <!-- Recipe assignment or drop zone -->
    </div>
  </div>
</div>
```

### 12.2 Order Status Timeline

```html
<div class="flex items-center gap-2">
  <div class="w-8 h-8 rounded-full bg-success flex items-center justify-center text-white">
    <svg class="w-4 h-4"><!-- Check --></svg>
  </div>
  <div class="flex-1 h-1 bg-success"></div>
  <div class="w-8 h-8 rounded-full bg-success flex items-center justify-center text-white">
    <svg class="w-4 h-4"><!-- Check --></svg>
  </div>
  <div class="flex-1 h-1 bg-gray-200 dark:bg-gray-700"></div>
  <div class="w-8 h-8 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center text-gray-400">
    3
  </div>
</div>
```

### 12.3 Price Display

Always use monospace font for prices:

```html
<span class="font-mono text-lg font-semibold text-gray-900 dark:text-white">
  $12.99
</span>
```

### 12.4 Dietary Conflict Indicator

```html
<div class="relative">
  <div class="recipe-card ...">
    <!-- Recipe content -->
  </div>
  <!-- Conflict badge -->
  <div class="absolute -top-2 -right-2 w-6 h-6 rounded-full bg-warning flex items-center justify-center">
    <svg class="w-4 h-4 text-white"><!-- Warning icon --></svg>
  </div>
</div>
```

---

## 13. Implementation Notes

### 13.1 Tailwind Configuration

Add to your main CSS file:

```css
@import "tailwindcss";

@theme {
  /* All custom tokens from this document */
}
```

### 13.2 Component Library

Consider using Headless UI for complex interactive components:
- Dropdown menus
- Modal dialogs
- Comboboxes
- Tabs

### 13.3 Dark Mode Implementation

Use Tailwind's `dark:` variant:

```css
/* System preference */
@media (prefers-color-scheme: dark) {
  :root {
    color-scheme: dark;
  }
}

/* Or class-based for manual toggle */
.dark {
  color-scheme: dark;
}
```

---

## 14. Asset Checklist

- [ ] Logo files (SVG, PNG in various sizes)
- [ ] Favicon set (16px, 32px, 180px for Apple touch)
- [ ] Open Graph image (1200x630px)
- [ ] App icons for mobile (if applicable)
- [ ] Loading spinner animation
- [ ] Empty state illustrations
- [ ] Error page illustrations

---

*Document Version: 1.0*
*Last Updated: 2026-01-04*
