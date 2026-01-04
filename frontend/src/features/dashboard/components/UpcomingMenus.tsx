'use client'

import Link from 'next/link'

import { Badge } from '@/components/ui/Badge'

import type { UpcomingMenu } from '../types'

const statusStyles: Record<UpcomingMenu['status'], { label: string; variant: 'default' | 'success' | 'warning' | 'error' }> = {
  draft: { label: 'Draft', variant: 'default' },
  pending_review: { label: 'Pending Review', variant: 'warning' },
  approved: { label: 'Approved', variant: 'success' },
  published: { label: 'Published', variant: 'success' },
}

interface UpcomingMenusProps {
  menus?: UpcomingMenu[]
  isLoading?: boolean
}

export function UpcomingMenus({ menus, isLoading }: UpcomingMenusProps) {
  const formatDate = (dateString: string) => {
    return new Intl.DateTimeFormat('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric',
    }).format(new Date(dateString))
  }

  return (
    <div className="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
      <div className="px-4 py-5 sm:px-6">
        <div className="flex items-center justify-between">
          <h3 className="text-base font-semibold leading-6 text-gray-900 dark:text-white">
            Upcoming Menus
          </h3>
          <Link
            href="/menus"
            className="text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400"
          >
            View all
          </Link>
        </div>
      </div>
      <div className="border-t border-gray-200 dark:border-gray-700">
        {isLoading ? (
          <div className="divide-y divide-gray-200 dark:divide-gray-700">
            {[...Array(3)].map((_, i) => (
              <div key={i} className="px-4 py-4 sm:px-6">
                <div className="h-4 w-40 animate-pulse rounded bg-gray-200 dark:bg-gray-700" />
                <div className="mt-2 h-3 w-28 animate-pulse rounded bg-gray-200 dark:bg-gray-700" />
              </div>
            ))}
          </div>
        ) : menus && menus.length > 0 ? (
          <ul className="divide-y divide-gray-200 dark:divide-gray-700">
            {menus.map((menu) => {
              const status = statusStyles[menu.status]
              return (
                <li key={menu.id}>
                  <Link
                    href={`/menus/${menu.id}`}
                    className="block px-4 py-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 sm:px-6"
                  >
                    <div className="flex items-center justify-between">
                      <div>
                        <p className="text-sm font-medium text-gray-900 dark:text-white">
                          {menu.name}
                        </p>
                        <p className="mt-1 text-xs text-gray-500 dark:text-gray-400">
                          Starts {formatDate(menu.startsOn)} &middot; {menu.cycleLengthDays} days
                        </p>
                      </div>
                      <Badge variant={status.variant}>{status.label}</Badge>
                    </div>
                  </Link>
                </li>
              )
            })}
          </ul>
        ) : (
          <div className="px-4 py-8 text-center">
            <p className="text-sm text-gray-500 dark:text-gray-400">No upcoming menus</p>
            <Link
              href="/menus/new"
              className="mt-2 inline-block text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400"
            >
              Create your first menu
            </Link>
          </div>
        )}
      </div>
    </div>
  )
}
