/**
 * Common Types
 */

export interface Money {
  amount: number // in cents
  currency: string
}

export interface DateRange {
  start: Date
  end: Date
}

export type SortDirection = 'asc' | 'desc'

export interface SortOption {
  field: string
  direction: SortDirection
}

export interface FilterOption {
  field: string
  value: string | number | boolean
  operator?: 'eq' | 'ne' | 'gt' | 'gte' | 'lt' | 'lte' | 'in' | 'like'
}

export interface ListParams {
  page?: number
  perPage?: number
  sort?: SortOption
  filters?: FilterOption[]
  search?: string
}

// Allergens (from spec)
export type Allergen =
  | 'milk_dairy'
  | 'eggs'
  | 'fish'
  | 'shellfish'
  | 'tree_nuts'
  | 'peanuts'
  | 'wheat_gluten'
  | 'soybeans'
  | 'sesame'

// Dietary patterns (from spec)
export type DietaryPattern =
  | 'vegetarian'
  | 'vegan'
  | 'pescatarian'
  | 'keto'
  | 'paleo'
  | 'halal'
  | 'kosher'
  | 'gluten_free'
  | 'dairy_free'

// Nutritional data schema (from spec)
export interface NutritionalData {
  calories?: number
  protein_g?: number
  carbs_g?: number
  fat_g?: number
  fiber_g?: number
  sodium_mg?: number
}
