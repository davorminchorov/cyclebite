import { z } from 'zod'

export const tenantInfoSchema = z.object({
  name: z.string().min(2, 'Business name must be at least 2 characters'),
  timezone: z.string().min(1, 'Please select a timezone'),
  locale: z.string().min(1, 'Please select a locale'),
  currency: z.string().min(1, 'Please select a currency'),
})

export const mealPeriodSchema = z.object({
  name: z.string().min(1, 'Meal period name is required'),
  sortOrder: z.number().int().min(0),
})

export const mealPeriodsSchema = z.object({
  mealPeriods: z.array(mealPeriodSchema).min(1, 'At least one meal period is required'),
})

export const categorySchema = z.object({
  name: z.string().min(2, 'Category name must be at least 2 characters'),
  description: z.string().optional(),
})

export const recipeSchema = z.object({
  name: z.string().min(2, 'Recipe name must be at least 2 characters'),
  description: z.string().optional(),
  categoryId: z.string().min(1, 'Please select a category'),
  basePriceCents: z.number().int().min(0, 'Price must be 0 or greater'),
})

export const menuSchema = z.object({
  name: z.string().min(2, 'Menu name must be at least 2 characters'),
  description: z.string().optional(),
  cycleLengthDays: z.number().int().min(1, 'Cycle length must be at least 1 day').max(42, 'Cycle length cannot exceed 42 days'),
  startsOn: z.string().min(1, 'Please select a start date'),
})

export const teamInviteSchema = z.object({
  email: z.string().email('Please enter a valid email address'),
  role: z.enum(['admin', 'menu_manager', 'sales_manager', 'kitchen_staff']),
})

export const teamInvitesSchema = z.object({
  invites: z.array(teamInviteSchema),
})

export type TenantInfoFormData = z.infer<typeof tenantInfoSchema>
export type MealPeriodsFormData = z.infer<typeof mealPeriodsSchema>
export type CategoryFormData = z.infer<typeof categorySchema>
export type RecipeFormData = z.infer<typeof recipeSchema>
export type MenuFormData = z.infer<typeof menuSchema>
export type TeamInvitesFormData = z.infer<typeof teamInvitesSchema>
