# CycleBite Marketing Website Implementation Plan

This document provides a step-by-step implementation plan for the CycleBite marketing website, building on the existing frontend infrastructure.

---

## Overview

The marketing website serves as the primary conversion vehicle at `cyclebite.com`. It targets food service professionals frustrated with spreadsheet-based menu management.

**Goal:** Convert visitors into trial signups with a pain-focused, SEO-optimized, high-performance marketing site.

---

## Pre-Implementation Checklist

Before starting, ensure:

- [x] Next.js frontend exists (`/frontend`)
- [x] Tailwind CSS v4 configured with design system
- [x] Base UI components built (Button, Card, Badge, Modal)
- [x] Layout components exist (Header, Footer)
- [ ] Marketing-specific layouts needed
- [ ] SEO infrastructure needed
- [ ] Analytics integration needed

---

## Phase 1: Marketing Layout & Navigation

### 1.1 Create Marketing Route Group Structure

```
frontend/src/app/(marketing)/
├── layout.tsx                 # Marketing layout with nav/footer
├── page.tsx                   # Homepage
├── features/
│   └── page.tsx
├── pricing/
│   └── page.tsx
├── about/
│   └── page.tsx
├── contact/
│   └── page.tsx
├── docs/
│   ├── layout.tsx             # Docs sidebar layout
│   ├── page.tsx               # Docs index
│   └── [slug]/
│       └── page.tsx
├── changelog/
│   └── page.tsx
├── privacy/
│   └── page.tsx
└── terms/
    └── page.tsx
```

### 1.2 Marketing Layout Component

```typescript
// frontend/src/app/(marketing)/layout.tsx
import { MarketingHeader } from '@/components/marketing/MarketingHeader'
import { MarketingFooter } from '@/components/marketing/MarketingFooter'

export default function MarketingLayout({
  children,
}: {
  children: React.ReactNode
}) {
  return (
    <div className="min-h-screen flex flex-col bg-white dark:bg-surface-dark">
      <MarketingHeader />
      <main className="flex-1">{children}</main>
      <MarketingFooter />
    </div>
  )
}
```

### 1.3 Marketing Header Component

```typescript
// frontend/src/components/marketing/MarketingHeader.tsx
'use client'

import { useState } from 'react'
import Link from 'next/link'
import { usePathname } from 'next/navigation'
import { Bars3Icon, XMarkIcon } from '@heroicons/react/24/outline'
import { Button } from '@/components/ui'
import { cn } from '@/lib/utils/cn'

const navigation = [
  { name: 'Features', href: '/features' },
  { name: 'Pricing', href: '/pricing' },
  { name: 'Docs', href: '/docs' },
]

export function MarketingHeader() {
  const [mobileMenuOpen, setMobileMenuOpen] = useState(false)
  const pathname = usePathname()

  return (
    <header className="sticky top-0 z-50 w-full border-b border-gray-200 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/60 dark:border-gray-800 dark:bg-surface-dark/95">
      <nav className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
        <div className="flex h-16 items-center justify-between">
          {/* Logo */}
          <Link href="/" className="flex items-center gap-2">
            <Logo className="h-8 w-auto" />
            <span className="text-xl font-semibold text-gray-900 dark:text-white">
              CycleBite
            </span>
          </Link>

          {/* Desktop Navigation */}
          <div className="hidden md:flex md:items-center md:gap-8">
            {navigation.map((item) => (
              <Link
                key={item.name}
                href={item.href}
                className={cn(
                  'text-sm font-medium transition-colors',
                  pathname === item.href
                    ? 'text-primary-600 dark:text-primary-400'
                    : 'text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white'
                )}
              >
                {item.name}
              </Link>
            ))}
          </div>

          {/* CTAs */}
          <div className="hidden md:flex md:items-center md:gap-4">
            <Link
              href="https://app.cyclebite.com/login"
              className="text-sm font-medium text-gray-600 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white"
            >
              Login
            </Link>
            <Button asChild>
              <Link href="/register">Start Free Trial</Link>
            </Button>
          </div>

          {/* Mobile menu button */}
          <button
            type="button"
            className="md:hidden rounded-md p-2 text-gray-600 hover:bg-gray-100 dark:text-gray-300 dark:hover:bg-gray-800"
            onClick={() => setMobileMenuOpen(!mobileMenuOpen)}
          >
            {mobileMenuOpen ? (
              <XMarkIcon className="h-6 w-6" />
            ) : (
              <Bars3Icon className="h-6 w-6" />
            )}
          </button>
        </div>

        {/* Mobile menu */}
        {mobileMenuOpen && (
          <div className="md:hidden py-4 space-y-4">
            {navigation.map((item) => (
              <Link
                key={item.name}
                href={item.href}
                className="block text-base font-medium text-gray-600 hover:text-gray-900 dark:text-gray-300"
                onClick={() => setMobileMenuOpen(false)}
              >
                {item.name}
              </Link>
            ))}
            <div className="pt-4 space-y-3 border-t border-gray-200 dark:border-gray-700">
              <Link
                href="https://app.cyclebite.com/login"
                className="block text-base font-medium text-gray-600"
              >
                Login
              </Link>
              <Button className="w-full" asChild>
                <Link href="/register">Start Free Trial</Link>
              </Button>
            </div>
          </div>
        )}
      </nav>
    </header>
  )
}
```

### 1.4 Marketing Footer Component

```typescript
// frontend/src/components/marketing/MarketingFooter.tsx
import Link from 'next/link'

export function MarketingFooter() {
  return (
    <footer className="border-t border-gray-200 bg-gray-50 dark:border-gray-800 dark:bg-gray-900">
      <div className="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <div className="flex flex-col items-center justify-between gap-4 sm:flex-row">
          <div className="flex items-center gap-2">
            <Logo className="h-6 w-auto" />
            <span className="text-sm text-gray-500 dark:text-gray-400">
              &copy; 2026 CycleBite. All rights reserved.
            </span>
          </div>
          <div className="flex items-center gap-6">
            <Link
              href="/privacy"
              className="text-sm text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
            >
              Privacy
            </Link>
            <Link
              href="/terms"
              className="text-sm text-gray-500 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white"
            >
              Terms
            </Link>
          </div>
        </div>
      </div>
    </footer>
  )
}
```

