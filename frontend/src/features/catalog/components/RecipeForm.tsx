'use client'

import { zodResolver } from '@hookform/resolvers/zod'
import { useRouter } from 'next/navigation'
import { useEffect, useState } from 'react'
import { useForm, Controller } from 'react-hook-form'

import { Button } from '@/components/ui/Button'
import { Card } from '@/components/ui/Card'

import { useCategories } from '../hooks/useCategories'
import { recipeSchema, type RecipeFormData } from '../schemas'
import type { Allergen, DietaryTag, Recipe } from '../types'
import { formatPrice } from '../utils/formatters'

import { AllergenSelector } from './AllergenSelector'
import { DietaryTagSelector } from './DietaryTagSelector'
import { NutritionalDataForm } from './NutritionalDataForm'

export interface RecipeFormProps {
  recipe?: Recipe | null
  onSubmit: (data: RecipeFormData) => Promise<void>
  isLoading?: boolean
}

export function RecipeForm({ recipe, onSubmit, isLoading }: RecipeFormProps) {
  const router = useRouter()
  const isEditing = !!recipe
  const [priceDisplay, setPriceDisplay] = useState('')

  const { data: categoriesData } = useCategories()
  const categories = categoriesData?.data ?? []

  const {
    register,
    handleSubmit,
    control,
    watch,
    setValue,
    reset,
    formState: { errors, isDirty },
  } = useForm<RecipeFormData>({
    resolver: zodResolver(recipeSchema),
    defaultValues: {
      name: '',
      description: null,
      basePrice: 0,
      categoryId: null,
      isActive: true,
      preparationTime: null,
      servingSize: null,
      allergens: [],
      dietaryTags: [],
      nutritionalData: null,
    },
  })

  useEffect(() => {
    if (recipe) {
      const attrs = recipe.attributes
      reset({
        name: attrs.name,
        description: attrs.description,
        basePrice: attrs.basePrice,
        categoryId: attrs.categoryId,
        isActive: attrs.isActive,
        preparationTime: attrs.preparationTime,
        servingSize: attrs.servingSize,
        allergens: attrs.allergens ?? [],
        dietaryTags: attrs.dietaryTags ?? [],
        nutritionalData: attrs.nutritionalData,
      })
      setPriceDisplay((attrs.basePrice / 100).toFixed(2))
    }
  }, [recipe, reset])

  const basePrice = watch('basePrice')

  useEffect(() => {
    if (!priceDisplay) {
      setPriceDisplay((basePrice / 100).toFixed(2))
    }
  }, [basePrice, priceDisplay])

  const handlePriceChange = (e: React.ChangeEvent<HTMLInputElement>) => {
    const displayValue = e.target.value
    setPriceDisplay(displayValue)
    const cents = Math.round(parseFloat(displayValue || '0') * 100)
    setValue('basePrice', isNaN(cents) ? 0 : cents, { shouldValidate: true })
  }

  const handleFormSubmit = handleSubmit(async (data) => {
    await onSubmit(data)
  })

  const handleCancel = () => {
    if (isDirty) {
      if (confirm('You have unsaved changes. Are you sure you want to leave?')) {
        router.push('/recipes')
      }
    } else {
      router.push('/recipes')
    }
  }

  return (
    <form onSubmit={handleFormSubmit} className="space-y-6">
      <Card padding="lg">
        <h2 className="mb-6 text-lg font-semibold text-gray-900 dark:text-white">
          Basic Information
        </h2>

        <div className="grid gap-6 md:grid-cols-2">
          <div className="md:col-span-2">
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
              placeholder="e.g., Grilled Chicken Salad"
            />
            {errors.name && (
              <p className="mt-1 text-sm text-error">{errors.name.message}</p>
            )}
          </div>

          <div className="md:col-span-2">
            <label
              htmlFor="description"
              className="block text-sm font-medium text-gray-700 dark:text-gray-200"
            >
              Description{' '}
              <span className="font-normal text-gray-400">(optional)</span>
            </label>
            <textarea
              id="description"
              {...register('description')}
              rows={3}
              className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              placeholder="Describe your recipe..."
            />
            {errors.description && (
              <p className="mt-1 text-sm text-error">
                {errors.description.message}
              </p>
            )}
          </div>

          <div>
            <label
              htmlFor="categoryId"
              className="block text-sm font-medium text-gray-700 dark:text-gray-200"
            >
              Category
            </label>
            <select
              id="categoryId"
              {...register('categoryId')}
              className="mt-1 block w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
            >
              <option value="">Select a category</option>
              {categories.map((category) => (
                <option key={category.id} value={category.id}>
                  {category.attributes.name}
                </option>
              ))}
            </select>
            {errors.categoryId && (
              <p className="mt-1 text-sm text-error">
                {errors.categoryId.message}
              </p>
            )}
          </div>

          <div>
            <label
              htmlFor="basePrice"
              className="block text-sm font-medium text-gray-700 dark:text-gray-200"
            >
              Base Price
            </label>
            <div className="relative mt-1">
              <span className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500">
                $
              </span>
              <input
                type="text"
                id="basePrice"
                value={priceDisplay}
                onChange={handlePriceChange}
                className="block w-full rounded-md border border-gray-300 py-2 pl-7 pr-3 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
                placeholder="0.00"
              />
            </div>
            {errors.basePrice && (
              <p className="mt-1 text-sm text-error">
                {errors.basePrice.message}
              </p>
            )}
            <p className="mt-1 text-xs text-gray-500">
              Stored as: {formatPrice(watch('basePrice'))}
            </p>
          </div>

          <div>
            <label
              htmlFor="preparationTime"
              className="block text-sm font-medium text-gray-700 dark:text-gray-200"
            >
              Preparation Time (minutes){' '}
              <span className="font-normal text-gray-400">(optional)</span>
            </label>
            <input
              type="number"
              id="preparationTime"
              {...register('preparationTime', { valueAsNumber: true })}
              min="0"
              className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              placeholder="30"
            />
            {errors.preparationTime && (
              <p className="mt-1 text-sm text-error">
                {errors.preparationTime.message}
              </p>
            )}
          </div>

          <div>
            <label
              htmlFor="servingSize"
              className="block text-sm font-medium text-gray-700 dark:text-gray-200"
            >
              Serving Size{' '}
              <span className="font-normal text-gray-400">(optional)</span>
            </label>
            <input
              type="text"
              id="servingSize"
              {...register('servingSize')}
              className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
              placeholder="e.g., 1 plate, 250g"
            />
            {errors.servingSize && (
              <p className="mt-1 text-sm text-error">
                {errors.servingSize.message}
              </p>
            )}
          </div>

          <div className="flex items-center gap-3 md:col-span-2">
            <input
              type="checkbox"
              id="isActive"
              {...register('isActive')}
              className="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500 dark:border-gray-600"
            />
            <label
              htmlFor="isActive"
              className="text-sm font-medium text-gray-700 dark:text-gray-200"
            >
              Active (available for ordering)
            </label>
          </div>
        </div>
      </Card>

      <Card padding="lg">
        <h2 className="mb-6 text-lg font-semibold text-gray-900 dark:text-white">
          Dietary Information
        </h2>

        <div className="space-y-6">
          <Controller
            name="allergens"
            control={control}
            render={({ field }) => (
              <AllergenSelector
                value={field.value as Allergen[]}
                onChange={field.onChange}
                error={errors.allergens?.message}
              />
            )}
          />

          <Controller
            name="dietaryTags"
            control={control}
            render={({ field }) => (
              <DietaryTagSelector
                value={field.value as DietaryTag[]}
                onChange={field.onChange}
                error={errors.dietaryTags?.message}
              />
            )}
          />
        </div>
      </Card>

      <Card padding="lg">
        <h2 className="mb-6 text-lg font-semibold text-gray-900 dark:text-white">
          Nutritional Information{' '}
          <span className="font-normal text-gray-400">(optional)</span>
        </h2>

        <Controller
          name="nutritionalData"
          control={control}
          render={({ field }) => (
            <NutritionalDataForm
              value={field.value}
              onChange={field.onChange}
            />
          )}
        />
      </Card>

      <div className="flex items-center justify-end gap-3">
        <Button type="button" variant="secondary" onClick={handleCancel}>
          Cancel
        </Button>
        <Button type="submit" loading={isLoading}>
          {isEditing ? 'Save Changes' : 'Create Recipe'}
        </Button>
      </div>
    </form>
  )
}
