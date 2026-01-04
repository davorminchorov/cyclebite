# CycleBite Frontend Implementation Plan

This document outlines the implementation approach for the CycleBite frontend using Next.js 14+ with App Router, deployed on Vercel.

---

## Overview

The frontend consists of two main parts:
1. **Marketing Site** (`cyclebite.com`) - Public pages for conversion
2. **Application** (`app.cyclebite.com`) - SaaS dashboard for staff and customer portal

Both share the same design system and codebase for seamless visual transition.

---

## Technology Stack

| Category | Technology | Version |
|----------|------------|---------|
| Framework | Next.js (App Router) | 15.x |
| Language | TypeScript (strict mode) | 5.x |
| Styling | Tailwind CSS | 4.x |
| Server State | TanStack Query | 5.x |
| Client State | Zustand | 5.x |
| Forms | React Hook Form + Zod | 7.x / 3.x |
| UI Components | Headless UI | 2.x |
| Icons | Heroicons | 2.x |
| Real-time | Laravel Echo | 2.x |
| Testing | Vitest + Testing Library | 3.x / 16.x |
| Linting | ESLint + Prettier | 9.x / 3.x |

---

## Phase 1: Project Initialization

### 1.1 Create Next.js Project

```bash
cd /Users/davorminchorov/Code/GitHub/cyclebite
npx create-next-app@latest frontend --typescript --tailwind --eslint --app --src-dir --import-alias "@/*"
```

### 1.2 Directory Structure

```
frontend/
├── src/
│   ├── app/                          # Next.js App Router
│   │   ├── (marketing)/              # Route group for marketing site
│   │   │   ├── layout.tsx
│   │   │   ├── page.tsx              # Homepage
│   │   │   ├── features/
│   │   │   ├── pricing/
│   │   │   ├── about/
│   │   │   ├── contact/
│   │   │   ├── docs/
│   │   │   ├── changelog/
│   │   │   ├── privacy/
│   │   │   └── terms/
│   │   │
│   │   ├── (app)/                    # Route group for SaaS application
│   │   │   ├── layout.tsx
│   │   │   ├── dashboard/
│   │   │   ├── recipes/
│   │   │   ├── categories/
│   │   │   ├── menus/
│   │   │   ├── customers/
│   │   │   ├── orders/
│   │   │   ├── invoices/
│   │   │   ├── kitchen/
│   │   │   ├── reports/
│   │   │   └── settings/
│   │   │
│   │   ├── (portal)/                 # Route group for customer portal
│   │   │   ├── layout.tsx
│   │   │   ├── [tenantId]/
│   │   │   │   ├── menus/
│   │   │   │   ├── orders/
│   │   │   │   └── profile/
│   │   │
│   │   ├── (auth)/                   # Auth pages (shared)
│   │   │   ├── login/
│   │   │   ├── register/
│   │   │   ├── forgot-password/
│   │   │   └── invite/[token]/
│   │   │
│   │   ├── api/                      # API routes for proxy
│   │   │   └── [...path]/
│   │   │       └── route.ts
│   │   │
│   │   ├── layout.tsx                # Root layout
│   │   ├── not-found.tsx
│   │   └── error.tsx
│   │
│   ├── features/                     # Feature-based modules (mirrors slices)
│   │   ├── auth/
│   │   │   ├── components/
│   │   │   ├── hooks/
│   │   │   ├── api/
│   │   │   ├── stores/
│   │   │   ├── types/
│   │   │   └── schemas/
│   │   │
│   │   ├── catalog/
│   │   │   ├── components/
│   │   │   │   ├── RecipeCard.tsx
│   │   │   │   ├── RecipeForm.tsx
│   │   │   │   ├── CategoryList.tsx
│   │   │   │   └── ModifierEditor.tsx
│   │   │   ├── hooks/
│   │   │   │   ├── useRecipes.ts
│   │   │   │   ├── useRecipe.ts
│   │   │   │   └── useCategories.ts
│   │   │   ├── api/
│   │   │   │   └── catalog.ts
│   │   │   ├── types/
│   │   │   │   └── index.ts
│   │   │   └── schemas/
│   │   │       └── recipe.ts
│   │   │
│   │   ├── menu-planning/
│   │   │   ├── components/
│   │   │   │   ├── MenuBuilder.tsx
│   │   │   │   ├── MenuDayCard.tsx
│   │   │   │   ├── ApprovalQueue.tsx
│   │   │   │   └── MenuCalendar.tsx
│   │   │   ├── hooks/
│   │   │   ├── api/
│   │   │   ├── types/
│   │   │   └── schemas/
│   │   │
│   │   ├── customers/
│   │   │   ├── components/
│   │   │   ├── hooks/
│   │   │   ├── api/
│   │   │   ├── types/
│   │   │   └── schemas/
│   │   │
│   │   ├── ordering/
│   │   │   ├── components/
│   │   │   │   ├── OrderList.tsx
│   │   │   │   ├── OrderDetail.tsx
│   │   │   │   ├── KitchenDisplay.tsx
│   │   │   │   └── OrderStatusBadge.tsx
│   │   │   ├── hooks/
│   │   │   ├── api/
│   │   │   ├── types/
│   │   │   └── schemas/
│   │   │
│   │   ├── billing/
│   │   │   ├── components/
│   │   │   ├── hooks/
│   │   │   ├── api/
│   │   │   ├── types/
│   │   │   └── schemas/
│   │   │
│   │   ├── portal/
│   │   │   ├── components/
│   │   │   ├── hooks/
│   │   │   ├── api/
│   │   │   ├── types/
│   │   │   └── schemas/
│   │   │
│   │   └── onboarding/
│   │       ├── components/
│   │       │   ├── OnboardingWizard.tsx
│   │       │   └── StepIndicator.tsx
│   │       ├── hooks/
│   │       ├── api/
│   │       ├── types/
│   │       └── schemas/
│   │
│   ├── components/                   # Shared UI components
│   │   ├── ui/                       # Base UI primitives
│   │   │   ├── Button.tsx
│   │   │   ├── Input.tsx
│   │   │   ├── Select.tsx
│   │   │   ├── Modal.tsx
│   │   │   ├── Dropdown.tsx
│   │   │   ├── Badge.tsx
│   │   │   ├── Card.tsx
│   │   │   ├── Table.tsx
│   │   │   ├── Tabs.tsx
│   │   │   ├── Toast.tsx
│   │   │   └── Tooltip.tsx
│   │   │
│   │   ├── layout/                   # Layout components
│   │   │   ├── AppShell.tsx
│   │   │   ├── Sidebar.tsx
│   │   │   ├── Header.tsx
│   │   │   ├── Footer.tsx
│   │   │   └── MobileNav.tsx
│   │   │
│   │   ├── forms/                    # Form components
│   │   │   ├── FormField.tsx
│   │   │   ├── FormLabel.tsx
│   │   │   ├── FormError.tsx
│   │   │   ├── FormSelect.tsx
│   │   │   └── PriceInput.tsx
│   │   │
│   │   └── feedback/                 # Feedback components
│   │       ├── LoadingSpinner.tsx
│   │       ├── EmptyState.tsx
│   │       ├── ErrorBoundary.tsx
│   │       └── SkeletonLoader.tsx
│   │
│   ├── lib/                          # Core utilities
│   │   ├── api/
│   │   │   ├── client.ts             # API client setup
│   │   │   ├── types.ts              # JSON:API types
│   │   │   └── errors.ts             # Error handling
│   │   │
│   │   ├── auth/
│   │   │   ├── session.ts            # Server-side session
│   │   │   ├── middleware.ts         # Auth middleware
│   │   │   └── guards.ts             # Route protection
│   │   │
│   │   ├── realtime/
│   │   │   ├── echo.ts               # Laravel Echo setup
│   │   │   ├── channels.ts           # Channel subscriptions
│   │   │   └── hooks.ts              # useChannel, usePresence
│   │   │
│   │   └── utils/
│   │       ├── money.ts              # Money formatting
│   │       ├── date.ts               # Date formatting
│   │       ├── cn.ts                 # Class name utility
│   │       └── validation.ts         # Common validators
│   │
│   ├── stores/                       # Global Zustand stores
│   │   ├── ui.ts                     # UI state (sidebar, modals)
│   │   ├── notifications.ts          # Toast notifications
│   │   └── realtime.ts               # WebSocket connection state
│   │
│   ├── providers/                    # React context providers
│   │   ├── QueryProvider.tsx         # TanStack Query
│   │   ├── AuthProvider.tsx          # Auth context
│   │   └── EchoProvider.tsx          # Laravel Echo
│   │
│   ├── hooks/                        # Shared hooks
│   │   ├── useAuth.ts
│   │   ├── usePermissions.ts
│   │   ├── usePagination.ts
│   │   ├── useDebounce.ts
│   │   └── useMediaQuery.ts
│   │
│   ├── types/                        # Global types
│   │   ├── api.ts                    # API response types
│   │   ├── auth.ts                   # Auth types
│   │   └── common.ts                 # Shared types
│   │
│   └── styles/
│       └── globals.css               # Tailwind imports + design system
│
├── public/
│   ├── logo.svg
│   ├── favicon.ico
│   └── og-image.png
│
├── tests/
│   ├── setup.ts                      # Vitest setup
│   ├── utils.tsx                     # Test utilities
│   └── mocks/
│       └── handlers.ts               # MSW handlers
│
├── .env.local
├── .env.example
├── next.config.ts
├── tailwind.config.ts
├── tsconfig.json
├── vitest.config.ts
└── package.json
```

