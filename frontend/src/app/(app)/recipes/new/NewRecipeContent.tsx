'use client'

import { ArrowLeftIcon } from '@heroicons/react/24/outline'
import Link from 'next/link'
import { useRouter } from 'next/navigation'
import { useCallback } from 'react'

import { RecipeForm } from '@/features/catalog/components'
import { useCreateRecipe } from '@/features/catalog/hooks/useRecipes'
import type { RecipeFormData } from '@/features/catalog/schemas'

export function NewRecipeContent() {
  const router = useRouter()
  const createRecipe = useCreateRecipe()

  const handleSubmit = useCallback(
    async (data: RecipeFormData) => {
      const result = await createRecipe.mutateAsync({
        name: data.name,
        description: data.description,
        basePrice: data.basePrice,
        categoryId: data.categoryId,
        isActive: data.isActive,
        preparationTime: data.preparationTime,
        servingSize: data.servingSize,
      })
      router.push(`/recipes/${result.data.id}`)
    },
    [createRecipe, router]
  )

  return (
    <div className="space-y-6">
      <div className="flex items-center gap-4">
        <Link
          href="/recipes"
          className="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
        >
          <ArrowLeftIcon className="h-4 w-4" />
          Back to recipes
        </Link>
      </div>

      <div>
        <h1 className="text-2xl font-bold text-gray-900 dark:text-white">
          Create New Recipe
        </h1>
        <p className="mt-1 text-gray-500 dark:text-gray-400">
          Add a new recipe to your catalog.
        </p>
      </div>

      <RecipeForm onSubmit={handleSubmit} isLoading={createRecipe.isPending} />
    </div>
  )
}
