'use client'

import { zodResolver } from '@hookform/resolvers/zod'
import { useForm } from 'react-hook-form'

import { Button } from '@/components/ui/Button'

import { menuSchema, type MenuFormData } from '../schemas'
import type { MenuInfo } from '../types'

interface MenuStepProps {
  onSubmit: (data: Omit<MenuInfo, 'id'>) => Promise<void>
  onBack: () => void
  isLoading?: boolean
}

const cycleLengthOptions = [
  { value: 7, label: '1 week (7 days)' },
  { value: 14, label: '2 weeks (14 days)' },
  { value: 21, label: '3 weeks (21 days)' },
  { value: 28, label: '4 weeks (28 days)' },
]

export function MenuStep({ onSubmit, onBack, isLoading }: MenuStepProps) {
  // Default to tomorrow for start date
  const tomorrow = new Date()
  tomorrow.setDate(tomorrow.getDate() + 1)
  const defaultStartDate = tomorrow.toISOString().split('T')[0]

  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<MenuFormData>({
    resolver: zodResolver(menuSchema),
    defaultValues: {
      cycleLengthDays: 7,
      startsOn: defaultStartDate,
    },
  })

  return (
    <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
      <div>
        <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
          Create your first menu
        </h2>
        <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
          A cycle menu rotates through a set number of days before repeating
        </p>
      </div>

      <div className="space-y-4">
        <div>
          <label
            htmlFor="name"
            className="block text-sm font-medium text-gray-700 dark:text-gray-200"
          >
            Menu Name
          </label>
          <input
            type="text"
            id="name"
            {...register('name')}
            className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            placeholder="e.g., Weekly Lunch Menu"
          />
          {errors.name && (
            <p className="mt-1 text-sm text-error">{errors.name.message}</p>
          )}
        </div>

        <div>
          <label
            htmlFor="description"
            className="block text-sm font-medium text-gray-700 dark:text-gray-200"
          >
            Description <span className="text-gray-400">(optional)</span>
          </label>
          <textarea
            id="description"
            {...register('description')}
            rows={2}
            className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            placeholder="Brief description of this menu"
          />
          {errors.description && (
            <p className="mt-1 text-sm text-error">{errors.description.message}</p>
          )}
        </div>

        <div className="grid grid-cols-2 gap-4">
          <div>
            <label
              htmlFor="cycleLengthDays"
              className="block text-sm font-medium text-gray-700 dark:text-gray-200"
            >
              Cycle Length
            </label>
            <select
              id="cycleLengthDays"
              {...register('cycleLengthDays', { valueAsNumber: true })}
              className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >
              {cycleLengthOptions.map((option) => (
                <option key={option.value} value={option.value}>
                  {option.label}
                </option>
              ))}
            </select>
            {errors.cycleLengthDays && (
              <p className="mt-1 text-sm text-error">{errors.cycleLengthDays.message}</p>
            )}
          </div>

          <div>
            <label
              htmlFor="startsOn"
              className="block text-sm font-medium text-gray-700 dark:text-gray-200"
            >
              Start Date
            </label>
            <input
              type="date"
              id="startsOn"
              {...register('startsOn')}
              min={defaultStartDate}
              className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            />
            {errors.startsOn && (
              <p className="mt-1 text-sm text-error">{errors.startsOn.message}</p>
            )}
          </div>
        </div>
      </div>

      <div className="rounded-md bg-gray-50 p-4 dark:bg-gray-700/50">
        <p className="text-sm text-gray-600 dark:text-gray-400">
          <strong>Tip:</strong> After onboarding, you&apos;ll be able to assign recipes to
          specific days and meal periods in your menu.
        </p>
      </div>

      <div className="flex justify-between pt-4">
        <Button type="button" variant="ghost" onClick={onBack}>
          Back
        </Button>
        <Button type="submit" loading={isLoading}>
          Continue
        </Button>
      </div>
    </form>
  )
}
