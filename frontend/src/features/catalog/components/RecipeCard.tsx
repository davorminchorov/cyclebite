'use client'

import {
  ClockIcon,
  PencilIcon,
  TrashIcon,
  EyeIcon,
} from '@heroicons/react/24/outline'
import Image from 'next/image'
import Link from 'next/link'

import { Badge } from '@/components/ui/Badge'
import { Button } from '@/components/ui/Button'
import { cn } from '@/lib/utils/cn'

import type { Recipe } from '../types'
import { formatPrice, formatDietaryTag } from '../utils/formatters'

export interface RecipeCardProps {
  recipe: Recipe
  categoryName?: string
  onEdit?: (recipe: Recipe) => void
  onDelete?: (recipe: Recipe) => void
  viewMode?: 'grid' | 'list'
}

export function RecipeCard({
  recipe,
  categoryName,
  onEdit,
  onDelete,
  viewMode = 'grid',
}: RecipeCardProps) {
  const {
    name,
    description,
    basePrice,
    isActive,
    preparationTime,
    imageUrl,
    dietaryTags = [],
    allergens = [],
  } = recipe.attributes

  if (viewMode === 'list') {
    return (
      <div
        className={cn(
          'flex items-center gap-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm',
          'dark:border-gray-700 dark:bg-gray-800',
          'transition-shadow hover:shadow-md'
        )}
      >
        <div className="relative h-16 w-16 shrink-0 overflow-hidden rounded-md bg-gray-100 dark:bg-gray-700">
          {imageUrl ? (
            <Image
              src={imageUrl}
              alt={name}
              fill
              className="object-cover"
              sizes="64px"
            />
          ) : (
            <div className="flex h-full w-full items-center justify-center text-gray-400">
              <span className="text-2xl">🍽️</span>
            </div>
          )}
        </div>

        <div className="min-w-0 flex-1">
          <div className="flex items-center gap-2">
            <h3 className="truncate text-base font-medium text-gray-900 dark:text-white">
              {name}
            </h3>
            <Badge variant={isActive ? 'success' : 'default'} size="sm">
              {isActive ? 'Active' : 'Inactive'}
            </Badge>
          </div>

          <div className="mt-1 flex items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
            <span className="font-medium text-gray-900 dark:text-white">
              {formatPrice(basePrice)}
            </span>
            {categoryName && <span>{categoryName}</span>}
            {preparationTime && (
              <span className="flex items-center gap-1">
                <ClockIcon className="h-3.5 w-3.5" />
                {preparationTime} min
              </span>
            )}
          </div>

          {dietaryTags.length > 0 && (
            <div className="mt-2 flex flex-wrap gap-1">
              {dietaryTags.slice(0, 3).map((tag) => (
                <Badge key={tag} variant="info" size="sm">
                  {formatDietaryTag(tag)}
                </Badge>
              ))}
              {dietaryTags.length > 3 && (
                <Badge variant="default" size="sm">
                  +{dietaryTags.length - 3}
                </Badge>
              )}
            </div>
          )}
        </div>

        <div className="flex shrink-0 items-center gap-2">
          <Link href={`/recipes/${recipe.id}`}>
            <Button variant="ghost" size="sm" aria-label={`View ${name}`}>
              <EyeIcon className="h-4 w-4" />
            </Button>
          </Link>
          {onEdit && (
            <Button
              variant="ghost"
              size="sm"
              onClick={() => onEdit(recipe)}
              aria-label={`Edit ${name}`}
            >
              <PencilIcon className="h-4 w-4" />
            </Button>
          )}
          {onDelete && (
            <Button
              variant="ghost"
              size="sm"
              onClick={() => onDelete(recipe)}
              aria-label={`Delete ${name}`}
            >
              <TrashIcon className="h-4 w-4 text-error" />
            </Button>
          )}
        </div>
      </div>
    )
  }

  return (
    <div
      className={cn(
        'group flex flex-col overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm',
        'dark:border-gray-700 dark:bg-gray-800',
        'transition-shadow hover:shadow-md'
      )}
    >
      <Link href={`/recipes/${recipe.id}`} className="block">
        <div className="relative aspect-[4/3] overflow-hidden bg-gray-100 dark:bg-gray-700">
          {imageUrl ? (
            <Image
              src={imageUrl}
              alt={name}
              fill
              className="object-cover transition-transform group-hover:scale-105"
              sizes="(max-width: 640px) 100vw, (max-width: 1024px) 50vw, 33vw"
            />
          ) : (
            <div className="flex h-full w-full items-center justify-center text-gray-400">
              <span className="text-5xl">🍽️</span>
            </div>
          )}

          <div className="absolute right-2 top-2">
            <Badge variant={isActive ? 'success' : 'default'} size="sm">
              {isActive ? 'Active' : 'Inactive'}
            </Badge>
          </div>

          {allergens.length > 0 && (
            <div className="absolute bottom-2 left-2 flex items-center gap-1 rounded bg-black/60 px-2 py-1 text-xs text-white">
              <span>⚠️</span>
              <span>{allergens.length} allergen{allergens.length > 1 ? 's' : ''}</span>
            </div>
          )}
        </div>
      </Link>

      <div className="flex flex-1 flex-col p-4">
        <div className="flex-1">
          <Link href={`/recipes/${recipe.id}`}>
            <h3 className="line-clamp-1 text-base font-medium text-gray-900 hover:text-primary-600 dark:text-white dark:hover:text-primary-400">
              {name}
            </h3>
          </Link>

          {description && (
            <p className="mt-1 line-clamp-2 text-sm text-gray-500 dark:text-gray-400">
              {description}
            </p>
          )}

          <div className="mt-2 flex items-center gap-3 text-sm text-gray-500 dark:text-gray-400">
            {categoryName && <span>{categoryName}</span>}
            {preparationTime && (
              <span className="flex items-center gap-1">
                <ClockIcon className="h-3.5 w-3.5" />
                {preparationTime} min
              </span>
            )}
          </div>

          {dietaryTags.length > 0 && (
            <div className="mt-3 flex flex-wrap gap-1">
              {dietaryTags.slice(0, 2).map((tag) => (
                <Badge key={tag} variant="info" size="sm">
                  {formatDietaryTag(tag)}
                </Badge>
              ))}
              {dietaryTags.length > 2 && (
                <Badge variant="default" size="sm">
                  +{dietaryTags.length - 2}
                </Badge>
              )}
            </div>
          )}
        </div>

        <div className="mt-4 flex items-center justify-between border-t border-gray-100 pt-4 dark:border-gray-700">
          <span className="text-lg font-semibold text-gray-900 dark:text-white">
            {formatPrice(basePrice)}
          </span>

          <div className="flex items-center gap-1">
            {onEdit && (
              <Button
                variant="ghost"
                size="sm"
                onClick={() => onEdit(recipe)}
                aria-label={`Edit ${name}`}
              >
                <PencilIcon className="h-4 w-4" />
              </Button>
            )}
            {onDelete && (
              <Button
                variant="ghost"
                size="sm"
                onClick={() => onDelete(recipe)}
                aria-label={`Delete ${name}`}
              >
                <TrashIcon className="h-4 w-4 text-error" />
              </Button>
            )}
          </div>
        </div>
      </div>
    </div>
  )
}