### 1.5 Tasks

- [ ] Create `frontend/src/app/(marketing)/` route group
- [ ] Create `MarketingHeader` component
- [ ] Create `MarketingFooter` component
- [ ] Create marketing layout with header/footer
- [ ] Add Logo component (SVG)
- [ ] Test responsive navigation

---

## Phase 2: Homepage Implementation

### 2.1 Homepage Structure

```typescript
// frontend/src/app/(marketing)/page.tsx
import { Metadata } from 'next'
import { HeroSection } from '@/components/marketing/HeroSection'
import { SocialProofSection } from '@/components/marketing/SocialProofSection'
import { FeatureOverviewSection } from '@/components/marketing/FeatureOverviewSection'
import { FinalCTASection } from '@/components/marketing/FinalCTASection'

export const metadata: Metadata = {
  title: 'CycleBite - Stop Wrestling with Spreadsheet Menus',
  description:
    'CycleBite helps food service teams plan cycle menus, manage customers, and streamline ordering. Save 5+ hours per week. Start your free trial today.',
  openGraph: {
    title: 'CycleBite - Stop Wrestling with Spreadsheet Menus',
    description: 'Cycle menu management made simple for food service teams.',
    images: ['/og-image.png'],
  },
}

export default function HomePage() {
  return (
    <>
      <HeroSection />
      <SocialProofSection />
      <FeatureOverviewSection />
      <FinalCTASection />
    </>
  )
}
```

### 2.2 Hero Section

```typescript
// frontend/src/components/marketing/HeroSection.tsx
import Link from 'next/link'
import Image from 'next/image'
import { Button } from '@/components/ui'

export function HeroSection() {
  return (
    <section className="relative overflow-hidden bg-white dark:bg-surface-dark">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 sm:py-24 lg:px-8 lg:py-32">
        <div className="grid gap-12 lg:grid-cols-2 lg:gap-16 items-center">
          {/* Content */}
          <div className="max-w-xl">
            <h1 className="text-4xl font-bold tracking-tight text-gray-900 sm:text-5xl lg:text-6xl dark:text-white">
              Stop wrestling with{' '}
              <span className="text-primary-600 dark:text-primary-400">
                spreadsheet menus
              </span>
            </h1>
            <p className="mt-6 text-lg text-gray-600 dark:text-gray-300">
              CycleBite gives food service teams a single place to build cycle menus,
              manage customers, and handle orders. Spend less time on spreadsheets,
              more time on great food.
            </p>
            <div className="mt-8 flex flex-col gap-4 sm:flex-row">
              <Button size="lg" asChild>
                <Link href="/register">Start Free Trial</Link>
              </Button>
              <Button size="lg" variant="secondary" asChild>
                <Link href="/features">See How It Works</Link>
              </Button>
            </div>
            <p className="mt-4 text-sm text-gray-500 dark:text-gray-400">
              30-day free trial. Full access. No credit card required.
            </p>
          </div>

          {/* Product Screenshot */}
          <div className="relative">
            <div className="relative rounded-xl shadow-2xl overflow-hidden border border-gray-200 dark:border-gray-700">
              <Image
                src="/images/product-screenshot.png"
                alt="CycleBite menu builder interface"
                width={1200}
                height={800}
                className="w-full"
                priority
              />
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
```

### 2.3 Social Proof Section (Metrics)

```typescript
// frontend/src/components/marketing/SocialProofSection.tsx
const metrics = [
  {
    value: '5+',
    label: 'Hours saved per week',
    description: 'on menu planning',
  },
  {
    value: '90%',
    label: 'Fewer menu errors',
    description: 'and conflicts',
  },
  {
    value: '3x',
    label: 'More menus managed',
    description: 'with the same team',
  },
]

export function SocialProofSection() {
  return (
    <section className="bg-gray-50 dark:bg-gray-900">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div className="grid gap-8 sm:grid-cols-3">
          {metrics.map((metric) => (
            <div key={metric.label} className="text-center">
              <div className="text-4xl font-bold text-primary-600 dark:text-primary-400 sm:text-5xl">
                {metric.value}
              </div>
              <div className="mt-2 text-lg font-semibold text-gray-900 dark:text-white">
                {metric.label}
              </div>
              <div className="text-sm text-gray-500 dark:text-gray-400">
                {metric.description}
              </div>
            </div>
          ))}
        </div>
      </div>
    </section>
  )
}
```

### 2.4 Feature Overview Section

```typescript
// frontend/src/components/marketing/FeatureOverviewSection.tsx
import Link from 'next/link'
import Image from 'next/image'
import {
  CalendarIcon,
  UserGroupIcon,
  ShoppingCartIcon,
  ChartBarIcon,
} from '@heroicons/react/24/outline'

const features = [
  {
    name: 'Menu Builder',
    description:
      'Drag-and-drop cycle menu planning with automatic rotation. No more spreadsheet chaos.',
    icon: CalendarIcon,
    image: '/images/feature-menu-builder.png',
  },
  {
    name: 'Customer CRM',
    description:
      'Track dietary requirements, delivery schedules, and pricing per customer.',
    icon: UserGroupIcon,
    image: '/images/feature-crm.png',
  },
  {
    name: 'Ordering System',
    description:
      'Customers place orders through their portal. Your kitchen sees it instantly.',
    icon: ShoppingCartIcon,
    image: '/images/feature-ordering.png',
  },
  {
    name: 'Reports & Analytics',
    description:
      'Know what sells, track costs, and forecast demand with real data.',
    icon: ChartBarIcon,
    image: '/images/feature-reports.png',
  },
]

export function FeatureOverviewSection() {
  return (
    <section className="bg-white dark:bg-surface-dark">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div className="text-center">
          <h2 className="text-3xl font-bold text-gray-900 dark:text-white sm:text-4xl">
            Everything you need to manage cycle menus
          </h2>
          <p className="mt-4 text-lg text-gray-600 dark:text-gray-300">
            One platform for menu planning, customer management, and ordering.
          </p>
        </div>

        <div className="mt-16 grid gap-12 lg:grid-cols-2">
          {features.map((feature) => (
            <div
              key={feature.name}
              className="relative rounded-xl border border-gray-200 bg-white p-8 dark:border-gray-700 dark:bg-gray-800"
            >
              <div className="flex items-center gap-4">
                <div className="flex h-12 w-12 items-center justify-center rounded-lg bg-primary-100 dark:bg-primary-900">
                  <feature.icon className="h-6 w-6 text-primary-600 dark:text-primary-400" />
                </div>
                <h3 className="text-xl font-semibold text-gray-900 dark:text-white">
                  {feature.name}
                </h3>
              </div>
              <p className="mt-4 text-gray-600 dark:text-gray-300">
                {feature.description}
              </p>
              <div className="mt-6 overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
                <Image
                  src={feature.image}
                  alt={`${feature.name} screenshot`}
                  width={600}
                  height={400}
                  className="w-full"
                />
              </div>
            </div>
          ))}
        </div>

        <div className="mt-12 text-center">
          <Link
            href="/features"
            className="text-primary-600 hover:text-primary-700 font-medium dark:text-primary-400 dark:hover:text-primary-300"
          >
            Explore all features &rarr;
          </Link>
        </div>
      </div>
    </section>
  )
}
```