---

## Phase 2: Core Configuration

### 2.1 Next.js Configuration

```typescript
// frontend/next.config.ts
import type { NextConfig } from 'next'

const nextConfig: NextConfig = {
  // API proxy to Laravel backend
  async rewrites() {
    return [
      {
        source: '/api/:path*',
        destination: `${process.env.LARAVEL_API_URL}/api/:path*`,
      },
    ]
  },

  // Image optimization for S3
  images: {
    remotePatterns: [
      {
        protocol: 'https',
        hostname: process.env.S3_BUCKET_HOST || 's3.amazonaws.com',
      },
    ],
  },

  // Strict mode for development
  reactStrictMode: true,

  // TypeScript strict checks
  typescript: {
    ignoreBuildErrors: false,
  },

  // ESLint during builds
  eslint: {
    ignoreDuringBuilds: false,
  },
}

export default nextConfig
```

### 2.2 TypeScript Configuration

```json
// frontend/tsconfig.json
{
  "compilerOptions": {
    "target": "ES2022",
    "lib": ["dom", "dom.iterable", "esnext"],
    "allowJs": true,
    "skipLibCheck": true,
    "strict": true,
    "strictNullChecks": true,
    "noImplicitAny": true,
    "noUnusedLocals": true,
    "noUnusedParameters": true,
    "noFallthroughCasesInSwitch": true,
    "noEmit": true,
    "esModuleInterop": true,
    "module": "esnext",
    "moduleResolution": "bundler",
    "resolveJsonModule": true,
    "isolatedModules": true,
    "jsx": "preserve",
    "incremental": true,
    "plugins": [
      {
        "name": "next"
      }
    ],
    "paths": {
      "@/*": ["./src/*"],
      "@/features/*": ["./src/features/*"],
      "@/components/*": ["./src/components/*"],
      "@/lib/*": ["./src/lib/*"],
      "@/hooks/*": ["./src/hooks/*"],
      "@/stores/*": ["./src/stores/*"],
      "@/types/*": ["./src/types/*"]
    }
  },
  "include": ["next-env.d.ts", "**/*.ts", "**/*.tsx", ".next/types/**/*.ts"],
  "exclude": ["node_modules"]
}
```

### 2.3 Tailwind CSS v4 Configuration

