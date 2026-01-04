import type { Metadata } from 'next'

import { FeatureDetailSection, FinalCTASection } from '@/components/marketing'

export const metadata: Metadata = {
  title: 'Features',
  description:
    'Explore CycleBite features: Menu Builder, Customer CRM, Ordering System, and Reports. Everything you need for cycle menu management.',
}

const features = [
  {
    id: 'menu-builder',
    name: 'Menu Builder',
    headline: 'Plan cycle menus in minutes, not hours',
    description:
      'Build rotating menus with drag-and-drop simplicity. Assign recipes to meal periods, set rotation patterns, and let CycleBite handle the scheduling. No more copying spreadsheet tabs or wrestling with version conflicts.',
    benefits: [
      'Drag-and-drop menu calendar with intuitive controls',
      'Automatic rotation scheduling across weeks or months',
      'Recipe library integration with search and filters',
      'Dietary requirement tracking and conflict detection',
      'Built-in approval workflow for menu changes',
      'Print-ready menu exports for kitchen and customers',
    ],
    image: '/images/feature-menu-builder-detail.svg',
  },
  {
    id: 'customer-crm',
    name: 'Customer CRM',
    headline: 'Know every customer inside and out',
    description:
      'Track everything about your customers in one place. Dietary requirements, delivery preferences, custom pricing, and ordering history. Never forget a customer detail or miss a special requirement again.',
    benefits: [
      'Comprehensive customer profiles with preferences',
      'Dietary restriction and allergen tracking',
      'Custom pricing tiers per customer or group',
      'Delivery schedule and location management',
      'Contact history and communication log',
      'Customer segmentation and tagging',
    ],
    image: '/images/feature-crm-detail.svg',
  },
  {
    id: 'ordering',
    name: 'Ordering System',
    headline: 'From customer click to kitchen ticket',
    description:
      'Give customers a simple portal to browse menus and place orders. Orders flow straight to your kitchen display in real-time. Reduce phone calls, eliminate order errors, and keep everyone in sync.',
    benefits: [
      'Customer ordering portal with your branding',
      'Real-time kitchen display with order queue',
      'Order modification and special requests handling',
      'Delivery tracking and status updates',
      'Order history and reordering for customers',
      'Automated order confirmations and reminders',
    ],
    image: '/images/feature-ordering-detail.svg',
  },
  {
    id: 'reports',
    name: 'Reports & Analytics',
    headline: 'Make decisions with real data',
    description:
      'See what sells, track costs, and forecast demand. No more guessing or relying on gut feelings. Built-in reports give you the insights to optimize your menu, reduce waste, and grow your business.',
    benefits: [
      'Sales reports by recipe, category, and time period',
      'Customer ordering patterns and preferences',
      'Cost tracking and profit margin analysis',
      'Demand forecasting for production planning',
      'Export to Excel, PDF, or connect to accounting',
      'Custom report builder for specific needs',
    ],
    image: '/images/feature-reports-detail.svg',
  },
]

export default function FeaturesPage() {
  return (
    <>
      {/* Header */}
      <section className="bg-gray-50 dark:bg-gray-900">
        <div className="mx-auto max-w-7xl px-4 py-16 text-center sm:px-6 lg:px-8">
          <h1 className="text-4xl font-bold text-gray-900 dark:text-white sm:text-5xl">
            Features
          </h1>
          <p className="mx-auto mt-4 max-w-2xl text-lg text-gray-600 dark:text-gray-300">
            Everything you need to manage cycle menus, customers, and orders in
            one platform. Built by food service professionals, for food service
            professionals.
          </p>

          {/* Quick navigation */}
          <nav className="mt-8 flex flex-wrap justify-center gap-4">
            {features.map((feature) => (
              <a
                key={feature.id}
                href={`#${feature.id}`}
                className="rounded-full border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition-colors hover:border-primary-500 hover:text-primary-600 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-200 dark:hover:border-primary-400 dark:hover:text-primary-400"
              >
                {feature.name}
              </a>
            ))}
          </nav>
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
