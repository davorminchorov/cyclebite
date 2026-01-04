'use client'

import { CalendarIcon, ClockIcon } from '@heroicons/react/24/outline'
import { useMemo } from 'react'

import { Badge } from '@/components/ui/Badge'
import { Button } from '@/components/ui/Button'
import { useRecipes } from '@/features/catalog/hooks/useRecipes'
import { formatPrice } from '@/features/catalog/utils/formatters'

import type { CycleMenuFormData } from '../schemas'
import type { MealPeriod } from '../types'

import type { DayAssignment } from './MenuBuilder'

interface MenuWizardStep4Props {
  basicInfo: CycleMenuFormData
  mealPeriods: MealPeriod[]
  dayAssignments: DayAssignment[]
  onComplete: () => Promise<void>
  onBack: () => void
  isLoading?: boolean
}

export function MenuWizardStep4({
  basicInfo,
  mealPeriods,
  dayAssignments,
  onComplete,
  onBack,
  isLoading,
}: MenuWizardStep4Props) {
  const { data: recipesData } = useRecipes({ perPage: 100 })
  const recipes = recipesData?.data ?? []

  const getRecipeById = (id: string) => recipes.find((r) => r.id === id)

  const stats = useMemo(() => {
    const totalRecipes = dayAssignments.reduce(
      (acc, day) => acc + day.items.length,
      0
    )
    const daysWithRecipes = dayAssignments.filter(
      (day) => day.items.length > 0
    ).length
    const uniqueRecipeIds = new Set(
      dayAssignments.flatMap((day) => day.items.map((i) => i.recipeId))
    )
    return {
      totalRecipes,
      daysWithRecipes,
      uniqueRecipes: uniqueRecipeIds.size,
    }
  }, [dayAssignments])

  const formatDate = (dateStr: string | null | undefined) => {
    if (!dateStr) return 'Not set'
    return new Date(dateStr).toLocaleDateString('en-US', {
      weekday: 'long',
      month: 'long',
      day: 'numeric',
      year: 'numeric',
    })
  }

  const sortedMealPeriods = [...mealPeriods].sort(
    (a, b) => a.attributes.sortOrder - b.attributes.sortOrder
  )

  return (
    <div className="space-y-6">
      <div>
        <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
          Review Your Menu
        </h2>
        <p className="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Review the menu details before creating. You can edit after creation.
        </p>
      </div>

      {/* Summary Cards */}
      <div className="grid gap-4 sm:grid-cols-3">
        <div className="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/50">
          <dt className="text-sm text-gray-500 dark:text-gray-400">
            Total Recipes Assigned
          </dt>
          <dd className="mt-1 text-2xl font-semibold text-gray-900 dark:text-white">
            {stats.totalRecipes}
          </dd>
        </div>
        <div className="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/50">
          <dt className="text-sm text-gray-500 dark:text-gray-400">
            Days with Recipes
          </dt>
          <dd className="mt-1 text-2xl font-semibold text-gray-900 dark:text-white">
            {stats.daysWithRecipes} / {basicInfo.cycleLengthDays}
          </dd>
        </div>
        <div className="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/50">
          <dt className="text-sm text-gray-500 dark:text-gray-400">
            Unique Recipes
          </dt>
          <dd className="mt-1 text-2xl font-semibold text-gray-900 dark:text-white">
            {stats.uniqueRecipes}
          </dd>
        </div>
      </div>

      {/* Basic Info */}
      <div className="rounded-lg border border-gray-200 dark:border-gray-700">
        <div className="border-b border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-800/50">
          <h3 className="font-medium text-gray-900 dark:text-white">
            Menu Details
          </h3>
        </div>
        <div className="p-4">
          <dl className="grid gap-4 sm:grid-cols-2">
            <div>
              <dt className="text-sm text-gray-500 dark:text-gray-400">Name</dt>
              <dd className="mt-1 font-medium text-gray-900 dark:text-white">
                {basicInfo.name}
              </dd>
            </div>
            <div>
              <dt className="text-sm text-gray-500 dark:text-gray-400">
                Cycle Length
              </dt>
              <dd className="mt-1 flex items-center gap-1 font-medium text-gray-900 dark:text-white">
                <ClockIcon className="h-4 w-4 text-gray-400" />
                {basicInfo.cycleLengthDays} days
              </dd>
            </div>
            <div>
              <dt className="text-sm text-gray-500 dark:text-gray-400">
                Start Date
              </dt>
              <dd className="mt-1 flex items-center gap-1 font-medium text-gray-900 dark:text-white">
                <CalendarIcon className="h-4 w-4 text-gray-400" />
                {formatDate(basicInfo.startsOn)}
              </dd>
            </div>
            <div>
              <dt className="text-sm text-gray-500 dark:text-gray-400">
                Meal Periods
              </dt>
              <dd className="mt-1 flex flex-wrap gap-1">
                {sortedMealPeriods.map((mp) => (
                  <Badge key={mp.id} variant="default" size="sm">
                    {mp.attributes.name}
                  </Badge>
                ))}
              </dd>
            </div>
            {basicInfo.description && (
              <div className="sm:col-span-2">
                <dt className="text-sm text-gray-500 dark:text-gray-400">
                  Description
                </dt>
                <dd className="mt-1 text-gray-900 dark:text-white">
                  {basicInfo.description}
                </dd>
              </div>
            )}
          </dl>
        </div>
      </div>

      {/* Menu Preview */}
      <div className="rounded-lg border border-gray-200 dark:border-gray-700">
        <div className="border-b border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-800/50">
          <h3 className="font-medium text-gray-900 dark:text-white">
            Menu Preview
          </h3>
        </div>
        <div className="max-h-96 overflow-y-auto p-4">
          <div className="space-y-4">
            {Array.from({ length: basicInfo.cycleLengthDays }, (_, i) => i + 1).map(
              (dayNum) => {
                const dayAssignment = dayAssignments.find(
                  (a) => a.dayNumber === dayNum
                )
                const items = dayAssignment?.items ?? []

                if (items.length === 0) {
                  return (
                    <div
                      key={dayNum}
                      className="rounded-lg border border-dashed border-gray-300 p-3 dark:border-gray-600"
                    >
                      <span className="text-sm font-medium text-gray-500 dark:text-gray-400">
                        Day {dayNum} - No recipes
                      </span>
                    </div>
                  )
                }

                return (
                  <div
                    key={dayNum}
                    className="rounded-lg border border-gray-200 dark:border-gray-700"
                  >
                    <div className="border-b border-gray-200 bg-gray-50 px-3 py-2 dark:border-gray-700 dark:bg-gray-800/50">
                      <span className="text-sm font-medium text-gray-900 dark:text-white">
                        Day {dayNum}
                      </span>
                    </div>
                    <div className="divide-y divide-gray-100 dark:divide-gray-700">
                      {sortedMealPeriods.map((mealPeriod) => {
                        const periodItems = items.filter(
                          (i) => i.mealPeriodId === mealPeriod.id
                        )
                        if (periodItems.length === 0) return null

                        return (
                          <div key={mealPeriod.id} className="p-3">
                            <div className="mb-2 text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                              {mealPeriod.attributes.name}
                            </div>
                            <div className="space-y-1">
                              {periodItems.map((item) => {
                                const recipe = getRecipeById(item.recipeId)
                                return (
                                  <div
                                    key={item.recipeId}
                                    className="flex items-center justify-between text-sm"
                                  >
                                    <span className="text-gray-900 dark:text-white">
                                      {recipe?.attributes.name ?? 'Unknown Recipe'}
                                    </span>
                                    <span className="text-gray-500 dark:text-gray-400">
                                      {recipe
                                        ? formatPrice(recipe.attributes.basePrice)
                                        : '-'}
                                    </span>
                                  </div>
                                )
                              })}
                            </div>
                          </div>
                        )
                      })}
                    </div>
                  </div>
                )
              }
            )}
          </div>
        </div>
      </div>

      {/* Warning if incomplete */}
      {stats.daysWithRecipes < basicInfo.cycleLengthDays && (
        <div className="rounded-lg border border-yellow-200 bg-yellow-50 p-4 dark:border-yellow-800 dark:bg-yellow-900/20">
          <p className="text-sm text-yellow-800 dark:text-yellow-200">
            <strong>Note:</strong> Some days don&apos;t have recipes assigned.
            You can continue and add recipes later.
          </p>
        </div>
      )}

      <div className="flex justify-between">
        <Button type="button" variant="secondary" onClick={onBack}>
          Back
        </Button>
        <Button type="button" onClick={onComplete} loading={isLoading}>
          Create Menu
        </Button>
      </div>
    </div>
  )
}
