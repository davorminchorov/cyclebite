'use client'

import { zodResolver } from '@hookform/resolvers/zod'
import { useForm } from 'react-hook-form'

import { Button } from '@/components/ui/Button'

import { recipeSchema, type RecipeFormData } from '../schemas'
import type { RecipeInfo } from '../types'

interface RecipeStepProps {
  categoryId: string
  categoryName: string
  onSubmit: (data: Omit<RecipeInfo, 'id'>) => Promise<void>
  onBack: () => void
  isLoading?: boolean
}

export function RecipeStep({ categoryId, categoryName, onSubmit, onBack, isLoading }: RecipeStepProps) {
  const {
    register,
    handleSubmit,
    setValue,
    watch,
    formState: { errors },
  } = useForm<RecipeFormData>({
    resolver: zodResolver(recipeSchema),
    defaultValues: {
      categoryId,
      basePriceCents: 0,
    },
  })

  const priceValue = watch('basePriceCents')

  const handlePriceChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const dollars = parseFloat(e.target.value) || 0
    setValue('basePriceCents', Math.round(dollars * 100))
  }

  const displayPrice = (priceValue / 100).toFixed(2)

  return (
    <form onSubmit={handleSubmit(onSubmit)} className="space-y-6">
      <div>
        <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
          Create your first recipe
        </h2>
        <p className="mt-1 text-sm text-gray-600 dark:text-gray-400">
          Add a recipe to your &quot;{categoryName}&quot; category
        </p>
      </div>

      <div className="space-y-4">
        <div>
          <label
            htmlFor="name"
            className="block text-sm font-medium text-gray-700 dark:text-gray-200"
          >
            Recipe Name
          </label>
          <input
            type="text"
            id="name"
            {...register('name')}
            className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            placeholder="e.g., Grilled Chicken Breast"
          />
          {errors.name && (
            <p className="mt-1 text-sm text-error">{errors.name.message}</p>
          )}
        </div>

        <div>
          <label
            htmlFor="description"
            className="block text-sm font-medium text-gray-700 dark:text-gray-200"
          >
            Description <span className="text-gray-400">(optional)</span>
          </label>
          <textarea
            id="description"
            {...register('description')}
            rows={2}
            className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            placeholder="Brief description of the recipe"
          />
          {errors.description && (
            <p className="mt-1 text-sm text-error">{errors.description.message}</p>
          )}
        </div>

        <div>
          <label
            htmlFor="price"
            className="block text-sm font-medium text-gray-700 dark:text-gray-200"
          >
            Base Price
          </label>
          <div className="relative mt-1">
            <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
              <span className="text-gray-500 sm:text-sm">$</span>
            </div>
            <input
              type="number"
              id="price"
              step="0.01"
              min="0"
              value={displayPrice}
              onChange={handlePriceChange}
              className="block w-full rounded-md border border-gray-300 py-2 pl-7 pr-3 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              placeholder="0.00"
            />
          </div>
          <input type="hidden" {...register('basePriceCents', { valueAsNumber: true })} />
          <input type="hidden" {...register('categoryId')} />
          {errors.basePriceCents && (
            <p className="mt-1 text-sm text-error">{errors.basePriceCents.message}</p>
          )}
        </div>
      </div>

      <div className="rounded-md bg-gray-50 p-4 dark:bg-gray-700/50">
        <p className="text-sm text-gray-600 dark:text-gray-400">
          <strong>Tip:</strong> You can add more details like ingredients, allergens, and
          nutritional info after onboarding.
        </p>
      </div>

      <div className="flex justify-between pt-4">
        <Button type="button" variant="ghost" onClick={onBack}>
          Back
        </Button>
        <Button type="submit" loading={isLoading}>
          Continue
        </Button>
      </div>
    </form>
  )
}
