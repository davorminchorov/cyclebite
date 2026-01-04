'use client'

import { CheckIcon } from '@heroicons/react/24/outline'
import { useState, useCallback } from 'react'

import { Button } from '@/components/ui/Button'
import { cn } from '@/lib/utils/cn'

import type { MealPeriod } from '../types'

interface MenuWizardStep2Props {
  mealPeriods: MealPeriod[]
  selectedIds: string[]
  onComplete: (mealPeriodIds: string[]) => void
  onBack: () => void
}

export function MenuWizardStep2({
  mealPeriods,
  selectedIds,
  onComplete,
  onBack,
}: MenuWizardStep2Props) {
  const [selected, setSelected] = useState<string[]>(selectedIds)

  const handleToggle = useCallback((id: string) => {
    setSelected((prev) =>
      prev.includes(id) ? prev.filter((s) => s !== id) : [...prev, id]
    )
  }, [])

  const handleSelectAll = useCallback(() => {
    setSelected(mealPeriods.map((mp) => mp.id))
  }, [mealPeriods])

  const handleClearAll = useCallback(() => {
    setSelected([])
  }, [])

  const handleContinue = () => {
    onComplete(selected)
  }

  const sortedMealPeriods = [...mealPeriods].sort(
    (a, b) => a.attributes.sortOrder - b.attributes.sortOrder
  )

  return (
    <div className="space-y-6">
      <div>
        <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
          Select Meal Periods
        </h2>
        <p className="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Choose which meal periods to include in this menu.
        </p>
      </div>

      {mealPeriods.length === 0 ? (
        <div className="rounded-lg border border-yellow-200 bg-yellow-50 p-4 dark:border-yellow-800 dark:bg-yellow-900/20">
          <p className="text-sm text-yellow-800 dark:text-yellow-200">
            No meal periods configured. Please set up meal periods in Settings
            before creating a menu.
          </p>
        </div>
      ) : (
        <>
          <div className="flex items-center justify-between">
            <span className="text-sm text-gray-500 dark:text-gray-400">
              {selected.length} of {mealPeriods.length} selected
            </span>
            <div className="flex gap-2">
              <button
                type="button"
                onClick={handleSelectAll}
                className="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400"
              >
                Select all
              </button>
              <span className="text-gray-300 dark:text-gray-600">|</span>
              <button
                type="button"
                onClick={handleClearAll}
                className="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400"
              >
                Clear all
              </button>
            </div>
          </div>

          <div className="grid gap-3 sm:grid-cols-2 lg:grid-cols-3">
            {sortedMealPeriods.map((mealPeriod) => {
              const isSelected = selected.includes(mealPeriod.id)
              return (
                <button
                  key={mealPeriod.id}
                  type="button"
                  onClick={() => handleToggle(mealPeriod.id)}
                  className={cn(
                    'relative flex items-center justify-between rounded-lg border-2 p-4 text-left transition-all',
                    isSelected
                      ? 'border-primary-500 bg-primary-50 dark:border-primary-400 dark:bg-primary-900/20'
                      : 'border-gray-200 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600'
                  )}
                >
                  <span
                    className={cn(
                      'font-medium',
                      isSelected
                        ? 'text-primary-700 dark:text-primary-300'
                        : 'text-gray-900 dark:text-white'
                    )}
                  >
                    {mealPeriod.attributes.name}
                  </span>
                  {isSelected && (
                    <CheckIcon className="h-5 w-5 text-primary-600 dark:text-primary-400" />
                  )}
                </button>
              )
            })}
          </div>
        </>
      )}

      <div className="flex justify-between">
        <Button type="button" variant="secondary" onClick={onBack}>
          Back
        </Button>
        <Button
          type="button"
          onClick={handleContinue}
          disabled={selected.length === 0}
        >
          Continue
        </Button>
      </div>
    </div>
  )
}
