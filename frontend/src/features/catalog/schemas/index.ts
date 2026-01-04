import { z } from 'zod'

/**
 * Recipe validation schema
 */
export const recipeSchema = z.object({
  name: z
    .string()
    .min(1, 'Recipe name is required')
    .max(255, 'Recipe name must be less than 255 characters'),
  description: z.string().max(1000, 'Description must be less than 1000 characters').nullable().optional(),
  basePrice: z
    .number()
    .int('Price must be a whole number (in cents)')
    .min(0, 'Price cannot be negative')
    .max(9999999, 'Price is too high'),
  categoryId: z.string().uuid('Invalid category').nullable().optional(),
  isActive: z.boolean().optional().default(true),
  preparationTime: z.number().int().min(0).nullable().optional(),
  servingSize: z.string().max(50).nullable().optional(),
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
  description: z.string().max(500, 'Description must be less than 500 characters').nullable().optional(),
  sortOrder: z.number().int().min(0).optional().default(0),
  isActive: z.boolean().optional().default(true),
})

export type CategoryFormData = z.infer<typeof categorySchema>

/**
 * Modifier validation schema
 */
export const modifierSchema = z.object({
  name: z.string().min(1, 'Modifier name is required').max(100, 'Modifier name must be less than 100 characters'),
  priceAdjustment: z.number().int('Price adjustment must be a whole number (in cents)'),
  isDefault: z.boolean().optional().default(false),
  sortOrder: z.number().int().min(0).optional().default(0),
})

export type ModifierFormData = z.infer<typeof modifierSchema>
