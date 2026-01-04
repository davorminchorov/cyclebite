'use client'

import { FunnelIcon, XMarkIcon } from '@heroicons/react/24/outline'
import { useState } from 'react'

import { Badge } from '@/components/ui/Badge'
import { Button } from '@/components/ui/Button'
import { cn } from '@/lib/utils/cn'

import { useCategories } from '../hooks/useCategories'
import type { Allergen, DietaryTag, RecipeFilters as RecipeFiltersType } from '../types'
import {
  ALLERGENS,
  DIETARY_TAGS,
  formatAllergen,
  formatDietaryTag,
} from '../utils/formatters'

export interface RecipeFiltersProps {
  filters: RecipeFiltersType
  onChange: (filters: RecipeFiltersType) => void
  className?: string
}

export function RecipeFilters({
  filters,
  onChange,
  className,
}: RecipeFiltersProps) {
  const [isExpanded, setIsExpanded] = useState(false)
  const { data: categoriesData } = useCategories()

  const categories = categoriesData?.data ?? []

  const hasActiveFilters =
    filters.categoryId ||
    (filters.dietaryTags && filters.dietaryTags.length > 0) ||
    (filters.excludeAllergens && filters.excludeAllergens.length > 0) ||
    filters.isActive !== undefined

  const handleCategoryChange = (categoryId: string | undefined) => {
    onChange({ ...filters, categoryId, page: 1 })
  }

  const handleDietaryTagToggle = (tag: DietaryTag) => {
    const currentTags = filters.dietaryTags ?? []
    const newTags = currentTags.includes(tag)
      ? currentTags.filter((t) => t !== tag)
      : [...currentTags, tag]
    onChange({ ...filters, dietaryTags: newTags.length > 0 ? newTags : undefined, page: 1 })
  }

  const handleAllergenToggle = (allergen: Allergen) => {
    const currentAllergens = filters.excludeAllergens ?? []
    const newAllergens = currentAllergens.includes(allergen)
      ? currentAllergens.filter((a) => a !== allergen)
      : [...currentAllergens, allergen]
    onChange({
      ...filters,
      excludeAllergens: newAllergens.length > 0 ? newAllergens : undefined,
      page: 1,
    })
  }

  const handleSortChange = (
    sortBy: RecipeFiltersType['sortBy'],
    sortDirection: RecipeFiltersType['sortDirection']
  ) => {
    onChange({ ...filters, sortBy, sortDirection, page: 1 })
  }

  const handleClearFilters = () => {
    onChange({
      page: 1,
      perPage: filters.perPage,
      search: filters.search,
    })
  }

  return (
    <div className={cn('space-y-4', className)}>
      <div className="flex items-center justify-between">
        <Button
          variant="secondary"
          size="sm"
          onClick={() => setIsExpanded(!isExpanded)}
        >
          <FunnelIcon className="-ml-1 mr-2 h-4 w-4" />
          Filters
          {hasActiveFilters && (
            <span className="ml-2 rounded-full bg-primary-500 px-1.5 py-0.5 text-xs text-white">
              !
            </span>
          )}
        </Button>

        <div className="flex items-center gap-2">
          <label
            htmlFor="sort"
            className="text-sm text-gray-500 dark:text-gray-400"
          >
            Sort by:
          </label>
          <select
            id="sort"
            value={`${filters.sortBy ?? 'name'}-${filters.sortDirection ?? 'asc'}`}
            onChange={(e) => {
              const [sortBy, sortDirection] = e.target.value.split('-') as [
                RecipeFiltersType['sortBy'],
                RecipeFiltersType['sortDirection']
              ]
              handleSortChange(sortBy, sortDirection)
            }}
            className="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white"
          >
            <option value="name-asc">Name (A-Z)</option>
            <option value="name-desc">Name (Z-A)</option>
            <option value="price-asc">Price (Low to High)</option>
            <option value="price-desc">Price (High to Low)</option>
            <option value="createdAt-desc">Newest First</option>
            <option value="createdAt-asc">Oldest First</option>
          </select>
        </div>
      </div>

      {isExpanded && (
        <div className="space-y-4 rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/50">
          <div>
            <h4 className="mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
              Category
            </h4>
            <div className="flex flex-wrap gap-2">
              <button
                type="button"
                onClick={() => handleCategoryChange(undefined)}
                className={cn(
                  'rounded-full px-3 py-1 text-sm transition-colors',
                  !filters.categoryId
                    ? 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300'
                    : 'bg-white text-gray-700 hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
                )}
              >
                All Categories
              </button>
              {categories.map((category) => (
                <button
                  key={category.id}
                  type="button"
                  onClick={() => handleCategoryChange(category.id)}
                  className={cn(
                    'rounded-full px-3 py-1 text-sm transition-colors',
                    filters.categoryId === category.id
                      ? 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300'
                      : 'bg-white text-gray-700 hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
                  )}
                >
                  {category.attributes.name}
                </button>
              ))}
            </div>
          </div>

          <div>
            <h4 className="mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
              Dietary Requirements
            </h4>
            <div className="flex flex-wrap gap-2">
              {DIETARY_TAGS.map((tag) => (
                <button
                  key={tag}
                  type="button"
                  onClick={() => handleDietaryTagToggle(tag)}
                  className={cn(
                    'rounded-full px-3 py-1 text-sm transition-colors',
                    filters.dietaryTags?.includes(tag)
                      ? 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300'
                      : 'bg-white text-gray-700 hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
                  )}
                >
                  {formatDietaryTag(tag)}
                </button>
              ))}
            </div>
          </div>

          <div>
            <h4 className="mb-2 text-sm font-medium text-gray-700 dark:text-gray-200">
              Exclude Allergens
            </h4>
            <div className="flex flex-wrap gap-2">
              {ALLERGENS.map((allergen) => (
                <button
                  key={allergen}
                  type="button"
                  onClick={() => handleAllergenToggle(allergen)}
                  className={cn(
                    'rounded-full px-3 py-1 text-sm transition-colors',
                    filters.excludeAllergens?.includes(allergen)
                      ? 'bg-red-100 text-red-700 dark:bg-red-900 dark:text-red-300'
                      : 'bg-white text-gray-700 hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
                  )}
                >
                  {formatAllergen(allergen)}
                </button>
              ))}
            </div>
          </div>

          {hasActiveFilters && (
            <div className="flex items-center justify-between border-t border-gray-200 pt-4 dark:border-gray-700">
              <div className="flex flex-wrap items-center gap-2">
                <span className="text-sm text-gray-500 dark:text-gray-400">
                  Active filters:
                </span>
                {filters.categoryId && (
                  <Badge variant="info" size="sm">
                    {categories.find((c) => c.id === filters.categoryId)
                      ?.attributes.name ?? 'Category'}
                    <button
                      type="button"
                      onClick={() => handleCategoryChange(undefined)}
                      className="ml-1"
                    >
                      <XMarkIcon className="h-3 w-3" />
                    </button>
                  </Badge>
                )}
                {filters.dietaryTags?.map((tag) => (
                  <Badge key={tag} variant="info" size="sm">
                    {formatDietaryTag(tag)}
                    <button
                      type="button"
                      onClick={() => handleDietaryTagToggle(tag)}
                      className="ml-1"
                    >
                      <XMarkIcon className="h-3 w-3" />
                    </button>
                  </Badge>
                ))}
                {filters.excludeAllergens?.map((allergen) => (
                  <Badge key={allergen} variant="error" size="sm">
                    No {formatAllergen(allergen)}
                    <button
                      type="button"
                      onClick={() => handleAllergenToggle(allergen)}
                      className="ml-1"
                    >
                      <XMarkIcon className="h-3 w-3" />
                    </button>
                  </Badge>
                ))}
              </div>
              <Button variant="ghost" size="sm" onClick={handleClearFilters}>
                Clear All
              </Button>
            </div>
          )}
        </div>
      )}
    </div>
  )
}
