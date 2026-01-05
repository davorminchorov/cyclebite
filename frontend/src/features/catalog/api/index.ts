import { apiGet, apiPost, apiPatch, apiDelete, buildUrl, buildJsonApiBody } from '@/lib/api/client'
import type { JsonApiResponse, PaginatedResponse } from '@/types/api'

import type {
  Recipe,
  Category,
  RecipeFilters,
  CategoryFilters,
  CreateRecipeInput,
  UpdateRecipeInput,
  CreateCategoryInput,
  UpdateCategoryInput,
} from '../types'

const API_BASE = '/api/v1'

/**
 * Recipes API
 */
export const recipesApi = {
  /**
   * List all recipes with optional filters
   */
  list: async (filters?: RecipeFilters): Promise<PaginatedResponse<Recipe>> => {
    const url = buildUrl(`${API_BASE}/recipes`, {
      'page[number]': filters?.page,
      'page[size]': filters?.perPage,
      'filter[search]': filters?.search,
      'filter[category_id]': filters?.categoryId,
      'filter[is_active]': filters?.isActive,
    })
    return apiGet(url)
  },

  /**
   * Get a single recipe by ID
   */
  get: async (id: string): Promise<JsonApiResponse<Recipe>> => {
    return apiGet(`${API_BASE}/recipes/${id}`)
  },

  /**
   * Create a new recipe
   */
  create: async (data: CreateRecipeInput): Promise<JsonApiResponse<Recipe>> => {
    const body = buildJsonApiBody<Record<string, unknown>>('recipes', {
      name: data.name,
      description: data.description,
      base_price: data.basePrice,
      category_id: data.categoryId,
      is_active: data.isActive,
      preparation_time: data.preparationTime,
      serving_size: data.servingSize,
    })
    return apiPost(`${API_BASE}/recipes`, body)
  },

  /**
   * Update an existing recipe
   */
  update: async (id: string, data: UpdateRecipeInput): Promise<JsonApiResponse<Recipe>> => {
    const attributes: Record<string, unknown> = {}

    if (data.name !== undefined) attributes.name = data.name
    if (data.description !== undefined) attributes.description = data.description
    if (data.basePrice !== undefined) attributes.base_price = data.basePrice
    if (data.categoryId !== undefined) attributes.category_id = data.categoryId
    if (data.isActive !== undefined) attributes.is_active = data.isActive
    if (data.preparationTime !== undefined) attributes.preparation_time = data.preparationTime
    if (data.servingSize !== undefined) attributes.serving_size = data.servingSize

    const body = buildJsonApiBody('recipes', attributes, id)
    return apiPatch(`${API_BASE}/recipes/${id}`, body)
  },

  /**
   * Delete a recipe
   */
  delete: async (id: string): Promise<void> => {
    return apiDelete(`${API_BASE}/recipes/${id}`)
  },

  /**
   * Activate a recipe
   */
  activate: async (id: string): Promise<JsonApiResponse<Recipe>> => {
    return apiPost(`${API_BASE}/recipes/${id}/activate`)
  },

  /**
   * Deactivate a recipe
   */
  deactivate: async (id: string): Promise<JsonApiResponse<Recipe>> => {
    return apiPost(`${API_BASE}/recipes/${id}/deactivate`)
  },
}

/**
 * Categories API
 */
export const categoriesApi = {
  /**
   * List all categories with optional filters
   */
  list: async (filters?: CategoryFilters): Promise<PaginatedResponse<Category>> => {
    const url = buildUrl(`${API_BASE}/categories`, {
      'page[number]': filters?.page,
      'page[size]': filters?.perPage,
      'filter[is_active]': filters?.isActive,
    })
    return apiGet(url)
  },

  /**
   * Get a single category by ID
   */
  get: async (id: string): Promise<JsonApiResponse<Category>> => {
    return apiGet(`${API_BASE}/categories/${id}`)
  },

  /**
   * Create a new category
   */
  create: async (data: CreateCategoryInput): Promise<JsonApiResponse<Category>> => {
    const body = buildJsonApiBody<Record<string, unknown>>('categories', {
      name: data.name,
      description: data.description,
      sort_order: data.sortOrder,
      is_active: data.isActive,
    })
    return apiPost(`${API_BASE}/categories`, body)
  },

  /**
   * Update an existing category
   */
  update: async (id: string, data: UpdateCategoryInput): Promise<JsonApiResponse<Category>> => {
    const attributes: Record<string, unknown> = {}

    if (data.name !== undefined) attributes.name = data.name
    if (data.description !== undefined) attributes.description = data.description
    if (data.sortOrder !== undefined) attributes.sort_order = data.sortOrder
    if (data.isActive !== undefined) attributes.is_active = data.isActive

    const body = buildJsonApiBody('categories', attributes, id)
    return apiPatch(`${API_BASE}/categories/${id}`, body)
  },

  /**
   * Delete a category
   */
  delete: async (id: string): Promise<void> => {
    return apiDelete(`${API_BASE}/categories/${id}`)
  },

  /**
   * Reorder categories
   */
  reorder: async (orderedIds: string[]): Promise<void> => {
    return apiPost(`${API_BASE}/categories/reorder`, {
      data: {
        type: 'category-order',
        attributes: {
          ordered_ids: orderedIds,
        },
      },
    })
  },
}