### 2.5 Final CTA Section

```typescript
// frontend/src/components/marketing/FinalCTASection.tsx
import Link from 'next/link'
import { Button } from '@/components/ui'

export function FinalCTASection() {
  return (
    <section className="bg-primary-600 dark:bg-primary-700">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-20">
        <div className="text-center">
          <h2 className="text-3xl font-bold text-white sm:text-4xl">
            Ready to ditch the spreadsheets?
          </h2>
          <p className="mt-4 text-lg text-primary-100">
            Start your 30-day free trial today. Full access, no credit card required.
          </p>
          <div className="mt-8">
            <Button
              size="lg"
              className="bg-white text-primary-600 hover:bg-gray-100"
              asChild
            >
              <Link href="/register">Start Free Trial</Link>
            </Button>
          </div>
        </div>
      </div>
    </section>
  )
}
```

### 2.6 Tasks

- [ ] Create homepage route (`page.tsx`)
- [ ] Build `HeroSection` component
- [ ] Build `SocialProofSection` component
- [ ] Build `FeatureOverviewSection` component
- [ ] Build `FinalCTASection` component
- [ ] Add placeholder product screenshots
- [ ] Test responsive layout
- [ ] Add metadata for SEO

---

## Phase 3: Features Page

### 3.1 Features Page Structure

```typescript
// frontend/src/app/(marketing)/features/page.tsx
import { Metadata } from 'next'
import { FeatureDetailSection } from '@/components/marketing/FeatureDetailSection'
import { FinalCTASection } from '@/components/marketing/FinalCTASection'

export const metadata: Metadata = {
  title: 'Features - CycleBite',
  description:
    'Explore CycleBite features: Menu Builder, Customer CRM, Ordering System, and Reports. Everything you need for cycle menu management.',
}

const features = [
  {
    id: 'menu-builder',
    name: 'Menu Builder',
    headline: 'Plan cycle menus in minutes, not hours',
    description: `Build rotating menus with drag-and-drop simplicity. Assign recipes to meal periods,
    set rotation patterns, and let CycleBite handle the scheduling. No more copying spreadsheet tabs.`,
    benefits: [
      'Drag-and-drop menu calendar',
      'Automatic rotation scheduling',
      'Recipe library integration',
      'Dietary requirement tracking',
      'Built-in approval workflow',
    ],
    image: '/images/feature-menu-builder-detail.png',
  },
  {
    id: 'customer-crm',
    name: 'Customer CRM',
    headline: 'Know every customer inside and out',
    description: `Track everything about your customers in one place. Dietary requirements, delivery
    preferences, custom pricing, and ordering history. Never forget a customer detail again.`,
    benefits: [
      'Customer profiles with preferences',
      'Dietary restriction tracking',
      'Custom pricing per customer',
      'Delivery schedule management',
      'Contact management',
    ],
    image: '/images/feature-crm-detail.png',
  },
  {
    id: 'ordering',
    name: 'Ordering System',
    headline: 'From customer click to kitchen ticket',
    description: `Give customers a simple portal to browse menus and place orders. Orders flow
    straight to your kitchen display. Reduce phone calls and errors.`,
    benefits: [
      'Customer ordering portal',
      'Real-time kitchen display',
      'Order modification handling',
      'Delivery tracking',
      'Order history',
    ],
    image: '/images/feature-ordering-detail.png',
  },
  {
    id: 'reports',
    name: 'Reports & Analytics',
    headline: 'Make decisions with real data',
    description: `See what sells, track costs, and forecast demand. No more guessing. Built-in
    reports give you the insights to optimize your menu and operations.`,
    benefits: [
      'Sales by recipe and category',
      'Customer ordering patterns',
      'Cost tracking',
      'Demand forecasting',
      'Export to Excel',
    ],
    image: '/images/feature-reports-detail.png',
  },
]

export default function FeaturesPage() {
  return (
    <>
      {/* Header */}
      <section className="bg-gray-50 dark:bg-gray-900">
        <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 text-center">
          <h1 className="text-4xl font-bold text-gray-900 dark:text-white sm:text-5xl">
            Features
          </h1>
          <p className="mt-4 text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
            Everything you need to manage cycle menus, customers, and orders in one platform.
          </p>
        </div>
      </section>

      {/* Feature Sections */}
      {features.map((feature, index) => (
        <FeatureDetailSection
          key={feature.id}
          feature={feature}
          reversed={index % 2 === 1}
        />
      ))}

      <FinalCTASection />
    </>
  )
}
```

### 3.2 Feature Detail Section Component

