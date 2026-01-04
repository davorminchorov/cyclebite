'use client'

import { CheckIcon } from '@heroicons/react/24/outline'

import { cn } from '@/lib/utils/cn'

import type { DietaryTag } from '../types'
import { DIETARY_TAGS, formatDietaryTag } from '../utils/formatters'

export interface DietaryTagSelectorProps {
  value: DietaryTag[]
  onChange: (tags: DietaryTag[]) => void
  error?: string
  className?: string
}

export function DietaryTagSelector({
  value,
  onChange,
  error,
  className,
}: DietaryTagSelectorProps) {
  const toggleTag = (tag: DietaryTag) => {
    if (value.includes(tag)) {
      onChange(value.filter((t) => t !== tag))
    } else {
      onChange([...value, tag])
    }
  }

  return (
    <div className={cn('space-y-2', className)}>
      <label className="block text-sm font-medium text-gray-700 dark:text-gray-200">
        Dietary Tags
      </label>
      <p className="text-sm text-gray-500 dark:text-gray-400">
        Mark applicable dietary categories for this recipe
      </p>

      <div className="flex flex-wrap gap-2">
        {DIETARY_TAGS.map((tag) => {
          const isSelected = value.includes(tag)
          return (
            <button
              key={tag}
              type="button"
              onClick={() => toggleTag(tag)}
              className={cn(
                'inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-sm font-medium transition-colors',
                isSelected
                  ? 'bg-green-100 text-green-700 ring-1 ring-green-300 dark:bg-green-900/50 dark:text-green-300 dark:ring-green-700'
                  : 'bg-gray-100 text-gray-700 hover:bg-gray-200 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
              )}
            >
              {isSelected && <CheckIcon className="h-3.5 w-3.5" />}
              {formatDietaryTag(tag)}
            </button>
          )
        })}
      </div>

      {value.length > 0 && (
        <p className="text-sm text-green-600 dark:text-green-400">
          {value.length} tag{value.length === 1 ? '' : 's'} selected
        </p>
      )}

      {error && <p className="text-sm text-error">{error}</p>}
    </div>
  )
}
