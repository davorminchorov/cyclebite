'use client'

import {
  PlusIcon,
  XMarkIcon,
  ChevronLeftIcon,
  ChevronRightIcon,
} from '@heroicons/react/24/outline'
import { useState, useCallback } from 'react'

import { Button } from '@/components/ui/Button'
import { Modal } from '@/components/ui/Modal'
import { useRecipes } from '@/features/catalog/hooks/useRecipes'
import { formatPrice } from '@/features/catalog/utils/formatters'
import { cn } from '@/lib/utils/cn'

import type { MealPeriod } from '../types'

import type { DayAssignment, DayAssignmentItem } from './MenuBuilder'

interface MenuWizardStep3Props {
  cycleLengthDays: number
  mealPeriods: MealPeriod[]
  assignments: DayAssignment[]
  onComplete: (assignments: DayAssignment[]) => void
  onBack: () => void
}

export function MenuWizardStep3({
  cycleLengthDays,
  mealPeriods,
  assignments,
  onComplete,
  onBack,
}: MenuWizardStep3Props) {
  const [currentDay, setCurrentDay] = useState(1)
  const [localAssignments, setLocalAssignments] =
    useState<DayAssignment[]>(assignments)
  const [recipeModal, setRecipeModal] = useState<{
    isOpen: boolean
    dayNumber: number
    mealPeriodId: string
  } | null>(null)

  const { data: recipesData } = useRecipes({ perPage: 100 })
  const recipes = recipesData?.data ?? []

  const getCurrentDayAssignment = useCallback(
    (dayNum: number) =>
      localAssignments.find((a) => a.dayNumber === dayNum) ?? {
        dayNumber: dayNum,
        items: [],
      },
    [localAssignments]
  )

  const handleAddRecipe = useCallback(
    (dayNumber: number, mealPeriodId: string, recipeId: string) => {
      setLocalAssignments((prev) => {
        const existing = prev.find((a) => a.dayNumber === dayNumber)
        if (existing) {
          const items = existing.items.filter(
            (i) => i.mealPeriodId !== mealPeriodId || i.recipeId !== recipeId
          )
          const maxSort = Math.max(
            0,
            ...items.filter((i) => i.mealPeriodId === mealPeriodId).map((i) => i.sortOrder)
          )
          return prev.map((a) =>
            a.dayNumber === dayNumber
              ? {
                  ...a,
                  items: [
                    ...items,
                    { mealPeriodId, recipeId, sortOrder: maxSort + 1 },
                  ],
                }
              : a
          )
        }
        return [
          ...prev,
          {
            dayNumber,
            items: [{ mealPeriodId, recipeId, sortOrder: 1 }],
          },
        ]
      })
      setRecipeModal(null)
    },
    []
  )

  const handleRemoveRecipe = useCallback(
    (dayNumber: number, mealPeriodId: string, recipeId: string) => {
      setLocalAssignments((prev) =>
        prev.map((a) =>
          a.dayNumber === dayNumber
            ? {
                ...a,
                items: a.items.filter(
                  (i) =>
                    !(i.mealPeriodId === mealPeriodId && i.recipeId === recipeId)
                ),
              }
            : a
        )
      )
    },
    []
  )

  const handleCopyFromDay = useCallback(
    (sourceDay: number) => {
      const sourceAssignment = getCurrentDayAssignment(sourceDay)
      setLocalAssignments((prev) => {
        const exists = prev.some((a) => a.dayNumber === currentDay)
        if (exists) {
          return prev.map((a) =>
            a.dayNumber === currentDay
              ? { ...a, items: [...sourceAssignment.items] }
              : a
          )
        }
        return [...prev, { dayNumber: currentDay, items: [...sourceAssignment.items] }]
      })
    },
    [currentDay, getCurrentDayAssignment]
  )

  const handleContinue = () => {
    onComplete(localAssignments)
  }

  const currentDayAssignment = getCurrentDayAssignment(currentDay)
  const sortedMealPeriods = [...mealPeriods].sort(
    (a, b) => a.attributes.sortOrder - b.attributes.sortOrder
  )

  const getRecipesForMealPeriod = (mealPeriodId: string): DayAssignmentItem[] =>
    currentDayAssignment.items
      .filter((i) => i.mealPeriodId === mealPeriodId)
      .sort((a, b) => a.sortOrder - b.sortOrder)

  const getRecipeById = (id: string) => recipes.find((r) => r.id === id)

  const totalAssignments = localAssignments.reduce(
    (acc, day) => acc + day.items.length,
    0
  )

  return (
    <div className="space-y-6">
      <div>
        <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
          Assign Recipes
        </h2>
        <p className="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Add recipes to each day and meal period. Total assignments:{' '}
          {totalAssignments}
        </p>
      </div>

      {/* Day Navigation */}
      <div className="flex items-center justify-between rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/50">
        <Button
          type="button"
          variant="secondary"
          size="sm"
          onClick={() => setCurrentDay((prev) => Math.max(1, prev - 1))}
          disabled={currentDay === 1}
        >
          <ChevronLeftIcon className="h-4 w-4" />
        </Button>

        <div className="flex items-center gap-2">
          <span className="text-lg font-semibold text-gray-900 dark:text-white">
            Day {currentDay}
          </span>
          <span className="text-sm text-gray-500 dark:text-gray-400">
            of {cycleLengthDays}
          </span>
        </div>

        <Button
          type="button"
          variant="secondary"
          size="sm"
          onClick={() =>
            setCurrentDay((prev) => Math.min(cycleLengthDays, prev + 1))
          }
          disabled={currentDay === cycleLengthDays}
        >
          <ChevronRightIcon className="h-4 w-4" />
        </Button>
      </div>

      {/* Quick Actions */}
      {currentDay > 1 && (
        <div className="flex items-center gap-2 text-sm">
          <span className="text-gray-500 dark:text-gray-400">Copy from:</span>
          {Array.from({ length: currentDay - 1 }, (_, i) => i + 1).map((day) => (
            <button
              key={day}
              type="button"
              onClick={() => handleCopyFromDay(day)}
              className="rounded bg-gray-100 px-2 py-1 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600"
            >
              Day {day}
            </button>
          ))}
        </div>
      )}

      {/* Meal Period Slots */}
      <div className="space-y-4">
        {sortedMealPeriods.map((mealPeriod) => {
          const items = getRecipesForMealPeriod(mealPeriod.id)
          return (
            <div
              key={mealPeriod.id}
              className="rounded-lg border border-gray-200 dark:border-gray-700"
            >
              <div className="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-800/50">
                <h3 className="font-medium text-gray-900 dark:text-white">
                  {mealPeriod.attributes.name}
                </h3>
                <Button
                  type="button"
                  size="sm"
                  variant="secondary"
                  onClick={() =>
                    setRecipeModal({
                      isOpen: true,
                      dayNumber: currentDay,
                      mealPeriodId: mealPeriod.id,
                    })
                  }
                >
                  <PlusIcon className="-ml-1 mr-1 h-4 w-4" />
                  Add Recipe
                </Button>
              </div>

              <div className="p-4">
                {items.length === 0 ? (
                  <p className="py-2 text-center text-sm text-gray-500 dark:text-gray-400">
                    No recipes assigned
                  </p>
                ) : (
                  <div className="space-y-2">
                    {items.map((item) => {
                      const recipe = getRecipeById(item.recipeId)
                      if (!recipe) return null
                      return (
                        <div
                          key={item.recipeId}
                          className="flex items-center justify-between rounded-lg bg-gray-50 px-3 py-2 dark:bg-gray-800"
                        >
                          <div>
                            <span className="font-medium text-gray-900 dark:text-white">
                              {recipe.attributes.name}
                            </span>
                            <span className="ml-2 text-sm text-gray-500 dark:text-gray-400">
                              {formatPrice(recipe.attributes.basePrice)}
                            </span>
                          </div>
                          <button
                            type="button"
                            onClick={() =>
                              handleRemoveRecipe(
                                currentDay,
                                mealPeriod.id,
                                item.recipeId
                              )
                            }
                            className="rounded p-1 text-gray-400 hover:bg-gray-200 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                          >
                            <XMarkIcon className="h-4 w-4" />
                          </button>
                        </div>
                      )
                    })}
                  </div>
                )}
              </div>
            </div>
          )
        })}
      </div>

      {/* Day Progress */}
      <div className="flex flex-wrap gap-1">
        {Array.from({ length: cycleLengthDays }, (_, i) => i + 1).map((day) => {
          const hasItems = localAssignments.some(
            (a) => a.dayNumber === day && a.items.length > 0
          )
          return (
            <button
              key={day}
              type="button"
              onClick={() => setCurrentDay(day)}
              className={cn(
                'h-8 w-8 rounded text-sm font-medium transition-colors',
                day === currentDay
                  ? 'bg-primary-600 text-white'
                  : hasItems
                    ? 'bg-success/20 text-success hover:bg-success/30'
                    : 'bg-gray-100 text-gray-600 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
              )}
            >
              {day}
            </button>
          )
        })}
      </div>

      <div className="flex justify-between">
        <Button type="button" variant="secondary" onClick={onBack}>
          Back
        </Button>
        <Button type="button" onClick={handleContinue}>
          Continue
        </Button>
      </div>

      {/* Recipe Selection Modal */}
      <Modal
        open={!!recipeModal?.isOpen}
        onClose={() => setRecipeModal(null)}
        title="Select Recipe"
      >
        <div className="max-h-96 space-y-2 overflow-y-auto">
          {recipes.length === 0 ? (
            <p className="py-4 text-center text-sm text-gray-500 dark:text-gray-400">
              No recipes available. Create recipes first.
            </p>
          ) : (
            recipes.map((recipe) => (
              <button
                key={recipe.id}
                type="button"
                onClick={() =>
                  recipeModal &&
                  handleAddRecipe(
                    recipeModal.dayNumber,
                    recipeModal.mealPeriodId,
                    recipe.id
                  )
                }
                className="flex w-full items-center justify-between rounded-lg border border-gray-200 p-3 text-left hover:bg-gray-50 dark:border-gray-700 dark:hover:bg-gray-800"
              >
                <div>
                  <span className="font-medium text-gray-900 dark:text-white">
                    {recipe.attributes.name}
                  </span>
                  {recipe.attributes.description && (
                    <p className="mt-0.5 text-sm text-gray-500 dark:text-gray-400 line-clamp-1">
                      {recipe.attributes.description}
                    </p>
                  )}
                </div>
                <span className="ml-4 text-sm font-medium text-gray-700 dark:text-gray-300">
                  {formatPrice(recipe.attributes.basePrice)}
                </span>
              </button>
            ))
          )}
        </div>
      </Modal>
    </div>
  )
}
