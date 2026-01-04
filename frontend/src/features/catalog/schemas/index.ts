import { z } from 'zod'

/**
 * Allergen values
 */
export const allergenValues = [
  'gluten',
  'dairy',
  'eggs',
  'fish',
  'shellfish',
  'tree_nuts',
  'peanuts',
  'soy',
  'sesame',
  'sulfites',
  'mustard',
  'celery',
  'lupin',
  'mollusks',
] as const

/**
 * Dietary tag values
 */
export const dietaryTagValues = [
  'vegetarian',
  'vegan',
  'gluten_free',
  'dairy_free',
  'nut_free',
  'halal',
  'kosher',
  'low_sodium',
  'low_carb',
  'keto',
  'paleo',
  'whole30',
] as const

/**
 * Nutritional data schema
 */
export const nutritionalDataSchema = z.object({
  calories: z.number().int().min(0).nullable(),
  protein: z.number().min(0).nullable(),
  carbohydrates: z.number().min(0).nullable(),
  fat: z.number().min(0).nullable(),
  fiber: z.number().min(0).nullable(),
  sodium: z.number().min(0).nullable(),
})

export type NutritionalDataFormData = z.infer<typeof nutritionalDataSchema>

/**
 * Recipe validation schema
 */
export const recipeSchema = z.object({
  name: z
    .string()
    .min(1, 'Recipe name is required')
    .max(255, 'Recipe name must be less than 255 characters'),
  description: z.string().max(1000, 'Description must be less than 1000 characters').nullable(),
  basePrice: z
    .number()
    .int('Price must be a whole number (in cents)')
    .min(0, 'Price cannot be negative')
    .max(9999999, 'Price is too high'),
  categoryId: z.string().uuid('Invalid category').nullable(),
  isActive: z.boolean(),
  preparationTime: z.number().int().min(0).nullable(),
  servingSize: z.string().max(50).nullable(),
  allergens: z.array(z.enum(allergenValues)),
  dietaryTags: z.array(z.enum(dietaryTagValues)),
  nutritionalData: nutritionalDataSchema.nullable(),
})

export type RecipeFormData = z.infer<typeof recipeSchema>

/**
 * Category validation schema
 */
export const categorySchema = z.object({
  name: z
    .string()
    .min(1, 'Category name is required')
    .max(100, 'Category name must be less than 100 characters'),
  description: z.string().max(500, 'Description must be less than 500 characters').nullable(),
  sortOrder: z.number().int().min(0),
  isActive: z.boolean(),
})

export type CategoryFormData = z.infer<typeof categorySchema>

/**
 * Modifier validation schema
 */
export const modifierSchema = z.object({
  name: z.string().min(1, 'Modifier name is required').max(100, 'Modifier name must be less than 100 characters'),
  priceAdjustment: z.number().int('Price adjustment must be a whole number (in cents)'),
  isDefault: z.boolean(),
  sortOrder: z.number().int().min(0),
})

export type ModifierFormData = z.infer<typeof modifierSchema>
