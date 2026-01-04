'use client'

import { zodResolver } from '@hookform/resolvers/zod'
import { useForm } from 'react-hook-form'

import { Button } from '@/components/ui/Button'

import { cycleMenuSchema, type CycleMenuFormData } from '../schemas'

interface MenuWizardStep1Props {
  initialData: CycleMenuFormData
  onComplete: (data: CycleMenuFormData) => void
}

export function MenuWizardStep1({ initialData, onComplete }: MenuWizardStep1Props) {
  const {
    register,
    handleSubmit,
    formState: { errors },
  } = useForm<CycleMenuFormData>({
    resolver: zodResolver(cycleMenuSchema),
    defaultValues: initialData,
  })

  const handleFormSubmit = handleSubmit((data) => {
    onComplete(data)
  })

  return (
    <form onSubmit={handleFormSubmit} className="space-y-6">
      <div>
        <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
          Basic Information
        </h2>
        <p className="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Set up the basic details for your cycle menu.
        </p>
      </div>

      <div className="grid gap-6 md:grid-cols-2">
        <div className="md:col-span-2">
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
            placeholder="e.g., Summer Menu 2026"
          />
          {errors.name && (
            <p className="mt-1 text-sm text-error">{errors.name.message}</p>
          )}
        </div>

        <div className="md:col-span-2">
          <label
            htmlFor="description"
            className="block text-sm font-medium text-gray-700 dark:text-gray-200"
          >
            Description{' '}
            <span className="font-normal text-gray-400">(optional)</span>
          </label>
          <textarea
            id="description"
            {...register('description')}
            rows={3}
            className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            placeholder="Describe your menu..."
          />
          {errors.description && (
            <p className="mt-1 text-sm text-error">{errors.description.message}</p>
          )}
        </div>

        <div>
          <label
            htmlFor="cycleLengthDays"
            className="block text-sm font-medium text-gray-700 dark:text-gray-200"
          >
            Cycle Length (days)
          </label>
          <select
            id="cycleLengthDays"
            {...register('cycleLengthDays', { valueAsNumber: true })}
            className="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          >
            <option value={7}>1 week (7 days)</option>
            <option value={14}>2 weeks (14 days)</option>
            <option value={21}>3 weeks (21 days)</option>
            <option value={28}>4 weeks (28 days)</option>
            <option value={5}>5 days (weekdays)</option>
            <option value={10}>10 days</option>
          </select>
          {errors.cycleLengthDays && (
            <p className="mt-1 text-sm text-error">
              {errors.cycleLengthDays.message}
            </p>
          )}
          <p className="mt-1 text-xs text-gray-500 dark:text-gray-400">
            The menu will repeat after this many days
          </p>
        </div>

        <div>
          <label
            htmlFor="startsOn"
            className="block text-sm font-medium text-gray-700 dark:text-gray-200"
          >
            Start Date{' '}
            <span className="font-normal text-gray-400">(optional)</span>
          </label>
          <input
            type="date"
            id="startsOn"
            {...register('startsOn')}
            className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          />
          {errors.startsOn && (
            <p className="mt-1 text-sm text-error">{errors.startsOn.message}</p>
          )}
          <p className="mt-1 text-xs text-gray-500 dark:text-gray-400">
            When should this menu cycle begin?
          </p>
        </div>
      </div>

      <div className="flex justify-end">
        <Button type="submit">Continue</Button>
      </div>
    </form>
  )
}
