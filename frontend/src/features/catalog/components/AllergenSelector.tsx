'use client'

import { ExclamationTriangleIcon } from '@heroicons/react/24/outline'

import { cn } from '@/lib/utils/cn'

import type { Allergen } from '../types'
import { ALLERGENS, formatAllergen } from '../utils/formatters'

export interface AllergenSelectorProps {
  value: Allergen[]
  onChange: (allergens: Allergen[]) => void
  error?: string
  className?: string
}

export function AllergenSelector({
  value,
  onChange,
  error,
  className,
}: AllergenSelectorProps) {
  const toggleAllergen = (allergen: Allergen) => {
    if (value.includes(allergen)) {
      onChange(value.filter((a) => a !== allergen))
    } else {
      onChange([...value, allergen])
    }
  }

  return (
    <div className={cn('space-y-2', className)}>
      <div className="flex items-center gap-2">
        <label className="block text-sm font-medium text-gray-700 dark:text-gray-200">
          Allergens
        </label>
        <ExclamationTriangleIcon className="h-4 w-4 text-warning" />
      </div>
      <p className="text-sm text-gray-500 dark:text-gray-400">
        Select all allergens present in this recipe
      </p>

      <div className="flex flex-wrap gap-2">
        {ALLERGENS.map((allergen) => {
          const isSelected = value.includes(allergen)
          return (
            <button
              key={allergen}
              type="button"
              onClick={() => toggleAllergen(allergen)}
              className={cn(
                'rounded-full px-3 py-1.5 text-sm font-medium transition-colors',
                isSelected
                  ? 'bg-red-100 text-red-700 ring-1 ring-red-300 dark:bg-red-900/50 dark:text-red-300 dark:ring-red-700'
                  : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
              )}
            >
              {formatAllergen(allergen)}
            </button>
          )
        })}
      </div>

      {value.length > 0 && (
        <p className="text-sm text-red-600 dark:text-red-400">
          {value.length} allergen{value.length === 1 ? '' : 's'} selected
        </p>
      )}

      {error && <p className="text-sm text-error">{error}</p>}
    </div>
  )
}