```css
/* frontend/src/styles/globals.css */
@import "tailwindcss";

/* ============================================
   CycleBite Design System
   From: brand-design-system.md
   ============================================ */

@theme {
  /* Primary - Fresh Green */
  --color-primary-50: oklch(0.97 0.02 145);
  --color-primary-100: oklch(0.94 0.04 145);
  --color-primary-200: oklch(0.88 0.08 145);
  --color-primary-300: oklch(0.80 0.12 145);
  --color-primary-400: oklch(0.70 0.15 145);
  --color-primary-500: oklch(0.60 0.16 145);
  --color-primary-600: oklch(0.50 0.14 145);
  --color-primary-700: oklch(0.42 0.12 145);
  --color-primary-800: oklch(0.35 0.10 145);
  --color-primary-900: oklch(0.28 0.08 145);
  --color-primary-950: oklch(0.18 0.06 145);

  /* Secondary - Warm Amber */
  --color-secondary-50: oklch(0.98 0.02 85);
  --color-secondary-100: oklch(0.95 0.05 85);
  --color-secondary-200: oklch(0.90 0.10 85);
  --color-secondary-300: oklch(0.83 0.14 85);
  --color-secondary-400: oklch(0.75 0.16 85);
  --color-secondary-500: oklch(0.68 0.15 85);
  --color-secondary-600: oklch(0.58 0.14 85);
  --color-secondary-700: oklch(0.48 0.12 85);
  --color-secondary-800: oklch(0.40 0.10 85);
  --color-secondary-900: oklch(0.32 0.08 85);
  --color-secondary-950: oklch(0.22 0.06 85);

  /* Neutrals - Cool Gray */
  --color-gray-50: oklch(0.98 0.005 260);
  --color-gray-100: oklch(0.96 0.008 260);
  --color-gray-200: oklch(0.92 0.010 260);
  --color-gray-300: oklch(0.87 0.012 260);
  --color-gray-400: oklch(0.70 0.015 260);
  --color-gray-500: oklch(0.55 0.015 260);
  --color-gray-600: oklch(0.45 0.015 260);
  --color-gray-700: oklch(0.37 0.015 260);
  --color-gray-800: oklch(0.27 0.012 260);
  --color-gray-900: oklch(0.20 0.010 260);
  --color-gray-950: oklch(0.13 0.008 260);

  /* Semantic Colors */
  --color-success-light: oklch(0.90 0.10 145);
  --color-success: oklch(0.60 0.16 145);
  --color-success-dark: oklch(0.40 0.12 145);

  --color-warning-light: oklch(0.92 0.12 85);
  --color-warning: oklch(0.75 0.15 85);
  --color-warning-dark: oklch(0.55 0.14 85);

  --color-error-light: oklch(0.90 0.08 25);
  --color-error: oklch(0.60 0.20 25);
  --color-error-dark: oklch(0.45 0.18 25);

  --color-info-light: oklch(0.92 0.06 240);
  --color-info: oklch(0.65 0.12 240);
  --color-info-dark: oklch(0.50 0.12 240);

  /* Dark Mode Surfaces */
  --color-surface-dark: oklch(0.16 0.008 260);
  --color-surface-dark-elevated: oklch(0.20 0.010 260);
  --color-surface-dark-overlay: oklch(0.24 0.012 260);

  /* Dark Mode Text */
  --color-text-dark-primary: oklch(0.95 0.005 260);
  --color-text-dark-secondary: oklch(0.75 0.010 260);
  --color-text-dark-muted: oklch(0.55 0.010 260);

  /* Typography */
  --font-sans: 'Inter', ui-sans-serif, system-ui, sans-serif;
  --font-mono: 'JetBrains Mono', ui-monospace, monospace;

  /* Animation */
  --duration-fast: 150ms;
  --duration-normal: 200ms;
  --duration-slow: 300ms;

  --ease-in-out: cubic-bezier(0.4, 0, 0.2, 1);
  --ease-out: cubic-bezier(0, 0, 0.2, 1);
  --ease-in: cubic-bezier(0.4, 0, 1, 1);
}

/* Base styles */
@layer base {
  html {
    @apply antialiased;
  }

  body {
    @apply bg-gray-50 text-gray-900;
    @apply dark:bg-surface-dark dark:text-text-dark-primary;
  }

  /* Focus ring utility */
  .focus-ring {
    @apply focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2;
  }
}
```

### 2.4 Environment Variables

```bash
# frontend/.env.example

# Laravel API
LARAVEL_API_URL=http://localhost:8000
NEXT_PUBLIC_APP_URL=http://localhost:3000

# WebSocket (Laravel Reverb)
NEXT_PUBLIC_REVERB_HOST=localhost
NEXT_PUBLIC_REVERB_PORT=8080
NEXT_PUBLIC_REVERB_SCHEME=http
NEXT_PUBLIC_REVERB_APP_KEY=your-reverb-key

# S3 (for images)
S3_BUCKET_HOST=your-bucket.s3.amazonaws.com

# Analytics (privacy-focused)
NEXT_PUBLIC_PLAUSIBLE_DOMAIN=cyclebite.com
```

---

## Phase 3: API Layer

### 3.1 API Client Setup

```typescript
// frontend/src/lib/api/client.ts
import { QueryClient } from '@tanstack/react-query'

export const queryClient = new QueryClient({
  defaultOptions: {
    queries: {
      staleTime: 5 * 60 * 1000, // 5 minutes
      gcTime: 10 * 60 * 1000, // 10 minutes (formerly cacheTime)
      retry: 1,
      refetchOnWindowFocus: false,
    },
    mutations: {
      retry: 0,
    },
  },
})

// Base fetch wrapper for JSON:API
export async function apiFetch<T>(
  url: string,
  options: RequestInit = {}
): Promise<T> {
  const response = await fetch(url, {
    ...options,
    headers: {
      'Content-Type': 'application/vnd.api+json',
      'Accept': 'application/vnd.api+json',
      ...options.headers,
    },
    credentials: 'include', // Send cookies for auth
  })

  if (!response.ok) {
    const error = await response.json()
    throw new ApiError(response.status, error)
  }

  return response.json()
}

// JSON:API response types
export interface JsonApiResponse<T> {
  data: T
  links?: {
    self: string
    first?: string
    last?: string
    prev?: string
    next?: string
  }
  meta?: {
    current_page?: number
    last_page?: number
    per_page?: number
    total?: number
  }
}

export interface JsonApiResource<TAttributes> {
  type: string
  id: string
  attributes: TAttributes
  relationships?: Record<string, {
    links: {
      related: string
    }
  }>
}

export interface JsonApiError {
  status: string
  source?: {
    pointer?: string
    parameter?: string
  }
  title: string
  detail: string
}

export class ApiError extends Error {
  constructor(
    public status: number,
    public body: { errors: JsonApiError[] }
  ) {
    super(body.errors[0]?.detail || 'API Error')
    this.name = 'ApiError'
  }

  get errors() {
    return this.body.errors
  }

  get isValidationError() {
    return this.status === 422
  }

  get isUnauthorized() {
    return this.status === 401
  }

  get isForbidden() {
    return this.status === 403
  }
}
```

