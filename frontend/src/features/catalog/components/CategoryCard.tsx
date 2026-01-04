'use client'

import { PencilIcon, TrashIcon, Bars3Icon } from '@heroicons/react/24/outline'

import { Badge } from '@/components/ui/Badge'
import { Button } from '@/components/ui/Button'
import { cn } from '@/lib/utils/cn'

import type { Category } from '../types'

export interface CategoryCardProps {
  category: Category
  onEdit?: (category: Category) => void
  onDelete?: (category: Category) => void
  isDragging?: boolean
  dragHandleProps?: Record<string, unknown>
}

export function CategoryCard({
  category,
  onEdit,
  onDelete,
  isDragging,
  dragHandleProps,
}: CategoryCardProps) {
  const { name, description, isActive, recipeCount } = category.attributes

  return (
    <div
      className={cn(
        'flex items-center gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm',
        'dark:border-gray-700 dark:bg-gray-800',
        'transition-shadow hover:shadow-md',
        isDragging && 'shadow-lg ring-2 ring-primary-500'
      )}
    >
      {dragHandleProps && (
        <button
          type="button"
          className="cursor-grab text-gray-400 hover:text-gray-600 dark:hover:text-gray-300"
          {...dragHandleProps}
        >
          <Bars3Icon className="h-5 w-5" />
        </button>
      )}

      <div className="min-w-0 flex-1">
        <div className="flex items-center gap-2">
          <h3 className="truncate text-base font-medium text-gray-900 dark:text-white">
            {name}
          </h3>
          <Badge variant={isActive ? 'success' : 'default'} size="sm">
            {isActive ? 'Active' : 'Inactive'}
          </Badge>
        </div>

        {description && (
          <p className="mt-1 truncate text-sm text-gray-500 dark:text-gray-400">
            {description}
          </p>
        )}

        {recipeCount !== undefined && (
          <p className="mt-1 text-xs text-gray-400 dark:text-gray-500">
            {recipeCount} {recipeCount === 1 ? 'recipe' : 'recipes'}
          </p>
        )}
      </div>

      <div className="flex shrink-0 items-center gap-2">
        {onEdit && (
          <Button
            variant="ghost"
            size="sm"
            onClick={() => onEdit(category)}
            aria-label={`Edit ${name}`}
          >
            <PencilIcon className="h-4 w-4" />
          </Button>
        )}
        {onDelete && (
          <Button
            variant="ghost"
            size="sm"
            onClick={() => onDelete(category)}
            aria-label={`Delete ${name}`}
          >
            <TrashIcon className="h-4 w-4 text-error" />
          </Button>
        )}
      </div>
    </div>
  )
}
