'use client'

import {
  BookOpenIcon,
  Squares2X2Icon,
  Bars3Icon,
  PlusIcon,
} from '@heroicons/react/24/outline'
import Link from 'next/link'
import { useState, useCallback, useMemo } from 'react'

import { EmptyState } from '@/components/feedback/EmptyState'
import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'
import { Button } from '@/components/ui/Button'
import { ConfirmDialog } from '@/components/ui/ConfirmDialog'
import { cn } from '@/lib/utils/cn'

import { useCategories } from '../hooks/useCategories'
import { useRecipes, useDeleteRecipe } from '../hooks/useRecipes'
import type { Recipe, RecipeFilters as RecipeFiltersType } from '../types'

import { RecipeCard } from './RecipeCard'
import { RecipeFilters } from './RecipeFilters'
import { RecipeSearch } from './RecipeSearch'

export interface RecipeListProps {
  initialFilters?: RecipeFiltersType
}

export function RecipeList({ initialFilters }: RecipeListProps) {
  const [filters, setFilters] = useState<RecipeFiltersType>({
    page: 1,
    perPage: 12,
    ...initialFilters,
  })
  const [viewMode, setViewMode] = useState<'grid' | 'list'>('grid')
  const [recipeToDelete, setRecipeToDelete] = useState<Recipe | null>(null)

  const { data, isLoading, isError } = useRecipes(filters)
  const { data: categoriesData } = useCategories()
  const deleteRecipe = useDeleteRecipe()

  const categoryMap = useMemo(() => {
    const categories = categoriesData?.data ?? []
    return new Map(categories.map((c) => [c.id, c.attributes.name]))
  }, [categoriesData?.data])

  const handleSearch = useCallback((search: string) => {
    setFilters((prev) => ({
      ...prev,
      search: search || undefined,
      page: 1,
    }))
  }, [])

  const handleFiltersChange = useCallback((newFilters: RecipeFiltersType) => {
    setFilters(newFilters)
  }, [])

  const handleDelete = useCallback((recipe: Recipe) => {
    setRecipeToDelete(recipe)
  }, [])

  const handleConfirmDelete = useCallback(async () => {
    if (recipeToDelete) {
      await deleteRecipe.mutateAsync(recipeToDelete.id)
      setRecipeToDelete(null)
    }
  }, [recipeToDelete, deleteRecipe])

  const handlePageChange = useCallback((page: number) => {
    setFilters((prev) => ({ ...prev, page }))
  }, [])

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
          Failed to load recipes. Please try again.
        </p>
      </div>
    )
  }

  const recipes = data?.data ?? []
  const pagination = data?.meta

  return (
    <div className="space-y-6">
      <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <RecipeSearch
          value={filters.search ?? ''}
          onChange={handleSearch}
          className="w-full sm:w-80"
        />

        <div className="flex items-center gap-3">
          <div className="flex items-center rounded-lg border border-gray-200 dark:border-gray-700">
            <button
              type="button"
              onClick={() => setViewMode('grid')}
              className={cn(
                'rounded-l-lg p-2 transition-colors',
                viewMode === 'grid'
                  ? 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300'
                  : 'text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800'
              )}
              aria-label="Grid view"
            >
              <Squares2X2Icon className="h-5 w-5" />
            </button>
            <button
              type="button"
              onClick={() => setViewMode('list')}
              className={cn(
                'rounded-r-lg p-2 transition-colors',
                viewMode === 'list'
                  ? 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300'
                  : 'text-gray-500 hover:bg-gray-100 dark:text-gray-400 dark:hover:bg-gray-800'
              )}
              aria-label="List view"
            >
              <Bars3Icon className="h-5 w-5" />
            </button>
          </div>

          <Link href="/recipes/new">
            <Button>
              <PlusIcon className="-ml-1 mr-2 h-4 w-4" />
              Add Recipe
            </Button>
          </Link>
        </div>
      </div>

      <RecipeFilters filters={filters} onChange={handleFiltersChange} />

      {recipes.length === 0 ? (
        <EmptyState
          icon={<BookOpenIcon className="h-12 w-12" />}
          title="No recipes found"
          description={
            filters.search || filters.categoryId
              ? 'Try adjusting your search or filters.'
              : 'Create your first recipe to get started.'
          }
          action={
            !filters.search && !filters.categoryId
              ? {
                  label: 'Add Recipe',
                  onClick: () => {
                    window.location.href = '/recipes/new'
                  },
                }
              : undefined
          }
        />
      ) : (
        <>
          <div
            className={cn(
              viewMode === 'grid'
                ? 'grid gap-6 sm:grid-cols-2 lg:grid-cols-3'
                : 'space-y-3'
            )}
          >
            {recipes.map((recipe) => (
              <RecipeCard
                key={recipe.id}
                recipe={recipe}
                categoryName={
                  recipe.attributes.categoryId
                    ? categoryMap.get(recipe.attributes.categoryId)
                    : undefined
                }
                onDelete={handleDelete}
                viewMode={viewMode}
              />
            ))}
          </div>

          {pagination && pagination.last_page > 1 && (
            <div className="flex items-center justify-between border-t border-gray-200 pt-4 dark:border-gray-700">
              <p className="text-sm text-gray-500 dark:text-gray-400">
                Showing {(pagination.current_page - 1) * pagination.per_page + 1}{' '}
                to{' '}
                {Math.min(
                  pagination.current_page * pagination.per_page,
                  pagination.total
                )}{' '}
                of {pagination.total} recipes
              </p>

              <div className="flex items-center gap-2">
                <Button
                  variant="secondary"
                  size="sm"
                  onClick={() => handlePageChange(pagination.current_page - 1)}
                  disabled={pagination.current_page === 1}
                >
                  Previous
                </Button>
                <span className="text-sm text-gray-700 dark:text-gray-300">
                  Page {pagination.current_page} of {pagination.last_page}
                </span>
                <Button
                  variant="secondary"
                  size="sm"
                  onClick={() => handlePageChange(pagination.current_page + 1)}
                  disabled={pagination.current_page === pagination.last_page}
                >
                  Next
                </Button>
              </div>
            </div>
          )}
        </>
      )}

      <ConfirmDialog
        open={!!recipeToDelete}
        onClose={() => setRecipeToDelete(null)}
        onConfirm={handleConfirmDelete}
        title="Delete Recipe"
        description={`Are you sure you want to delete "${recipeToDelete?.attributes.name}"? This action cannot be undone.`}
        confirmLabel="Delete"
        variant="danger"
        isLoading={deleteRecipe.isPending}
      />
    </div>
  )
}
