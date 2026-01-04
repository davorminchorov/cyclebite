'use client'

import {
  PlusIcon,
  BookOpenIcon,
  CalendarDaysIcon,
  UserPlusIcon,
} from '@heroicons/react/24/outline'
import Link from 'next/link'

const actions = [
  {
    name: 'New Recipe',
    description: 'Add a new recipe to your catalog',
    href: '/recipes/new',
    icon: BookOpenIcon,
    iconBackground: 'bg-primary-500',
  },
  {
    name: 'New Menu',
    description: 'Create a new cycle menu',
    href: '/menus/new',
    icon: CalendarDaysIcon,
    iconBackground: 'bg-secondary-500',
  },
  {
    name: 'Add Customer',
    description: 'Register a new customer',
    href: '/customers/new',
    icon: UserPlusIcon,
    iconBackground: 'bg-info',
  },
]

export function QuickActions() {
  return (
    <div className="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
      <div className="px-4 py-5 sm:px-6">
        <h3 className="text-base font-semibold leading-6 text-gray-900 dark:text-white">
          Quick Actions
        </h3>
      </div>
      <div className="border-t border-gray-200 dark:border-gray-700">
        <ul className="divide-y divide-gray-200 dark:divide-gray-700">
          {actions.map((action) => (
            <li key={action.name}>
              <Link
                href={action.href}
                className="group flex items-center gap-4 px-4 py-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 sm:px-6"
              >
                <div
                  className={`flex h-10 w-10 flex-shrink-0 items-center justify-center rounded-lg ${action.iconBackground}`}
                >
                  <action.icon className="h-5 w-5 text-white" aria-hidden="true" />
                </div>
                <div className="min-w-0 flex-1">
                  <p className="text-sm font-medium text-gray-900 group-hover:text-primary-600 dark:text-white dark:group-hover:text-primary-400">
                    {action.name}
                  </p>
                  <p className="text-sm text-gray-500 dark:text-gray-400">{action.description}</p>
                </div>
                <div className="flex-shrink-0">
                  <PlusIcon
                    className="h-5 w-5 text-gray-400 group-hover:text-primary-600 dark:group-hover:text-primary-400"
                    aria-hidden="true"
                  />
                </div>
              </Link>
            </li>
          ))}
        </ul>
      </div>
    </div>
  )
}