### 3.2 Feature API Example (Catalog)

```typescript
// frontend/src/features/catalog/api/catalog.ts
import { apiFetch, type JsonApiResponse, type JsonApiResource } from '@/lib/api/client'
import type { Recipe, RecipeAttributes, Category, CategoryAttributes } from '../types'

const API_BASE = '/api/v1'

// Recipes
export const recipesApi = {
  list: async (params?: {
    page?: number
    search?: string
    category?: string
    fields?: string[]
  }): Promise<JsonApiResponse<JsonApiResource<RecipeAttributes>[]>> => {
    const searchParams = new URLSearchParams()
    if (params?.page) searchParams.set('page', String(params.page))
    if (params?.search) searchParams.set('filter[search]', params.search)
    if (params?.category) searchParams.set('filter[category]', params.category)
    if (params?.fields) searchParams.set('fields[recipes]', params.fields.join(','))

    return apiFetch(`${API_BASE}/recipes?${searchParams}`)
  },

  get: async (id: string): Promise<JsonApiResponse<JsonApiResource<RecipeAttributes>>> => {
    return apiFetch(`${API_BASE}/recipes/${id}`)
  },

  create: async (data: Partial<RecipeAttributes>): Promise<JsonApiResponse<JsonApiResource<RecipeAttributes>>> => {
    return apiFetch(`${API_BASE}/recipes`, {
      method: 'POST',
      body: JSON.stringify({ data: { type: 'recipes', attributes: data } }),
    })
  },

  update: async (id: string, data: Partial<RecipeAttributes>): Promise<JsonApiResponse<JsonApiResource<RecipeAttributes>>> => {
    return apiFetch(`${API_BASE}/recipes/${id}`, {
      method: 'PATCH',
      body: JSON.stringify({ data: { type: 'recipes', id, attributes: data } }),
    })
  },

  delete: async (id: string): Promise<void> => {
    await apiFetch(`${API_BASE}/recipes/${id}`, { method: 'DELETE' })
  },
}

// Categories
export const categoriesApi = {
  list: async (): Promise<JsonApiResponse<JsonApiResource<CategoryAttributes>[]>> => {
    return apiFetch(`${API_BASE}/categories`)
  },

  create: async (data: Partial<CategoryAttributes>): Promise<JsonApiResponse<JsonApiResource<CategoryAttributes>>> => {
    return apiFetch(`${API_BASE}/categories`, {
      method: 'POST',
      body: JSON.stringify({ data: { type: 'categories', attributes: data } }),
    })
  },
}
```

### 3.3 TanStack Query Hooks

```typescript
// frontend/src/features/catalog/hooks/useRecipes.ts
import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query'
import { recipesApi } from '../api/catalog'
import type { RecipeAttributes } from '../types'

export const recipeKeys = {
  all: ['recipes'] as const,
  lists: () => [...recipeKeys.all, 'list'] as const,
  list: (filters: Record<string, unknown>) => [...recipeKeys.lists(), filters] as const,
  details: () => [...recipeKeys.all, 'detail'] as const,
  detail: (id: string) => [...recipeKeys.details(), id] as const,
}

export function useRecipes(params?: {
  page?: number
  search?: string
  category?: string
}) {
  return useQuery({
    queryKey: recipeKeys.list(params ?? {}),
    queryFn: () => recipesApi.list(params),
  })
}

export function useRecipe(id: string) {
  return useQuery({
    queryKey: recipeKeys.detail(id),
    queryFn: () => recipesApi.get(id),
    enabled: !!id,
  })
}

export function useCreateRecipe() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (data: Partial<RecipeAttributes>) => recipesApi.create(data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: recipeKeys.lists() })
    },
  })
}

export function useUpdateRecipe() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({ id, data }: { id: string; data: Partial<RecipeAttributes> }) =>
      recipesApi.update(id, data),
    onSuccess: (_, { id }) => {
      queryClient.invalidateQueries({ queryKey: recipeKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: recipeKeys.lists() })
    },
  })
}

export function useDeleteRecipe() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (id: string) => recipesApi.delete(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: recipeKeys.lists() })
    },
  })
}
```

---

## Phase 4: Authentication

### 4.1 Server-Side Session

```typescript
// frontend/src/lib/auth/session.ts
import { cookies } from 'next/headers'
import { redirect } from 'next/navigation'

export interface User {
  id: string
  email: string
  name: string
  role: 'admin' | 'menu_manager' | 'sales_manager' | 'kitchen_staff'
  tenantId: string
}

export interface Session {
  user: User | null
  isAuthenticated: boolean
}

export async function getSession(): Promise<Session> {
  const cookieStore = await cookies()
  const token = cookieStore.get('sanctum_token')

  if (!token) {
    return { user: null, isAuthenticated: false }
  }

  try {
    const response = await fetch(`${process.env.LARAVEL_API_URL}/api/v1/auth/me`, {
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/vnd.api+json',
      },
      cache: 'no-store',
    })

    if (!response.ok) {
      return { user: null, isAuthenticated: false }
    }

    const data = await response.json()
    return {
      user: {
        id: data.data.id,
        email: data.data.attributes.email,
        name: data.data.attributes.name,
        role: data.data.attributes.role,
        tenantId: data.data.attributes.tenant_id,
      },
      isAuthenticated: true,
    }
  } catch {
    return { user: null, isAuthenticated: false }
  }
}

export async function requireAuth() {
  const session = await getSession()
  if (!session.isAuthenticated) {
    redirect('/login')
  }
  return session
}

export async function requireRole(roles: User['role'][]) {
  const session = await requireAuth()
  if (!roles.includes(session.user!.role)) {
    redirect('/dashboard')
  }
  return session
}
```

### 4.2 Auth Middleware

