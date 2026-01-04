'use client'

import { useState } from 'react'

import { Button } from '@/components/ui/Button'
import { cn } from '@/lib/utils/cn'

import type { PauseBehavior } from '../types'

interface PauseMenuFormProps {
  onSubmit: (pauseBehavior: PauseBehavior) => void
  onCancel: () => void
  isLoading?: boolean
}

const pauseBehaviorOptions: Array<{
  value: PauseBehavior
  label: string
  description: string
}> = [
  {
    value: 'skip',
    label: 'Skip',
    description: 'Paused days are skipped, cycle resumes where it left off',
  },
  {
    value: 'reset',
    label: 'Reset',
    description: 'After pause, cycle restarts from Day 1',
  },
  {
    value: 'hold',
    label: 'Hold',
    description: 'Pause freezes position, same menu continues after unpause',
  },
]

export function PauseMenuForm({ onSubmit, onCancel, isLoading }: PauseMenuFormProps) {
  const [selectedBehavior, setSelectedBehavior] = useState<PauseBehavior>('skip')

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    onSubmit(selectedBehavior)
  }

  return (
    <form onSubmit={handleSubmit} className="space-y-6">
      <p className="text-sm text-gray-600 dark:text-gray-300">
        Choose how the menu should behave when it resumes after being paused.
      </p>

      <div className="space-y-3">
        {pauseBehaviorOptions.map((option) => (
          <label
            key={option.value}
            className={cn(
              'flex cursor-pointer items-start gap-3 rounded-lg border p-4 transition-colors',
              selectedBehavior === option.value
                ? 'border-primary-500 bg-primary-50 dark:border-primary-400 dark:bg-primary-900/20'
                : 'border-gray-200 hover:border-gray-300 dark:border-gray-700 dark:hover:border-gray-600'
            )}
          >
            <input
              type="radio"
              name="pauseBehavior"
              value={option.value}
              checked={selectedBehavior === option.value}
              onChange={() => setSelectedBehavior(option.value)}
              className="mt-1 h-4 w-4 border-gray-300 text-primary-600 focus:ring-primary-500"
            />
            <div>
              <span className="block font-medium text-gray-900 dark:text-white">
                {option.label}
              </span>
              <span className="text-sm text-gray-500 dark:text-gray-400">
                {option.description}
              </span>
            </div>
          </label>
        ))}
      </div>

      <div className="flex justify-end gap-3">
        <Button type="button" variant="secondary" onClick={onCancel}>
          Cancel
        </Button>
        <Button type="submit" variant="danger" loading={isLoading}>
          Pause Menu
        </Button>
      </div>
    </form>
  )
}
