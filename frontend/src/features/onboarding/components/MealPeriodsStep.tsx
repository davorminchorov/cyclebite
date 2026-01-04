'use client'

import { PlusIcon, TrashIcon, Bars3Icon } from '@heroicons/react/24/outline'
import { useState } from 'react'

import { Button } from '@/components/ui/Button'

import type { MealPeriod } from '../types'

const defaultMealPeriods: MealPeriod[] = [
  { name: 'Breakfast', sortOrder: 0 },
  { name: 'Lunch', sortOrder: 1 },
  { name: 'Dinner', sortOrder: 2 },
]

interface MealPeriodsStepProps {
  onSubmit: (periods: MealPeriod[]) => Promise<void>
  onBack: () => void
  isLoading?: boolean
}

export function MealPeriodsStep({ onSubmit, onBack, isLoading }: MealPeriodsStepProps) {
  const [periods, setPeriods] = useState<MealPeriod[]>(defaultMealPeriods)
  const [newPeriod, setNewPeriod] = useState('')
  const [error, setError] = useState<string | null>(null)

  const handleAddPeriod = () => {
    if (!newPeriod.trim()) return

    if (periods.some((p) => p.name.toLowerCase() === newPeriod.trim().toLowerCase())) {
      setError('A meal period with this name already exists')
      return
    }

    setPeriods((prev) => [...prev, { name: newPeriod.trim(), sortOrder: prev.length }])
    setNewPeriod('')
    setError(null)
  }

  const handleRemovePeriod = (index: number) => {
    setPeriods((prev) => prev.filter((_, i) => i !== index).map((p, i) => ({ ...p, sortOrder: i })))
  }

  const handleSubmit = () => {
    if (periods.length === 0) {
      setError('You need at least one meal period')
      return
    }
    onSubmit(periods)
  }

  return (
    <div className="space-y-6">
      <div>
        <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
          Configure your meal periods
        </h2>
        <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
          These are the different meal times you serve. You can add more later.
        </p>
      </div>

      {/* Current Periods */}
      <div className="space-y-2">
        {periods.map((period, index) => (
          <div
            key={index}
            className="flex items-center justify-between rounded-md border border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-700/50"
          >
            <div className="flex items-center gap-3">
              <Bars3Icon className="h-5 w-5 text-gray-400 cursor-move" />
              <span className="text-sm font-medium text-gray-900 dark:text-white">
                {period.name}
              </span>
            </div>
            <button
              type="button"
              onClick={() => handleRemovePeriod(index)}
              className="text-gray-400 hover:text-error"
              disabled={periods.length <= 1}
            >
              <TrashIcon className="h-5 w-5" />
            </button>
          </div>
        ))}
      </div>

      {/* Add New Period */}
      <div className="flex gap-2">
        <input
          type="text"
          value={newPeriod}
          onChange={(e) => setNewPeriod(e.target.value)}
          onKeyDown={(e) => e.key === 'Enter' && (e.preventDefault(), handleAddPeriod())}
          placeholder="Add meal period (e.g., Snack, Brunch)"
          className="flex-1 rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
        />
        <Button type="button" variant="secondary" onClick={handleAddPeriod}>
          <PlusIcon className="h-5 w-5" />
        </Button>
      </div>

      {error && <p className="text-sm text-error">{error}</p>}

      <div className="flex justify-between pt-4">
        <Button type="button" variant="ghost" onClick={onBack}>
          Back
        </Button>
        <Button type="button" onClick={handleSubmit} loading={isLoading}>
          Continue
        </Button>
      </div>
    </div>
  )
}