```typescript
// frontend/src/middleware.ts
import { NextResponse } from 'next/server'
import type { NextRequest } from 'next/server'

const publicPaths = [
  '/',
  '/features',
  '/pricing',
  '/about',
  '/contact',
  '/docs',
  '/changelog',
  '/privacy',
  '/terms',
  '/login',
  '/register',
  '/forgot-password',
]

const authPaths = ['/login', '/register', '/forgot-password']

export function middleware(request: NextRequest) {
  const { pathname } = request.nextUrl
  const token = request.cookies.get('sanctum_token')

  // Check if path is public
  const isPublicPath = publicPaths.some(
    path => pathname === path || pathname.startsWith('/docs/')
  )

  // Check if path is auth page
  const isAuthPath = authPaths.some(path => pathname.startsWith(path))

  // Redirect authenticated users away from auth pages
  if (token && isAuthPath) {
    return NextResponse.redirect(new URL('/dashboard', request.url))
  }

  // Redirect unauthenticated users to login for protected pages
  if (!token && !isPublicPath && !isAuthPath && !pathname.startsWith('/api')) {
    const loginUrl = new URL('/login', request.url)
    loginUrl.searchParams.set('redirect', pathname)
    return NextResponse.redirect(loginUrl)
  }

  return NextResponse.next()
}

export const config = {
  matcher: [
    /*
     * Match all request paths except for the ones starting with:
     * - _next/static (static files)
     * - _next/image (image optimization files)
     * - favicon.ico (favicon file)
     * - public folder
     */
    '/((?!_next/static|_next/image|favicon.ico|.*\\.(?:svg|png|jpg|jpeg|gif|webp)$).*)',
  ],
}
```

### 4.3 Login Page Server Action

```typescript
// frontend/src/app/(auth)/login/actions.ts
'use server'

import { cookies } from 'next/headers'
import { redirect } from 'next/navigation'
import { z } from 'zod'

const loginSchema = z.object({
  email: z.string().email('Invalid email address'),
  password: z.string().min(8, 'Password must be at least 8 characters'),
})

export async function login(
  prevState: { error?: string } | undefined,
  formData: FormData
) {
  const validatedFields = loginSchema.safeParse({
    email: formData.get('email'),
    password: formData.get('password'),
  })

  if (!validatedFields.success) {
    return { error: validatedFields.error.errors[0].message }
  }

  try {
    const response = await fetch(`${process.env.LARAVEL_API_URL}/api/v1/auth/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/vnd.api+json',
        Accept: 'application/vnd.api+json',
      },
      body: JSON.stringify({
        data: {
          type: 'auth',
          attributes: validatedFields.data,
        },
      }),
    })

    if (!response.ok) {
      const error = await response.json()
      return { error: error.errors?.[0]?.detail || 'Invalid credentials' }
    }

    const data = await response.json()
    const token = data.data.attributes.token

    // Set HTTP-only cookie (15 min expiry, refreshed on activity)
    const cookieStore = await cookies()
    cookieStore.set('sanctum_token', token, {
      httpOnly: true,
      secure: process.env.NODE_ENV === 'production',
      sameSite: 'lax',
      maxAge: 15 * 60, // 15 minutes
      path: '/',
    })
  } catch {
    return { error: 'An unexpected error occurred' }
  }

  const redirectUrl = formData.get('redirect') as string | null
  redirect(redirectUrl || '/dashboard')
}
```

---

## Phase 5: UI Components

### 5.1 Button Component

```typescript
// frontend/src/components/ui/Button.tsx
import { forwardRef } from 'react'
import { cn } from '@/lib/utils/cn'

export interface ButtonProps extends React.ButtonHTMLAttributes<HTMLButtonElement> {
  variant?: 'primary' | 'secondary' | 'danger' | 'ghost'
  size?: 'sm' | 'md' | 'lg'
  loading?: boolean
}

export const Button = forwardRef<HTMLButtonElement, ButtonProps>(
  ({ className, variant = 'primary', size = 'md', loading, disabled, children, ...props }, ref) => {
    const baseStyles = 'inline-flex items-center justify-center rounded-md font-medium transition-colors focus-ring disabled:opacity-50 disabled:pointer-events-none'

    const variants = {
      primary: 'bg-primary-600 hover:bg-primary-700 text-white dark:bg-primary-500 dark:hover:bg-primary-400',
      secondary: 'bg-white hover:bg-gray-50 text-gray-700 border border-gray-300 dark:bg-gray-800 dark:hover:bg-gray-700 dark:text-gray-200 dark:border-gray-600',
      danger: 'bg-error hover:bg-error-dark text-white',
      ghost: 'hover:bg-gray-100 text-gray-700 dark:hover:bg-gray-800 dark:text-gray-200',
    }

    const sizes = {
      sm: 'px-3 py-1.5 text-xs',
      md: 'px-4 py-2 text-sm',
      lg: 'px-6 py-3 text-base',
    }

    return (
      <button
        ref={ref}
        className={cn(baseStyles, variants[variant], sizes[size], className)}
        disabled={disabled || loading}
        {...props}
      >
        {loading && (
          <svg
            className="mr-2 h-4 w-4 animate-spin"
            xmlns="http://www.w3.org/2000/svg"
            fill="none"
            viewBox="0 0 24 24"
          >
            <circle
              className="opacity-25"
              cx="12"
              cy="12"
              r="10"
              stroke="currentColor"
              strokeWidth="4"
            />
            <path
              className="opacity-75"
              fill="currentColor"
              d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"
            />
          </svg>
        )}
        {children}
      </button>
    )
  }
)

Button.displayName = 'Button'
```

### 5.2 Modal Component (with Headless UI)

```typescript
// frontend/src/components/ui/Modal.tsx
'use client'

import { Fragment } from 'react'
import { Dialog, DialogPanel, DialogTitle, Transition, TransitionChild } from '@headlessui/react'
import { XMarkIcon } from '@heroicons/react/24/outline'
import { cn } from '@/lib/utils/cn'

export interface ModalProps {
  open: boolean
  onClose: () => void
  title?: string
  description?: string
  children: React.ReactNode
  size?: 'sm' | 'md' | 'lg' | 'xl'
}