```typescript
// frontend/src/components/marketing/FeatureDetailSection.tsx
import Image from 'next/image'
import { CheckIcon } from '@heroicons/react/24/outline'
import { cn } from '@/lib/utils/cn'

interface FeatureDetailSectionProps {
  feature: {
    id: string
    name: string
    headline: string
    description: string
    benefits: string[]
    image: string
  }
  reversed?: boolean
}

export function FeatureDetailSection({
  feature,
  reversed = false,
}: FeatureDetailSectionProps) {
  return (
    <section
      id={feature.id}
      className="bg-white dark:bg-surface-dark border-b border-gray-100 dark:border-gray-800"
    >
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
        <div
          className={cn(
            'grid gap-12 lg:grid-cols-2 lg:gap-16 items-center',
            reversed && 'lg:grid-flow-dense'
          )}
        >
          {/* Content */}
          <div className={cn(reversed && 'lg:col-start-2')}>
            <h2 className="text-3xl font-bold text-gray-900 dark:text-white">
              {feature.headline}
            </h2>
            <p className="mt-4 text-lg text-gray-600 dark:text-gray-300">
              {feature.description}
            </p>
            <ul className="mt-8 space-y-3">
              {feature.benefits.map((benefit) => (
                <li key={benefit} className="flex items-start gap-3">
                  <CheckIcon className="h-6 w-6 text-primary-600 dark:text-primary-400 flex-shrink-0" />
                  <span className="text-gray-700 dark:text-gray-200">{benefit}</span>
                </li>
              ))}
            </ul>
          </div>

          {/* Image */}
          <div className={cn(reversed && 'lg:col-start-1')}>
            <div className="rounded-xl shadow-lg overflow-hidden border border-gray-200 dark:border-gray-700">
              <Image
                src={feature.image}
                alt={`${feature.name} screenshot`}
                width={800}
                height={600}
                className="w-full"
              />
            </div>
          </div>
        </div>
      </div>
    </section>
  )
}
```

### 3.3 Tasks

- [ ] Create features page route
- [ ] Build `FeatureDetailSection` component
- [ ] Add detailed feature descriptions
- [ ] Create/add feature screenshots
- [ ] Test scroll navigation (anchor links)

---

## Phase 4: Pricing Page

### 4.1 Pricing Page Structure

```typescript
// frontend/src/app/(marketing)/pricing/page.tsx
import { Metadata } from 'next'
import { PricingCard } from '@/components/marketing/PricingCard'
import { PricingFAQ } from '@/components/marketing/PricingFAQ'
import { FinalCTASection } from '@/components/marketing/FinalCTASection'

export const metadata: Metadata = {
  title: 'Pricing - CycleBite',
  description:
    'Simple, transparent pricing. All features included. Pay only for what you use. Start your 30-day free trial.',
}

export default function PricingPage() {
  return (
    <>
      {/* Header */}
      <section className="bg-gray-50 dark:bg-gray-900">
        <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8 text-center">
          <h1 className="text-4xl font-bold text-gray-900 dark:text-white sm:text-5xl">
            Simple, transparent pricing
          </h1>
          <p className="mt-4 text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
            All features included at every level. Pay only for what you use.
          </p>
        </div>
      </section>

      <PricingCard />
      <PricingFAQ />
      <FinalCTASection />
    </>
  )
}
```

### 4.2 Pricing Card Component

```typescript
// frontend/src/components/marketing/PricingCard.tsx
import Link from 'next/link'
import { Button } from '@/components/ui'
import { CheckIcon } from '@heroicons/react/24/outline'

const includedFeatures = [
  'Unlimited menus',
  'Unlimited recipes',
  'Customer CRM',
  'Ordering portal',
  'Kitchen display',
  'Reports & analytics',
  'Email support',
  'API access',
]

const pricingTiers = [
  { customers: '1-25', price: 49 },
  { customers: '26-50', price: 99 },
  { customers: '51-100', price: 179 },
  { customers: '101-250', price: 299 },
  { customers: '251+', price: 'Contact us' },
]

export function PricingCard() {
  return (
    <section className="bg-white dark:bg-surface-dark">
      <div className="mx-auto max-w-4xl px-4 py-16 sm:px-6 lg:px-8">
        <div className="rounded-2xl border border-gray-200 bg-white p-8 shadow-lg dark:border-gray-700 dark:bg-gray-800 lg:p-12">
          {/* Trial Banner */}
          <div className="mb-8 rounded-lg bg-primary-50 p-4 text-center dark:bg-primary-900/30">
            <span className="text-primary-700 dark:text-primary-300 font-medium">
              30-day free trial with full access. No credit card required.
            </span>
          </div>

          <h2 className="text-2xl font-bold text-gray-900 dark:text-white">
            Usage-based pricing
          </h2>
          <p className="mt-2 text-gray-600 dark:text-gray-300">
            Pay based on the number of active customers you serve each month.
          </p>

          {/* Pricing Tiers */}
          <div className="mt-8 overflow-hidden rounded-lg border border-gray-200 dark:border-gray-700">
            <table className="min-w-full divide-y divide-gray-200 dark:divide-gray-700">
              <thead className="bg-gray-50 dark:bg-gray-900">
                <tr>
                  <th className="px-6 py-3 text-left text-sm font-semibold text-gray-900 dark:text-white">
                    Active Customers
                  </th>
                  <th className="px-6 py-3 text-right text-sm font-semibold text-gray-900 dark:text-white">
                    Monthly Price
                  </th>
                </tr>
              </thead>
              <tbody className="divide-y divide-gray-200 dark:divide-gray-700">
                {pricingTiers.map((tier) => (
                  <tr key={tier.customers}>
                    <td className="px-6 py-4 text-sm text-gray-700 dark:text-gray-300">
                      {tier.customers} customers
                    </td>
                    <td className="px-6 py-4 text-right text-sm font-semibold text-gray-900 dark:text-white">
                      {typeof tier.price === 'number' ? `$${tier.price}/mo` : tier.price}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>

          {/* Included Features */}
          <div className="mt-8">
            <h3 className="text-lg font-semibold text-gray-900 dark:text-white">
              Everything included
            </h3>
            <ul className="mt-4 grid gap-3 sm:grid-cols-2">
              {includedFeatures.map((feature) => (
                <li key={feature} className="flex items-center gap-2">
                  <CheckIcon className="h-5 w-5 text-primary-600 dark:text-primary-400" />
                  <span className="text-gray-700 dark:text-gray-300">{feature}</span>
                </li>
              ))}
            </ul>
          </div>

          {/* CTA */}
          <div className="mt-8 text-center">
            <Button size="lg" asChild>
              <Link href="/register">Start Free Trial</Link>
            </Button>
          </div>
        </div>
      </div>
    </section>
  )
}
```

