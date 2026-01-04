'use client'

import {
  PlusIcon,
  TrashIcon,
  Bars3Icon,
} from '@heroicons/react/24/outline'
import { zodResolver } from '@hookform/resolvers/zod'
import { useState, useCallback } from 'react'
import { useForm, useFieldArray } from 'react-hook-form'

import { EmptyState } from '@/components/feedback/EmptyState'
import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'
import { Button } from '@/components/ui/Button'
import { Card } from '@/components/ui/Card'
import {
  useMealPeriods,
  useUpdateMealPeriods,
} from '@/features/menu-planning/hooks/useMealPeriods'
import {
  mealPeriodsConfigSchema,
  type MealPeriodsConfigFormData,
} from '@/features/menu-planning/schemas'

export function MealPeriodList() {
  const { data, isLoading, isError } = useMealPeriods()
  const updateMealPeriods = useUpdateMealPeriods()
  const [hasChanges, setHasChanges] = useState(false)

  const mealPeriods = Array.isArray(data?.data) ? data.data : []

  const {
    register,
    control,
    handleSubmit,
    formState: { errors },
    reset,
  } = useForm<MealPeriodsConfigFormData>({
    resolver: zodResolver(mealPeriodsConfigSchema),
    defaultValues: {
      mealPeriods: mealPeriods.map((mp) => ({
        id: mp.id,
        name: mp.attributes.name,
        sortOrder: mp.attributes.sortOrder,
      })),
    },
    values: {
      mealPeriods: mealPeriods.map((mp) => ({
        id: mp.id,
        name: mp.attributes.name,
        sortOrder: mp.attributes.sortOrder,
      })),
    },
  })

  const { fields, append, remove, move } = useFieldArray({
    control,
    name: 'mealPeriods',
  })

  const handleAddPeriod = useCallback(() => {
    append({
      name: '',
      sortOrder: fields.length,
    })
    setHasChanges(true)
  }, [append, fields.length])

  const handleRemove = useCallback(
    (index: number) => {
      remove(index)
      setHasChanges(true)
    },
    [remove]
  )

  const handleMoveUp = useCallback(
    (index: number) => {
      if (index > 0) {
        move(index, index - 1)
        setHasChanges(true)
      }
    },
    [move]
  )

  const handleMoveDown = useCallback(
    (index: number) => {
      if (index < fields.length - 1) {
        move(index, index + 1)
        setHasChanges(true)
      }
    },
    [move, fields.length]
  )

  const handleFormChange = useCallback(() => {
    setHasChanges(true)
  }, [])

  const handleCancel = useCallback(() => {
    reset()
    setHasChanges(false)
  }, [reset])

  const onSubmit = handleSubmit(async (formData) => {
    await updateMealPeriods.mutateAsync({
      mealPeriods: formData.mealPeriods.map((mp, index) => ({
        id: mp.id,
        name: mp.name,
        sortOrder: index,
      })),
    })
    setHasChanges(false)
  })

  if (isLoading) {
    return (
      <div className="flex items-center justify-center py-12">
        <LoadingSpinner size="lg" />
      </div>
    )
  }

  if (isError) {
    return (
      <div className="rounded-lg border border-red-200 bg-red-50 p-4 text-center dark:border-red-800 dark:bg-red-900/20">
        <p className="text-sm text-error">
          Failed to load meal periods. Please try again.
        </p>
      </div>
    )
  }

  return (
    <form onSubmit={onSubmit} className="space-y-6">
      <div className="flex items-center justify-between">
        <div>
          <p className="text-sm text-gray-500 dark:text-gray-400">
            Define the meal periods for your menu cycles (e.g., Breakfast, Lunch, Dinner).
          </p>
        </div>
        <Button type="button" variant="secondary" onClick={handleAddPeriod}>
          <PlusIcon className="-ml-1 mr-2 h-4 w-4" />
          Add Period
        </Button>
      </div>

      {fields.length === 0 ? (
        <EmptyState
          icon={<Bars3Icon className="h-12 w-12" />}
          title="No meal periods"
          description="Add meal periods to organize your menus by time of day."
          action={{
            label: 'Add Meal Period',
            onClick: handleAddPeriod,
          }}
        />
      ) : (
        <Card padding="none">
          <ul className="divide-y divide-gray-200 dark:divide-gray-700">
            {fields.map((field, index) => (
              <li
                key={field.id}
                className="flex items-center gap-4 p-4"
              >
                <div className="flex flex-col gap-1">
                  <button
                    type="button"
                    onClick={() => handleMoveUp(index)}
                    disabled={index === 0}
                    className="rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 disabled:opacity-30 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                  >
                    <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 15l7-7 7 7" />
                    </svg>
                  </button>
                  <button
                    type="button"
                    onClick={() => handleMoveDown(index)}
                    disabled={index === fields.length - 1}
                    className="rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 disabled:opacity-30 dark:hover:bg-gray-700 dark:hover:text-gray-200"
                  >
                    <svg className="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                      <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M19 9l-7 7-7-7" />
                    </svg>
                  </button>
                </div>

                <span className="w-8 text-center text-sm font-medium text-gray-400">
                  {index + 1}
                </span>

                <div className="flex-1">
                  <input
                    type="text"
                    {...register(`mealPeriods.${index}.name`)}
                    onChange={(e) => {
                      register(`mealPeriods.${index}.name`).onChange(e)
                      handleFormChange()
                    }}
                    placeholder="e.g., Breakfast, Lunch, Dinner"
                    className="w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                  />
                  {errors.mealPeriods?.[index]?.name && (
                    <p className="mt-1 text-sm text-error">
                      {errors.mealPeriods[index]?.name?.message}
                    </p>
                  )}
                </div>

                <button
                  type="button"
                  onClick={() => handleRemove(index)}
                  className="rounded p-2 text-gray-400 hover:bg-red-50 hover:text-error dark:hover:bg-red-900/20"
                >
                  <TrashIcon className="h-5 w-5" />
                </button>
              </li>
            ))}
          </ul>
        </Card>
      )}

      {errors.mealPeriods?.message && (
        <p className="text-sm text-error">{errors.mealPeriods.message}</p>
      )}

      {hasChanges && (
        <div className="flex items-center justify-end gap-3 rounded-lg border border-yellow-200 bg-yellow-50 p-4 dark:border-yellow-800 dark:bg-yellow-900/20">
          <span className="text-sm text-yellow-800 dark:text-yellow-200">
            You have unsaved changes
          </span>
          <Button type="button" variant="secondary" onClick={handleCancel}>
            Cancel
          </Button>
          <Button type="submit" loading={updateMealPeriods.isPending}>
            Save Changes
          </Button>
        </div>
      )}
    </form>
  )
}
