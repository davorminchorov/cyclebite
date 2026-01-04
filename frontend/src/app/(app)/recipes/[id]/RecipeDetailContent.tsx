'use client'

import {
  ArrowLeftIcon,
  ClockIcon,
  PencilIcon,
  TrashIcon,
} from '@heroicons/react/24/outline'
import Image from 'next/image'
import Link from 'next/link'
import { useRouter } from 'next/navigation'
import { useState, useCallback } from 'react'

import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'
import { Badge } from '@/components/ui/Badge'
import { Button } from '@/components/ui/Button'
import { Card } from '@/components/ui/Card'
import { ConfirmDialog } from '@/components/ui/ConfirmDialog'
import { RecipeForm } from '@/features/catalog/components'
import { useCategories } from '@/features/catalog/hooks/useCategories'
import {
  useRecipe,
  useUpdateRecipe,
  useDeleteRecipe,
} from '@/features/catalog/hooks/useRecipes'
import type { RecipeFormData } from '@/features/catalog/schemas'
import {
  formatPrice,
  formatAllergen,
  formatDietaryTag,
} from '@/features/catalog/utils/formatters'

interface RecipeDetailContentProps {
  recipeId: string
}

export function RecipeDetailContent({ recipeId }: RecipeDetailContentProps) {
  const router = useRouter()
  const [isEditing, setIsEditing] = useState(false)
  const [showDeleteDialog, setShowDeleteDialog] = useState(false)

  const { data: recipeData, isLoading, isError } = useRecipe(recipeId)
  const { data: categoriesData } = useCategories()
  const updateRecipe = useUpdateRecipe()
  const deleteRecipe = useDeleteRecipe()

  const recipe = recipeData?.data
  const categories = categoriesData?.data ?? []
  const categoryName = recipe?.attributes.categoryId
    ? categories.find((c) => c.id === recipe.attributes.categoryId)?.attributes
        .name
    : null

  const handleUpdate = useCallback(
    async (data: RecipeFormData) => {
      await updateRecipe.mutateAsync({
        id: recipeId,
        data: {
          name: data.name,
          description: data.description,
          basePrice: data.basePrice,
          categoryId: data.categoryId,
          isActive: data.isActive,
          preparationTime: data.preparationTime,
          servingSize: data.servingSize,
        },
      })
      setIsEditing(false)
    },
    [recipeId, updateRecipe]
  )

  const handleDelete = useCallback(async () => {
    await deleteRecipe.mutateAsync(recipeId)
    router.push('/recipes')
  }, [recipeId, deleteRecipe, router])

  if (isLoading) {
    return (
      <div className="flex items-center justify-center py-12">
        <LoadingSpinner size="lg" />
      </div>
    )
  }

  if (isError || !recipe) {
    return (
      <div className="space-y-4">
        <Link
          href="/recipes"
          className="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
        >
          <ArrowLeftIcon className="h-4 w-4" />
          Back to recipes
        </Link>
        <div className="rounded-lg border border-red-200 bg-red-50 p-4 text-center dark:border-red-800 dark:bg-red-900/20">
          <p className="text-sm text-error">
            Failed to load recipe. It may have been deleted.
          </p>
        </div>
      </div>
    )
  }

  const attrs = recipe.attributes

  if (isEditing) {
    return (
      <div className="space-y-6">
        <div className="flex items-center gap-4">
          <button
            type="button"
            onClick={() => setIsEditing(false)}
            className="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
          >
            <ArrowLeftIcon className="h-4 w-4" />
            Cancel editing
          </button>
        </div>

        <div>
          <h1 className="text-2xl font-bold text-gray-900 dark:text-white">
            Edit Recipe
          </h1>
          <p className="mt-1 text-gray-500 dark:text-gray-400">
            Update the details of your recipe.
          </p>
        </div>

        <RecipeForm
          recipe={recipe}
          onSubmit={handleUpdate}
          isLoading={updateRecipe.isPending}
        />
      </div>
    )
  }

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <Link
          href="/recipes"
          className="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
        >
          <ArrowLeftIcon className="h-4 w-4" />
          Back to recipes
        </Link>

        <div className="flex items-center gap-2">
          <Button variant="secondary" onClick={() => setIsEditing(true)}>
            <PencilIcon className="-ml-1 mr-2 h-4 w-4" />
            Edit
          </Button>
          <Button variant="danger" onClick={() => setShowDeleteDialog(true)}>
            <TrashIcon className="-ml-1 mr-2 h-4 w-4" />
            Delete
          </Button>
        </div>
      </div>

      <div className="grid gap-6 lg:grid-cols-3">
        <div className="lg:col-span-2">
          <Card padding="none">
            <div className="relative aspect-video overflow-hidden rounded-t-lg bg-gray-100 dark:bg-gray-700">
              {attrs.imageUrl ? (
                <Image
                  src={attrs.imageUrl}
                  alt={attrs.name}
                  fill
                  className="object-cover"
                  sizes="(max-width: 1024px) 100vw, 66vw"
                />
              ) : (
                <div className="flex h-full w-full items-center justify-center text-gray-400">
                  <span className="text-7xl">🍽️</span>
                </div>
              )}
            </div>

            <div className="p-6">
              <div className="flex items-start justify-between">
                <div>
                  <h1 className="text-2xl font-bold text-gray-900 dark:text-white">
                    {attrs.name}
                  </h1>
                  <div className="mt-2 flex items-center gap-3">
                    <Badge variant={attrs.isActive ? 'success' : 'default'}>
                      {attrs.isActive ? 'Active' : 'Inactive'}
                    </Badge>
                    {categoryName && (
                      <span className="text-sm text-gray-500 dark:text-gray-400">
                        {categoryName}
                      </span>
                    )}
                    {attrs.preparationTime && (
                      <span className="flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400">
                        <ClockIcon className="h-4 w-4" />
                        {attrs.preparationTime} min
                      </span>
                    )}
                  </div>
                </div>
                <span className="text-2xl font-bold text-gray-900 dark:text-white">
                  {formatPrice(attrs.basePrice)}
                </span>
              </div>

              {attrs.description && (
                <p className="mt-4 text-gray-600 dark:text-gray-300">
                  {attrs.description}
                </p>
              )}

              {attrs.servingSize && (
                <p className="mt-2 text-sm text-gray-500 dark:text-gray-400">
                  Serving size: {attrs.servingSize}
                </p>
              )}
            </div>
          </Card>
        </div>

        <div className="space-y-6">
          {attrs.dietaryTags && attrs.dietaryTags.length > 0 && (
            <Card padding="md">
              <h3 className="mb-3 font-semibold text-gray-900 dark:text-white">
                Dietary Information
              </h3>
              <div className="flex flex-wrap gap-2">
                {attrs.dietaryTags.map((tag) => (
                  <Badge key={tag} variant="success" size="sm">
                    {formatDietaryTag(tag)}
                  </Badge>
                ))}
              </div>
            </Card>
          )}

          {attrs.allergens && attrs.allergens.length > 0 && (
            <Card padding="md">
              <h3 className="mb-3 font-semibold text-gray-900 dark:text-white">
                Allergen Information
              </h3>
              <div className="flex flex-wrap gap-2">
                {attrs.allergens.map((allergen) => (
                  <Badge key={allergen} variant="error" size="sm">
                    {formatAllergen(allergen)}
                  </Badge>
                ))}
              </div>
            </Card>
          )}

          {attrs.nutritionalData && (
            <Card padding="md">
              <h3 className="mb-3 font-semibold text-gray-900 dark:text-white">
                Nutritional Information
              </h3>
              <div className="space-y-2 text-sm">
                {attrs.nutritionalData.calories !== null && (
                  <div className="flex justify-between">
                    <span className="text-gray-500 dark:text-gray-400">
                      Calories
                    </span>
                    <span className="font-medium text-gray-900 dark:text-white">
                      {attrs.nutritionalData.calories} kcal
                    </span>
                  </div>
                )}
                {attrs.nutritionalData.protein !== null && (
                  <div className="flex justify-between">
                    <span className="text-gray-500 dark:text-gray-400">
                      Protein
                    </span>
                    <span className="font-medium text-gray-900 dark:text-white">
                      {attrs.nutritionalData.protein}g
                    </span>
                  </div>
                )}
                {attrs.nutritionalData.carbohydrates !== null && (
                  <div className="flex justify-between">
                    <span className="text-gray-500 dark:text-gray-400">
                      Carbs
                    </span>
                    <span className="font-medium text-gray-900 dark:text-white">
                      {attrs.nutritionalData.carbohydrates}g
                    </span>
                  </div>
                )}
                {attrs.nutritionalData.fat !== null && (
                  <div className="flex justify-between">
                    <span className="text-gray-500 dark:text-gray-400">Fat</span>
                    <span className="font-medium text-gray-900 dark:text-white">
                      {attrs.nutritionalData.fat}g
                    </span>
                  </div>
                )}
                {attrs.nutritionalData.fiber !== null && (
                  <div className="flex justify-between">
                    <span className="text-gray-500 dark:text-gray-400">
                      Fiber
                    </span>
                    <span className="font-medium text-gray-900 dark:text-white">
                      {attrs.nutritionalData.fiber}g
                    </span>
                  </div>
                )}
                {attrs.nutritionalData.sodium !== null && (
                  <div className="flex justify-between">
                    <span className="text-gray-500 dark:text-gray-400">
                      Sodium
                    </span>
                    <span className="font-medium text-gray-900 dark:text-white">
                      {attrs.nutritionalData.sodium}mg
                    </span>
                  </div>
                )}
              </div>
            </Card>
          )}
        </div>
      </div>

      <ConfirmDialog
        open={showDeleteDialog}
        onClose={() => setShowDeleteDialog(false)}
        onConfirm={handleDelete}
        title="Delete Recipe"
        description={`Are you sure you want to delete "${attrs.name}"? This action cannot be undone.`}
        confirmLabel="Delete"
        variant="danger"
        isLoading={deleteRecipe.isPending}
      />
    </div>
  )
}