export function Modal({ open, onClose, title, description, children, size = 'md' }: ModalProps) {
  const sizes = {
    sm: 'max-w-sm',
    md: 'max-w-md',
    lg: 'max-w-lg',
    xl: 'max-w-xl',
  }

  return (
    <Transition show={open} as={Fragment}>
      <Dialog onClose={onClose} className="relative z-50">
        {/* Backdrop */}
        <TransitionChild
          as={Fragment}
          enter="ease-out duration-normal"
          enterFrom="opacity-0"
          enterTo="opacity-100"
          leave="ease-in duration-normal"
          leaveFrom="opacity-100"
          leaveTo="opacity-0"
        >
          <div className="fixed inset-0 bg-black/50" aria-hidden="true" />
        </TransitionChild>

        {/* Modal */}
        <div className="fixed inset-0 overflow-y-auto">
          <div className="flex min-h-full items-center justify-center p-4">
            <TransitionChild
              as={Fragment}
              enter="ease-out duration-slow"
              enterFrom="opacity-0 scale-95"
              enterTo="opacity-100 scale-100"
              leave="ease-in duration-normal"
              leaveFrom="opacity-100 scale-100"
              leaveTo="opacity-0 scale-95"
            >
              <DialogPanel
                className={cn(
                  'relative bg-white rounded-xl shadow-xl w-full dark:bg-gray-800',
                  sizes[size]
                )}
              >
                {/* Header */}
                {title && (
                  <div className="px-6 py-4 border-b border-gray-200 dark:border-gray-700">
                    <div className="flex items-center justify-between">
                      <DialogTitle className="text-lg font-semibold text-gray-900 dark:text-white">
                        {title}
                      </DialogTitle>
                      <button
                        onClick={onClose}
                        className="text-gray-400 hover:text-gray-500 focus-ring rounded-md"
                      >
                        <XMarkIcon className="h-5 w-5" />
                      </button>
                    </div>
                    {description && (
                      <p className="mt-1 text-sm text-gray-500 dark:text-gray-400">
                        {description}
                      </p>
                    )}
                  </div>
                )}

                {/* Content */}
                <div className="px-6 py-4">{children}</div>
              </DialogPanel>
            </TransitionChild>
          </div>
        </div>
      </Dialog>
    </Transition>
  )
}
```

### 5.3 Form Field Component

```typescript
// frontend/src/components/forms/FormField.tsx
'use client'

import { forwardRef } from 'react'
import { useFormContext } from 'react-hook-form'
import { cn } from '@/lib/utils/cn'

export interface FormFieldProps extends React.InputHTMLAttributes<HTMLInputElement> {
  name: string
  label: string
  description?: string
}

export const FormField = forwardRef<HTMLInputElement, FormFieldProps>(
  ({ name, label, description, className, ...props }, ref) => {
    const {
      register,
      formState: { errors },
    } = useFormContext()

    const error = errors[name]

    return (
      <div className="space-y-1">
        <label
          htmlFor={name}
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          {label}
        </label>

        {description && (
          <p className="text-sm text-gray-500 dark:text-gray-400">{description}</p>
        )}

        <input
          id={name}
          {...register(name)}
          ref={ref}
          className={cn(
            'w-full px-3 py-2 border rounded-md shadow-sm placeholder-gray-400',
            'focus:outline-none focus:ring-1 focus:ring-primary-500 focus:border-primary-500',
            'dark:bg-gray-800 dark:border-gray-600 dark:text-white dark:placeholder-gray-500',
            error && 'border-error focus:ring-error focus:border-error',
            !error && 'border-gray-300',
            className
          )}
          aria-invalid={!!error}
          aria-describedby={error ? `${name}-error` : undefined}
          {...props}
        />

        {error && (
          <p id={`${name}-error`} className="text-sm text-error">
            {error.message as string}
          </p>
        )}
      </div>
    )
  }
)

FormField.displayName = 'FormField'
```

---

## Phase 6: Zustand Stores

### 6.1 UI Store

```typescript
// frontend/src/stores/ui.ts
import { create } from 'zustand'

interface UIState {
  // Sidebar
  sidebarOpen: boolean
  toggleSidebar: () => void
  setSidebarOpen: (open: boolean) => void

  // Modals
  activeModal: string | null
  modalData: Record<string, unknown> | null
  openModal: (id: string, data?: Record<string, unknown>) => void
  closeModal: () => void

  // Theme
  theme: 'light' | 'dark' | 'system'
  setTheme: (theme: 'light' | 'dark' | 'system') => void
}

export const useUIStore = create<UIState>((set) => ({
  // Sidebar
  sidebarOpen: false,
  toggleSidebar: () => set((state) => ({ sidebarOpen: !state.sidebarOpen })),
  setSidebarOpen: (open) => set({ sidebarOpen: open }),

  // Modals
  activeModal: null,
  modalData: null,
  openModal: (id, data = null) => set({ activeModal: id, modalData: data }),
  closeModal: () => set({ activeModal: null, modalData: null }),

  // Theme
  theme: 'system',
  setTheme: (theme) => set({ theme }),
}))
```

### 6.2 Notifications Store

```typescript
// frontend/src/stores/notifications.ts
import { create } from 'zustand'

export interface Notification {
  id: string
  type: 'success' | 'error' | 'warning' | 'info'
  title: string
  message?: string
  duration?: number
}

interface NotificationsState {
  notifications: Notification[]
  addNotification: (notification: Omit<Notification, 'id'>) => void
  removeNotification: (id: string) => void
}

export const useNotificationsStore = create<NotificationsState>((set) => ({
  notifications: [],

  addNotification: (notification) => {
    const id = Math.random().toString(36).substring(7)
    const duration = notification.duration ?? 5000

    set((state) => ({
      notifications: [...state.notifications, { ...notification, id }],
    }))

    if (duration > 0) {
      setTimeout(() => {
        set((state) => ({
          notifications: state.notifications.filter((n) => n.id !== id),
        }))
      }, duration)
    }
  },

  removeNotification: (id) =>
    set((state) => ({
      notifications: state.notifications.filter((n) => n.id !== id),
    })),
}))

// Convenience functions
export const toast = {
  success: (title: string, message?: string) =>
    useNotificationsStore.getState().addNotification({ type: 'success', title, message }),
  error: (title: string, message?: string) =>
    useNotificationsStore.getState().addNotification({ type: 'error', title, message }),
  warning: (title: string, message?: string) =>
    useNotificationsStore.getState().addNotification({ type: 'warning', title, message }),
  info: (title: string, message?: string) =>
    useNotificationsStore.getState().addNotification({ type: 'info', title, message }),
}
```

---

## Phase 7: Laravel Echo Integration

### 7.1 Echo Setup

```typescript
// frontend/src/lib/realtime/echo.ts
import Echo from 'laravel-echo'
import Pusher from 'pusher-js'

