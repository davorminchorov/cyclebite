'use client'

import { ArrowLeftIcon } from '@heroicons/react/24/outline'
import Link from 'next/link'

import { MealPeriodList } from '@/features/settings/components/MealPeriodList'

export function MealPeriodsContent() {
  return (
    <div className="space-y-6">
      <div className="flex items-center gap-4">
        <Link
          href="/settings"
          className="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
        >
          <ArrowLeftIcon className="h-4 w-4" />
          Back to settings
        </Link>
      </div>

      <div>
        <h1 className="text-2xl font-bold text-gray-900 dark:text-white">
          Meal Periods
        </h1>
        <p className="mt-1 text-gray-500 dark:text-gray-400">
          Configure the meal periods used in your cycle menus.
        </p>
      </div>

      <MealPeriodList />
    </div>
  )
}
