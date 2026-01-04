/**
 * Recipe attributes from API
 */
export interface RecipeAttributes {
  name: string
  description: string | null
  basePrice: number
  categoryId: string | null
  isActive: boolean
  preparationTime: number | null
  servingSize: string | null
  imageUrl: string | null
  createdAt: string
  updatedAt: string
}

/**
 * Recipe resource from JSON:API
 */
export interface Recipe {
  id: string
  type: 'recipes'
  attributes: RecipeAttributes
  relationships?: {
    category?: {
      data: { type: 'categories'; id: string } | null
      links?: { related: string }
    }
    modifiers?: {
      data: Array<{ type: 'modifiers'; id: string }>
      links?: { related: string }
    }
  }
}

/**
 * Category attributes from API
 */
export interface CategoryAttributes {
  name: string
  description: string | null
  sortOrder: number
  isActive: boolean
  createdAt: string
  updatedAt: string
}

/**
 * Category resource from JSON:API
 */
export interface Category {
  id: string
  type: 'categories'
  attributes: CategoryAttributes
}

/**
 * Modifier attributes from API
 */
export interface ModifierAttributes {
  name: string
  priceAdjustment: number
  isDefault: boolean
  sortOrder: number
}

/**
 * Modifier resource from JSON:API
 */
export interface Modifier {
  id: string
  type: 'modifiers'
  attributes: ModifierAttributes
}

/**
 * Input types for creating/updating recipes
 */
export interface CreateRecipeInput {
  name: string
  description?: string | null
  basePrice: number
  categoryId?: string | null
  isActive?: boolean
  preparationTime?: number | null
  servingSize?: string | null
}

export interface UpdateRecipeInput extends Partial<CreateRecipeInput> {}

/**
 * Input types for creating/updating categories
 */
export interface CreateCategoryInput {
  name: string
  description?: string | null
  sortOrder?: number
  isActive?: boolean
}

export interface UpdateCategoryInput extends Partial<CreateCategoryInput> {}

/**
 * Filter options for listing recipes
 */
export interface RecipeFilters {
  page?: number
  perPage?: number
  search?: string
  categoryId?: string
  isActive?: boolean
}

/**
 * Filter options for listing categories
 */
export interface CategoryFilters {
  page?: number
  perPage?: number
  isActive?: boolean
}