declare global {
  interface Window {
    Pusher: typeof Pusher
    Echo: Echo
  }
}

export function initializeEcho(token: string) {
  if (typeof window === 'undefined') return null

  window.Pusher = Pusher

  const echo = new Echo({
    broadcaster: 'reverb',
    key: process.env.NEXT_PUBLIC_REVERB_APP_KEY,
    wsHost: process.env.NEXT_PUBLIC_REVERB_HOST,
    wsPort: Number(process.env.NEXT_PUBLIC_REVERB_PORT),
    wssPort: Number(process.env.NEXT_PUBLIC_REVERB_PORT),
    forceTLS: process.env.NEXT_PUBLIC_REVERB_SCHEME === 'https',
    enabledTransports: ['ws', 'wss'],
    authEndpoint: '/api/broadcasting/auth',
    auth: {
      headers: {
        Authorization: `Bearer ${token}`,
      },
    },
  })

  window.Echo = echo
  return echo
}

export function getEcho(): Echo | null {
  if (typeof window === 'undefined') return null
  return window.Echo ?? null
}
```

### 7.2 Echo Provider

```typescript
// frontend/src/providers/EchoProvider.tsx
'use client'

import { createContext, useContext, useEffect, useState, type ReactNode } from 'react'
import type Echo from 'laravel-echo'
import { initializeEcho, getEcho } from '@/lib/realtime/echo'

interface EchoContextValue {
  echo: Echo | null
  connected: boolean
}

const EchoContext = createContext<EchoContextValue>({
  echo: null,
  connected: false,
})

export function EchoProvider({
  children,
  token,
}: {
  children: ReactNode
  token: string | null
}) {
  const [echo, setEcho] = useState<Echo | null>(null)
  const [connected, setConnected] = useState(false)

  useEffect(() => {
    if (!token) return

    const echoInstance = initializeEcho(token)
    if (!echoInstance) return

    setEcho(echoInstance)

    // Connection status tracking
    echoInstance.connector.pusher.connection.bind('connected', () => {
      setConnected(true)
    })

    echoInstance.connector.pusher.connection.bind('disconnected', () => {
      setConnected(false)
    })

    return () => {
      echoInstance.disconnect()
    }
  }, [token])

  return (
    <EchoContext.Provider value={{ echo, connected }}>
      {children}
    </EchoContext.Provider>
  )
}

export function useEcho() {
  return useContext(EchoContext)
}
```

### 7.3 Real-time Hooks

```typescript
// frontend/src/lib/realtime/hooks.ts
import { useEffect, useCallback } from 'react'
import { useEcho } from '@/providers/EchoProvider'
import { useQueryClient } from '@tanstack/react-query'

// Hook for subscribing to private channels
export function usePrivateChannel<T>(
  channelName: string,
  event: string,
  callback: (data: T) => void
) {
  const { echo } = useEcho()

  useEffect(() => {
    if (!echo) return

    const channel = echo.private(channelName)
    channel.listen(event, callback)

    return () => {
      channel.stopListening(event)
    }
  }, [echo, channelName, event, callback])
}

// Hook for kitchen display real-time updates
export function useKitchenDisplayUpdates(tenantId: string) {
  const queryClient = useQueryClient()

  const handleOrderUpdate = useCallback(
    (data: { orderId: string; status: string }) => {
      // Invalidate kitchen display query to refetch
      queryClient.invalidateQueries({ queryKey: ['kitchen-display'] })

      // Optionally update cache directly for instant feedback
      queryClient.setQueryData(['orders', data.orderId], (old: unknown) => {
        if (!old) return old
        // Update order status in cache
        return { ...old, status: data.status }
      })
    },
    [queryClient]
  )

  usePrivateChannel(
    `tenant.${tenantId}`,
    '.order.status.changed',
    handleOrderUpdate
  )
}

// Hook for approval queue updates
export function useApprovalQueueUpdates(tenantId: string) {
  const queryClient = useQueryClient()

  const handleMenuUpdate = useCallback(
    (data: { menuId: string; status: string }) => {
      queryClient.invalidateQueries({ queryKey: ['approval-queue'] })
    },
    [queryClient]
  )

  usePrivateChannel(
    `tenant.${tenantId}`,
    '.menu.status.changed',
    handleMenuUpdate
  )
}

// Hook for in-app notifications
export function useNotificationChannel(userId: string) {
  const handleNotification = useCallback((data: {
    title: string
    message: string
    type: 'info' | 'success' | 'warning' | 'error'
  }) => {
    // Use toast notification store
    const { addNotification } = useNotificationsStore.getState()
    addNotification({
      type: data.type,
      title: data.title,
      message: data.message,
    })
  }, [])

  usePrivateChannel(
    `user.${userId}`,
    '.notification',
    handleNotification
  )
}
```

---

## Phase 8: Testing Setup

### 8.1 Vitest Configuration

```typescript
// frontend/vitest.config.ts
import { defineConfig } from 'vitest/config'
import react from '@vitejs/plugin-react'
import path from 'path'

export default defineConfig({
  plugins: [react()],
  test: {
    environment: 'jsdom',
    setupFiles: ['./tests/setup.ts'],
    globals: true,
    include: ['**/*.{test,spec}.{ts,tsx}'],
    coverage: {
      provider: 'v8',
      reporter: ['text', 'json', 'html'],
      exclude: [
        'node_modules/',
        '.next/',
        '**/*.d.ts',
        '**/*.config.*',
        '**/types/*',
      ],
    },
  },
  resolve: {
    alias: {
      '@': path.resolve(__dirname, './src'),
    },
  },
})
```

### 8.2 Test Setup

```typescript
// frontend/tests/setup.ts
import '@testing-library/jest-dom/vitest'
import { cleanup } from '@testing-library/react'
import { afterEach, beforeAll, afterAll } from 'vitest'
import { setupServer } from 'msw/node'
import { handlers } from './mocks/handlers'

// MSW server for mocking API calls
export const server = setupServer(...handlers)

