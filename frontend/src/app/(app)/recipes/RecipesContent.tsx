'use client'

import { RecipeList } from '@/features/catalog/components/RecipeList'

export function RecipesContent() {
  return (
    <div className="space-y-6">
      <div>
        <h1 className="text-2xl font-bold text-gray-900 dark:text-white">
          Recipes
        </h1>
        <p className="mt-1 text-gray-500 dark:text-gray-400">
          Manage your recipe catalog and create new dishes.
        </p>
      </div>

      <RecipeList />
    </div>
  )
}