### 4.3 Pricing FAQ Component

```typescript
// frontend/src/components/marketing/PricingFAQ.tsx
'use client'

import { Disclosure, DisclosureButton, DisclosurePanel } from '@headlessui/react'
import { ChevronDownIcon } from '@heroicons/react/24/outline'
import { cn } from '@/lib/utils/cn'

const faqs = [
  {
    question: 'What counts as an "active customer"?',
    answer:
      'An active customer is any customer who has placed at least one order or has an active subscription in the billing month. Inactive customers don\'t count toward your total.',
  },
  {
    question: 'Do I need a credit card for the free trial?',
    answer:
      'No. You can start your 30-day free trial without entering any payment information. We\'ll only ask for payment details when you\'re ready to continue after the trial.',
  },
  {
    question: 'Can I change plans later?',
    answer:
      'Our pricing automatically adjusts based on your usage. As your customer count grows, your pricing tier adjusts at the start of the next billing cycle.',
  },
  {
    question: 'What happens if I exceed my tier mid-month?',
    answer:
      'We don\'t interrupt your service. You\'ll be billed at the next tier rate starting the following month.',
  },
  {
    question: 'Is there a long-term contract?',
    answer:
      'No. CycleBite is month-to-month with no long-term commitment. You can cancel anytime.',
  },
  {
    question: 'Do you offer discounts for annual billing?',
    answer:
      'Yes! Contact us for annual billing options and receive 2 months free.',
  },
]

export function PricingFAQ() {
  return (
    <section className="bg-gray-50 dark:bg-gray-900">
      <div className="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <h2 className="text-2xl font-bold text-gray-900 dark:text-white text-center">
          Frequently asked questions
        </h2>
        <dl className="mt-8 space-y-4">
          {faqs.map((faq) => (
            <Disclosure key={faq.question}>
              {({ open }) => (
                <div className="rounded-lg border border-gray-200 bg-white dark:border-gray-700 dark:bg-gray-800">
                  <DisclosureButton className="flex w-full items-center justify-between px-6 py-4 text-left">
                    <span className="text-base font-medium text-gray-900 dark:text-white">
                      {faq.question}
                    </span>
                    <ChevronDownIcon
                      className={cn(
                        'h-5 w-5 text-gray-500 transition-transform',
                        open && 'rotate-180'
                      )}
                    />
                  </DisclosureButton>
                  <DisclosurePanel className="px-6 pb-4 text-gray-600 dark:text-gray-300">
                    {faq.answer}
                  </DisclosurePanel>
                </div>
              )}
            </Disclosure>
          ))}
        </dl>
      </div>
    </section>
  )
}
```

### 4.4 Tasks

- [ ] Create pricing page route
- [ ] Build `PricingCard` component
- [ ] Build `PricingFAQ` component with accordion
- [ ] Finalize pricing tiers (coordinate with business)
- [ ] Add structured data for FAQ (SEO)

---

## Phase 5: About & Contact Pages

### 5.1 About Page

```typescript
// frontend/src/app/(marketing)/about/page.tsx
import { Metadata } from 'next'
import Image from 'next/image'

export const metadata: Metadata = {
  title: 'About - CycleBite',
  description:
    'The story behind CycleBite. We built the menu management tool we wished existed.',
}

export default function AboutPage() {
  return (
    <>
      <section className="bg-white dark:bg-surface-dark">
        <div className="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8 lg:py-24">
          <h1 className="text-4xl font-bold text-gray-900 dark:text-white">
            The story behind CycleBite
          </h1>

          <div className="mt-8 prose prose-lg dark:prose-invert">
            <p>
              We spent years watching food service teams struggle with the same
              problem: cycle menu management spread across dozens of spreadsheets,
              email threads, and sticky notes.
            </p>

            <p>
              Menu managers drowning in copy-paste. Kitchen staff deciphering
              handwritten changes. Customers calling to ask what&apos;s on the
              menu tomorrow.
            </p>

            <p>
              We knew there had to be a better way. So we built it.
            </p>

            <h2>What we believe</h2>

            <p>
              Food service teams shouldn&apos;t need IT degrees to manage their menus.
              The tools should be simple enough that anyone can use them, yet
              powerful enough to handle the complexity of real operations.
            </p>

            <p>
              We believe in transparent pricing, responsive support, and software
              that actually solves problems instead of creating new ones.
            </p>

            <h2>Get in touch</h2>

            <p>
              Have questions? Want to see if CycleBite is right for your operation?
              We&apos;d love to hear from you.
            </p>

            <p>
              <a href="/contact">Contact us &rarr;</a>
            </p>
          </div>
        </div>
      </section>
    </>
  )
}
```

### 5.2 Contact Page

```typescript
// frontend/src/app/(marketing)/contact/page.tsx
import { Metadata } from 'next'
import { ContactForm } from '@/components/marketing/ContactForm'
import { CalendarBooking } from '@/components/marketing/CalendarBooking'

export const metadata: Metadata = {
  title: 'Contact - CycleBite',
  description:
    'Get in touch with the CycleBite team. Send us a message or book a call.',
}

export default function ContactPage() {
  return (
    <section className="bg-white dark:bg-surface-dark">
      <div className="mx-auto max-w-7xl px-4 py-16 sm:px-6 lg:px-8">
        <div className="text-center">
          <h1 className="text-4xl font-bold text-gray-900 dark:text-white">
            Get in touch
          </h1>
          <p className="mt-4 text-lg text-gray-600 dark:text-gray-300">
            Have questions? We&apos;re here to help.
          </p>
        </div>

        <div className="mt-16 grid gap-12 lg:grid-cols-2">
          {/* Contact Form */}
          <div>
            <h2 className="text-xl font-semibold text-gray-900 dark:text-white">
              Send us a message
            </h2>
            <p className="mt-2 text-gray-600 dark:text-gray-300">
              We&apos;ll get back to you within one business day.
            </p>
            <ContactForm />
          </div>

          {/* Calendar Booking */}
          <div>
            <h2 className="text-xl font-semibold text-gray-900 dark:text-white">
              Book a call
            </h2>
            <p className="mt-2 text-gray-600 dark:text-gray-300">
              Schedule a 15-minute chat to discuss your needs.
            </p>
            <CalendarBooking />
          </div>
        </div>
      </div>
    </section>
  )
}
```