beforeAll(() => server.listen({ onUnhandledRequest: 'error' }))
afterAll(() => server.close())
afterEach(() => {
  cleanup()
  server.resetHandlers()
})

// Mock window.matchMedia
Object.defineProperty(window, 'matchMedia', {
  writable: true,
  value: vi.fn().mockImplementation((query) => ({
    matches: false,
    media: query,
    onchange: null,
    addListener: vi.fn(),
    removeListener: vi.fn(),
    addEventListener: vi.fn(),
    removeEventListener: vi.fn(),
    dispatchEvent: vi.fn(),
  })),
})
```

### 8.3 Test Utilities

```typescript
// frontend/tests/utils.tsx
import { ReactElement, ReactNode } from 'react'
import { render, type RenderOptions } from '@testing-library/react'
import { QueryClient, QueryClientProvider } from '@tanstack/react-query'

interface AllProvidersProps {
  children: ReactNode
}

function createTestQueryClient() {
  return new QueryClient({
    defaultOptions: {
      queries: {
        retry: false,
        gcTime: 0,
      },
    },
  })
}

function AllProviders({ children }: AllProvidersProps) {
  const queryClient = createTestQueryClient()

  return (
    <QueryClientProvider client={queryClient}>
      {children}
    </QueryClientProvider>
  )
}

function customRender(
  ui: ReactElement,
  options?: Omit<RenderOptions, 'wrapper'>
) {
  return render(ui, { wrapper: AllProviders, ...options })
}

// Re-export everything
export * from '@testing-library/react'
export { customRender as render }
```

### 8.4 Example Test

```typescript
// frontend/src/features/catalog/components/RecipeCard.test.tsx
import { describe, it, expect } from 'vitest'
import { render, screen } from '../../../../tests/utils'
import { RecipeCard } from './RecipeCard'

describe('RecipeCard', () => {
  const mockRecipe = {
    id: '123',
    name: 'Caesar Salad',
    description: 'Fresh romaine with parmesan',
    category: 'Appetizers',
    basePrice: 1200,
    imageUrl: '/images/caesar.jpg',
  }

  it('renders recipe name and description', () => {
    render(<RecipeCard recipe={mockRecipe} />)

    expect(screen.getByText('Caesar Salad')).toBeInTheDocument()
    expect(screen.getByText('Fresh romaine with parmesan')).toBeInTheDocument()
  })

  it('formats price correctly', () => {
    render(<RecipeCard recipe={mockRecipe} />)

    expect(screen.getByText('$12.00')).toBeInTheDocument()
  })

  it('displays category badge', () => {
    render(<RecipeCard recipe={mockRecipe} />)

    expect(screen.getByText('Appetizers')).toBeInTheDocument()
  })
})
```

---

## Phase 9: Development Workflow

### 9.1 Package.json Scripts

```json
{
  "scripts": {
    "dev": "next dev",
    "build": "next build",
    "start": "next start",
    "lint": "next lint",
    "lint:fix": "next lint --fix",
    "type-check": "tsc --noEmit",
    "test": "vitest",
    "test:ui": "vitest --ui",
    "test:coverage": "vitest run --coverage",
    "format": "prettier --write .",
    "format:check": "prettier --check ."
  }
}
```

### 9.2 Root Package Scripts (for monorepo)

Add to root `package.json`:

```json
{
  "scripts": {
    "frontend:dev": "cd frontend && npm run dev",
    "frontend:build": "cd frontend && npm run build",
    "frontend:test": "cd frontend && npm run test",
    "dev": "concurrently \"php artisan serve\" \"cd frontend && npm run dev\"",
    "test:all": "php artisan test && cd frontend && npm run test"
  }
}
```

### 9.3 Environment Setup

Create `frontend/.env.local`:

```bash
# Laravel API (local development)
LARAVEL_API_URL=http://localhost:8000
NEXT_PUBLIC_APP_URL=http://localhost:3000

# WebSocket (Laravel Reverb)
NEXT_PUBLIC_REVERB_HOST=localhost
NEXT_PUBLIC_REVERB_PORT=8080
NEXT_PUBLIC_REVERB_SCHEME=http
NEXT_PUBLIC_REVERB_APP_KEY=your-local-reverb-key
```

---

## Implementation Checklist

### Phase 1: Project Initialization
- [ ] Create Next.js project in `/frontend`
- [ ] Configure TypeScript strict mode
- [ ] Set up path aliases
- [ ] Create directory structure

### Phase 2: Core Configuration
- [ ] Configure Next.js rewrites for API proxy
- [ ] Set up Tailwind CSS v4 with design system
- [ ] Configure environment variables
- [ ] Set up ESLint and Prettier

### Phase 3: API Layer
- [ ] Create API client with JSON:API support
- [ ] Implement error handling
- [ ] Set up TanStack Query provider
- [ ] Create first feature API (catalog)

### Phase 4: Authentication
- [ ] Implement server-side session
- [ ] Create auth middleware
- [ ] Build login page with server action
- [ ] Set up protected routes

### Phase 5: UI Components
- [ ] Install Headless UI and Heroicons
- [ ] Build Button component
- [ ] Build Modal component
- [ ] Build form components
- [ ] Build layout components (AppShell, Sidebar)

### Phase 6: State Management
- [ ] Set up Zustand stores
- [ ] Create UI store
- [ ] Create notifications store
- [ ] Wire up toast system

### Phase 7: Real-time Features
- [ ] Install Laravel Echo
- [ ] Create Echo provider
- [ ] Build real-time hooks
- [ ] Test kitchen display updates

### Phase 8: Testing
- [ ] Configure Vitest
- [ ] Set up MSW for API mocking
- [ ] Create test utilities
- [ ] Write first component tests

### Phase 9: Development Workflow
- [ ] Configure development scripts
- [ ] Set up concurrent development
- [ ] Create environment templates
- [ ] Document workflow

---

## Dependencies

### Production Dependencies

```bash
npm install @tanstack/react-query zustand react-hook-form zod @hookform/resolvers @headlessui/react @heroicons/react laravel-echo pusher-js
```

### Development Dependencies

```bash
npm install -D vitest @testing-library/react @testing-library/jest-dom jsdom msw @vitejs/plugin-react prettier eslint-config-prettier
```

---

*Document Version: 1.0*
*Last Updated: 2026-01-04*
