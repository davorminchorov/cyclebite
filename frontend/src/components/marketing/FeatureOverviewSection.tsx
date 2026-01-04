import {
  CalendarDaysIcon,
  ChartBarIcon,
  ShoppingCartIcon,
  UserGroupIcon,
} from '@heroicons/react/24/outline'
import Image from 'next/image'
import Link from 'next/link'

const features = [
  {
    name: 'Menu Builder',
    description:
      'Drag-and-drop cycle menu planning with automatic rotation. No more spreadsheet chaos.',
    icon: CalendarDaysIcon,
    image: '/images/feature-menu-builder.svg',
  },
  {
    name: 'Customer CRM',
    description:
      'Track dietary requirements, delivery schedules, and pricing per customer.',
    icon: UserGroupIcon,
    image: '/images/feature-crm.svg',
  },
  {
    name: 'Ordering System',
    description:
      'Customers place orders through their portal. Your kitchen sees it instantly.',
    icon: ShoppingCartIcon,
    image: '/images/feature-ordering.svg',
  },
  {
    name: 'Reports & Analytics',
    description:
      'Know what sells, track costs, and forecast demand with real data.',
    icon: ChartBarIcon,
    image: '/images/feature-reports.svg',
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

        <div className="mt-16 grid gap-8 lg:grid-cols-2">
          {features.map((feature) => (
            <div
              key={feature.name}
              className="group relative rounded-xl border border-gray-200 bg-white p-6 transition-shadow hover:shadow-lg dark:border-gray-700 dark:bg-gray-800"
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
                  className="w-full transition-transform group-hover:scale-105"
                />
              </div>
            </div>
          ))}
        </div>

        <div className="mt-12 text-center">
          <Link
            href="/features"
            className="inline-flex items-center text-primary-600 hover:text-primary-700 font-medium dark:text-primary-400 dark:hover:text-primary-300"
          >
            Explore all features
            <svg
              className="ml-2 h-4 w-4"
              fill="none"
              viewBox="0 0 24 24"
              stroke="currentColor"
            >
              <path
                strokeLinecap="round"
                strokeLinejoin="round"
                strokeWidth={2}
                d="M9 5l7 7-7 7"
              />
            </svg>
          </Link>
        </div>
      </div>
    </section>
  )
}