### 5.3 Contact Form Component

```typescript
// frontend/src/components/marketing/ContactForm.tsx
'use client'

import { useFormState, useFormStatus } from 'react-dom'
import { Button } from '@/components/ui'
import { submitContactForm } from './actions'

function SubmitButton() {
  const { pending } = useFormStatus()
  return (
    <Button type="submit" loading={pending} className="w-full">
      Send Message
    </Button>
  )
}

export function ContactForm() {
  const [state, formAction] = useFormState(submitContactForm, {})

  return (
    <form action={formAction} className="mt-6 space-y-4">
      <div>
        <label
          htmlFor="name"
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          Name
        </label>
        <input
          type="text"
          id="name"
          name="name"
          required
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
        />
      </div>

      <div>
        <label
          htmlFor="email"
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          Email
        </label>
        <input
          type="email"
          id="email"
          name="email"
          required
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
        />
      </div>

      <div>
        <label
          htmlFor="message"
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          Message
        </label>
        <textarea
          id="message"
          name="message"
          rows={4}
          required
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
        />
      </div>

      {state.success && (
        <div className="rounded-md bg-success-light p-4 text-success-dark">
          Thanks for reaching out! We&apos;ll be in touch soon.
        </div>
      )}

      {state.error && (
        <div className="rounded-md bg-error-light p-4 text-error-dark">
          {state.error}
        </div>
      )}

      <SubmitButton />
    </form>
  )
}
```

### 5.4 Calendar Booking Component

```typescript
// frontend/src/components/marketing/CalendarBooking.tsx
export function CalendarBooking() {
  return (
    <div className="mt-6">
      {/* Calendly embed */}
      <div
        className="calendly-inline-widget"
        data-url="https://calendly.com/cyclebite/15min"
        style={{ minWidth: '320px', height: '630px' }}
      />
      <script
        type="text/javascript"
        src="https://assets.calendly.com/assets/external/widget.js"
        async
      />
    </div>
  )
}
```

### 5.5 Tasks

- [ ] Create about page
- [ ] Create contact page
- [ ] Build `ContactForm` with server action
- [ ] Integrate calendar booking (Calendly)
- [ ] Set up contact form email delivery

---

## Phase 6: Legal & Documentation Pages

### 6.1 Privacy & Terms Pages

```typescript
// frontend/src/app/(marketing)/privacy/page.tsx
import { Metadata } from 'next'

export const metadata: Metadata = {
  title: 'Privacy Policy - CycleBite',
}

export default function PrivacyPage() {
  return (
    <section className="bg-white dark:bg-surface-dark">
      <div className="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <h1 className="text-3xl font-bold text-gray-900 dark:text-white">
          Privacy Policy
        </h1>
        <div className="mt-8 prose dark:prose-invert">
          {/* Legal content */}
          <p>Last updated: January 2026</p>
          {/* ... privacy policy content ... */}
        </div>
      </div>
    </section>
  )
}
```

### 6.2 Documentation Structure

```
frontend/src/app/(marketing)/docs/
├── layout.tsx           # Docs layout with sidebar
├── page.tsx             # Docs index/getting started
└── [slug]/
    └── page.tsx         # Individual doc pages
```

### 6.3 Docs Layout with Sidebar

```typescript
// frontend/src/app/(marketing)/docs/layout.tsx
import { DocsSidebar } from '@/components/marketing/DocsSidebar'

export default function DocsLayout({
  children,
}: {
  children: React.ReactNode
}) {
  return (
    <div className="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
      <div className="flex py-8 lg:py-12">
        {/* Sidebar */}
        <aside className="hidden lg:block w-64 flex-shrink-0">
          <DocsSidebar />
        </aside>

        {/* Content */}
        <main className="min-w-0 flex-1 lg:pl-8">
          <article className="prose dark:prose-invert max-w-none">
            {children}
          </article>
        </main>
      </div>
    </div>
  )
}
```

### 6.4 Changelog Page

```typescript
// frontend/src/app/(marketing)/changelog/page.tsx
import { Metadata } from 'next'
import { ChangelogEntry } from '@/components/marketing/ChangelogEntry'

export const metadata: Metadata = {
  title: 'Changelog - CycleBite',
  description: 'See what\'s new in CycleBite. Product updates and improvements.',
}

// This could come from a CMS or MDX files
const entries = [
  {
    date: '2026-01-15',
    title: 'Improved Menu Calendar',
    category: 'New',
    description: 'Redesigned menu calendar with better drag-and-drop support and visual feedback.',
  },
  {
    date: '2026-01-10',
    title: 'Customer Portal Updates',
    category: 'Improved',
    description: 'Customers can now filter menus by dietary requirements and save favorites.',
  },
  // ... more entries
]

export default function ChangelogPage() {
  return (
    <section className="bg-white dark:bg-surface-dark">
      <div className="mx-auto max-w-3xl px-4 py-16 sm:px-6 lg:px-8">
        <h1 className="text-3xl font-bold text-gray-900 dark:text-white">
          Changelog
        </h1>
        <p className="mt-2 text-gray-600 dark:text-gray-300">
          New features, improvements, and fixes.
        </p>

        <div className="mt-12 space-y-12">
          {entries.map((entry) => (
            <ChangelogEntry key={entry.date + entry.title} entry={entry} />
          ))}
        </div>
      </div>
    </section>
  )
}
```

### 6.5 Tasks

- [ ] Create privacy policy page
- [ ] Create terms of service page
- [ ] Set up docs layout with sidebar
- [ ] Create docs index page
- [ ] Build doc page template with MDX support
- [ ] Create changelog page
- [ ] Build `ChangelogEntry` component

---

## Phase 7: SEO & Performance

### 7.1 Metadata Configuration

