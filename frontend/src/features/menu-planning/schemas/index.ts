import { z } from 'zod'

/**
 * Menu status values
 */
export const menuStatusValues = [
  'draft',
  'pending_review',
  'approved',
  'published',
  'paused',
  'archived',
] as const

export const menuStatusSchema = z.enum(menuStatusValues)

/**
 * Pause behavior values
 */
export const pauseBehaviorValues = ['skip', 'reset', 'hold'] as const

export const pauseBehaviorSchema = z.enum(pauseBehaviorValues)

/**
 * Schema for creating/editing a cycle menu (basic info)
 */
export const cycleMenuSchema = z.object({
  name: z.string().min(1, 'Menu name is required').max(255, 'Name too long'),
  description: z.string().max(1000, 'Description too long').nullable().optional(),
  cycleLengthDays: z
    .number()
    .int()
    .min(1, 'Cycle must be at least 1 day')
    .max(56, 'Cycle cannot exceed 8 weeks'),
  startsOn: z.string().nullable().optional(),
})

export type CycleMenuFormData = z.infer<typeof cycleMenuSchema>

/**
 * Schema for meal period
 */
export const mealPeriodSchema = z.object({
  id: z.string().optional(),
  name: z.string().min(1, 'Meal period name is required').max(100),
  sortOrder: z.number().int().min(0),
})

export type MealPeriodFormData = z.infer<typeof mealPeriodSchema>

/**
 * Schema for meal periods configuration
 */
export const mealPeriodsConfigSchema = z.object({
  mealPeriods: z.array(mealPeriodSchema).min(1, 'At least one meal period is required'),
})

export type MealPeriodsConfigFormData = z.infer<typeof mealPeriodsConfigSchema>

/**
 * Schema for adding menu item
 */
export const addMenuItemSchema = z.object({
  mealPeriodId: z.string().min(1, 'Meal period is required'),
  recipeId: z.string().min(1, 'Recipe is required'),
  sortOrder: z.number().int().min(0).optional(),
})

export type AddMenuItemFormData = z.infer<typeof addMenuItemSchema>

/**
 * Schema for pause menu
 */
export const pauseMenuSchema = z.object({
  pauseBehavior: pauseBehaviorSchema,
})

export type PauseMenuFormData = z.infer<typeof pauseMenuSchema>

/**
 * Schema for approval/rejection
 */
export const approvalSchema = z.object({
  comment: z.string().max(500, 'Comment too long').optional(),
})

export type ApprovalFormData = z.infer<typeof approvalSchema>