```typescript
// frontend/src/app/(marketing)/layout.tsx
import { Metadata } from 'next'

export const metadata: Metadata = {
  metadataBase: new URL('https://cyclebite.com'),
  title: {
    default: 'CycleBite - Cycle Menu Management for Food Service',
    template: '%s | CycleBite',
  },
  description:
    'CycleBite helps food service teams plan cycle menus, manage customers, and streamline ordering. Save hours every week.',
  openGraph: {
    type: 'website',
    locale: 'en_US',
    siteName: 'CycleBite',
    images: [
      {
        url: '/og-image.png',
        width: 1200,
        height: 630,
        alt: 'CycleBite - Cycle Menu Management',
      },
    ],
  },
  twitter: {
    card: 'summary_large_image',
  },
  robots: {
    index: true,
    follow: true,
  },
}
```

### 7.2 Sitemap Generation

```typescript
// frontend/src/app/sitemap.ts
import { MetadataRoute } from 'next'

export default function sitemap(): MetadataRoute.Sitemap {
  const baseUrl = 'https://cyclebite.com'

  const staticPages = [
    '',
    '/features',
    '/pricing',
    '/about',
    '/contact',
    '/docs',
    '/changelog',
    '/privacy',
    '/terms',
  ]

  return staticPages.map((path) => ({
    url: `${baseUrl}${path}`,
    lastModified: new Date(),
    changeFrequency: path === '/changelog' ? 'weekly' : 'monthly',
    priority: path === '' ? 1 : 0.8,
  }))
}
```

### 7.3 Robots.txt

```typescript
// frontend/src/app/robots.ts
import { MetadataRoute } from 'next'

export default function robots(): MetadataRoute.Robots {
  return {
    rules: {
      userAgent: '*',
      allow: '/',
      disallow: ['/api/', '/dashboard/', '/settings/'],
    },
    sitemap: 'https://cyclebite.com/sitemap.xml',
  }
}
```

### 7.4 Structured Data

```typescript
// frontend/src/components/marketing/StructuredData.tsx
export function OrganizationStructuredData() {
  const data = {
    '@context': 'https://schema.org',
    '@type': 'Organization',
    name: 'CycleBite',
    url: 'https://cyclebite.com',
    logo: 'https://cyclebite.com/logo.png',
    description: 'Cycle menu management software for food service teams.',
    contactPoint: {
      '@type': 'ContactPoint',
      contactType: 'customer service',
      email: 'support@cyclebite.com',
    },
  }

  return (
    <script
      type="application/ld+json"
      dangerouslySetInnerHTML={{ __html: JSON.stringify(data) }}
    />
  )
}

export function FAQStructuredData({ faqs }: { faqs: { question: string; answer: string }[] }) {
  const data = {
    '@context': 'https://schema.org',
    '@type': 'FAQPage',
    mainEntity: faqs.map((faq) => ({
      '@type': 'Question',
      name: faq.question,
      acceptedAnswer: {
        '@type': 'Answer',
        text: faq.answer,
      },
    })),
  }

  return (
    <script
      type="application/ld+json"
      dangerouslySetInnerHTML={{ __html: JSON.stringify(data) }}
    />
  )
}
```

### 7.5 Analytics Integration (Plausible)

```typescript
// frontend/src/components/marketing/Analytics.tsx
import Script from 'next/script'

export function Analytics() {
  if (process.env.NODE_ENV !== 'production') {
    return null
  }

  return (
    <Script
      defer
      data-domain={process.env.NEXT_PUBLIC_PLAUSIBLE_DOMAIN}
      src="https://plausible.io/js/script.js"
    />
  )
}
```

### 7.6 Performance Optimization

```typescript
// frontend/next.config.ts additions
const nextConfig = {
  // ... existing config

  // Image optimization
  images: {
    formats: ['image/avif', 'image/webp'],
    deviceSizes: [640, 750, 828, 1080, 1200, 1920],
    minimumCacheTTL: 60 * 60 * 24 * 30, // 30 days
  },

  // Enable experimental features for better performance
  experimental: {
    optimizeCss: true,
  },

  // Headers for caching static assets
  async headers() {
    return [
      {
        source: '/:all*(svg|jpg|png|webp|avif)',
        headers: [
          {
            key: 'Cache-Control',
            value: 'public, max-age=31536000, immutable',
          },
        ],
      },
    ]
  },
}
```

### 7.7 Tasks

- [ ] Configure base metadata
- [ ] Add Open Graph images
- [ ] Generate sitemap
- [ ] Configure robots.txt
- [ ] Add structured data (Organization, FAQ)
- [ ] Integrate Plausible analytics
- [ ] Optimize images with next/image
- [ ] Configure caching headers
- [ ] Run Lighthouse audit and fix issues

---

## Phase 8: Trial Signup Flow

### 8.1 Registration Page

```typescript
// frontend/src/app/(auth)/register/page.tsx
import { Metadata } from 'next'
import Link from 'next/link'
import { RegistrationForm } from '@/components/auth/RegistrationForm'

export const metadata: Metadata = {
  title: 'Start Free Trial - CycleBite',
  description: 'Create your CycleBite account. 30-day free trial, no credit card required.',
}

export default function RegisterPage() {
  return (
    <div className="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-surface-dark py-12 px-4 sm:px-6 lg:px-8">
      <div className="max-w-md w-full space-y-8">
        <div className="text-center">
          <Link href="/">
            <Logo className="mx-auto h-12 w-auto" />
          </Link>
          <h1 className="mt-6 text-3xl font-bold text-gray-900 dark:text-white">
            Start your free trial
          </h1>
          <p className="mt-2 text-gray-600 dark:text-gray-300">
            30 days free. Full access. No credit card required.
          </p>
        </div>

        <RegistrationForm />

        <p className="text-center text-sm text-gray-600 dark:text-gray-400">
          Already have an account?{' '}
          <Link
            href="https://app.cyclebite.com/login"
            className="text-primary-600 hover:text-primary-700 dark:text-primary-400"
          >
            Sign in
          </Link>
        </p>

        <p className="text-center text-xs text-gray-500 dark:text-gray-400">
          By creating an account, you agree to our{' '}
          <Link href="/terms" className="underline">
            Terms of Service
          </Link>{' '}
          and{' '}
          <Link href="/privacy" className="underline">
            Privacy Policy
          </Link>
          .
        </p>
      </div>
    </div>
  )
}
```

### 8.2 Registration Form Component

```typescript
// frontend/src/components/auth/RegistrationForm.tsx
'use client'

import { useFormState, useFormStatus } from 'react-dom'
import { Button } from '@/components/ui'
import { register } from './actions'

function SubmitButton() {
  const { pending } = useFormStatus()
  return (
    <Button type="submit" loading={pending} className="w-full">
      Create Account
    </Button>
  )
}

export function RegistrationForm() {
  const [state, formAction] = useFormState(register, {})

  return (
    <form action={formAction} className="mt-8 space-y-6">
      <div className="space-y-4">
        <div>
          <label
            htmlFor="email"
            className="block text-sm font-medium text-gray-700 dark:text-gray-200"
          >
            Email address
          </label>
          <input
            id="email"
            name="email"
            type="email"
            autoComplete="email"
            required
            className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
          />
          {state.errors?.email && (
            <p className="mt-1 text-sm text-error">{state.errors.email}</p>
          )}
        </div>

        <div>
          <label
            htmlFor="password"
            className="block text-sm font-medium text-gray-700 dark:text-gray-200"
          >
            Password
          </label>
          <input
            id="password"
            name="password"
            type="password"
            autoComplete="new-password"
            required
            minLength={8}
            className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
          />
          <p className="mt-1 text-xs text-gray-500">Minimum 8 characters</p>
          {state.errors?.password && (
            <p className="mt-1 text-sm text-error">{state.errors.password}</p>
          )}
        </div>
      </div>

      {state.error && (
        <div className="rounded-md bg-error-light p-4 text-error-dark">
          {state.error}
        </div>
      )}

      <SubmitButton />
    </form>
  )
}
```

### 8.3 Registration Server Action

```typescript
// frontend/src/components/auth/actions.ts
'use server'

import { redirect } from 'next/navigation'
import { z } from 'zod'

const registerSchema = z.object({
  email: z.string().email('Please enter a valid email address'),
  password: z.string().min(8, 'Password must be at least 8 characters'),
})

export async function register(
  prevState: { error?: string; errors?: Record<string, string> },
  formData: FormData
) {
  const validatedFields = registerSchema.safeParse({
    email: formData.get('email'),
    password: formData.get('password'),
  })

  if (!validatedFields.success) {
    return {
      errors: Object.fromEntries(
        validatedFields.error.errors.map((e) => [e.path[0], e.message])
      ),
    }
  }

  try {
    const response = await fetch(`${process.env.LARAVEL_API_URL}/api/v1/auth/register`, {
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
      return { error: error.errors?.[0]?.detail || 'Registration failed' }
    }

    // Registration successful - redirect to app for onboarding
  } catch {
    return { error: 'An unexpected error occurred. Please try again.' }
  }

  // Redirect to app subdomain for onboarding
  redirect('https://app.cyclebite.com/onboarding?source=marketing')
}
```

### 8.4 Tasks

- [ ] Create registration page in `(auth)` route group
- [ ] Build `RegistrationForm` component
- [ ] Create registration server action
- [ ] Handle redirect to app.cyclebite.com
- [ ] Add tracking for trial signups
- [ ] Test signup flow end-to-end

---

## Phase 9: Smart CTA Behavior

### 9.1 Auth-Aware CTA Component

```typescript
// frontend/src/components/marketing/SmartCTA.tsx
import Link from 'next/link'
import { cookies } from 'next/headers'
import { Button } from '@/components/ui'

interface SmartCTAProps {
  size?: 'sm' | 'md' | 'lg'
  className?: string
}

export async function SmartCTA({ size = 'md', className }: SmartCTAProps) {
  const cookieStore = await cookies()
  const isAuthenticated = cookieStore.has('sanctum_token')

  if (isAuthenticated) {
    return (
      <Button size={size} className={className} asChild>
        <Link href="https://app.cyclebite.com/dashboard">Go to Dashboard</Link>
      </Button>
    )
  }

  return (
    <Button size={size} className={className} asChild>
      <Link href="/register">Start Free Trial</Link>
    </Button>
  )
}
```

### 9.2 Tasks

- [ ] Create `SmartCTA` component
- [ ] Implement auth state detection
- [ ] Replace static CTAs with SmartCTA where appropriate
- [ ] Test authenticated/unauthenticated states

---

## Implementation Checklist Summary

### Phase 1: Layout & Navigation
- [ ] Marketing route group structure
- [ ] MarketingHeader component
- [ ] MarketingFooter component
- [ ] Marketing layout
- [ ] Logo component
- [ ] Responsive navigation

### Phase 2: Homepage
- [ ] Homepage route
- [ ] HeroSection
- [ ] SocialProofSection
- [ ] FeatureOverviewSection
- [ ] FinalCTASection
- [ ] Product screenshots

### Phase 3: Features Page
- [ ] Features page route
- [ ] FeatureDetailSection component
- [ ] Feature screenshots

### Phase 4: Pricing Page
- [ ] Pricing page route
- [ ] PricingCard component
- [ ] PricingFAQ component

### Phase 5: About & Contact
- [ ] About page
- [ ] Contact page
- [ ] ContactForm with server action
- [ ] Calendar booking integration

### Phase 6: Legal & Docs
- [ ] Privacy policy page
- [ ] Terms of service page
- [ ] Docs layout with sidebar
- [ ] Docs pages (MDX support)
- [ ] Changelog page

### Phase 7: SEO & Performance
- [ ] Metadata configuration
- [ ] Open Graph images
- [ ] Sitemap generation
- [ ] robots.txt
- [ ] Structured data
- [ ] Analytics integration
- [ ] Image optimization
- [ ] Performance audit

### Phase 8: Trial Signup
- [ ] Registration page
- [ ] RegistrationForm component
- [ ] Registration server action
- [ ] App redirect flow

### Phase 9: Smart CTAs
- [ ] SmartCTA component
- [ ] Auth state detection
- [ ] CTA replacement

---

## Success Metrics

| Metric | Target |
|--------|--------|
| Lighthouse Performance | > 90 |
| Largest Contentful Paint | < 2.5s |
| First Input Delay | < 100ms |
| Trial signup conversion | > 3% |
| Bounce rate | < 50% |

---

*Document Version: 1.0*
*Last Updated: 2026-01-04*
