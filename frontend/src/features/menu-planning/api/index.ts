import {
  apiGet,
  apiPost,
  apiPatch,
  apiDelete,
  buildUrl,
  buildJsonApiBody,
} from '@/lib/api/client'
import type { JsonApiResponse, PaginatedResponse } from '@/types/api'

import type {
  CycleMenu,
  CycleMenuFilters,
  CreateCycleMenuInput,
  UpdateCycleMenuInput,
  MealPeriod,
  MenuDay,
  MenuItem,
  PauseBehavior,
  MenuCalendarFilters,
  UpdateMealPeriodsInput,
} from '../types'

const API_BASE = '/api/v1'

/**
 * Cycle Menus API
 */
export const cycleMenusApi = {
  /**
   * List all cycle menus with optional filters
   */
  list: async (filters?: CycleMenuFilters): Promise<PaginatedResponse<CycleMenu>> => {
    const statusFilter = Array.isArray(filters?.status)
      ? filters.status.join(',')
      : filters?.status

    const url = buildUrl(`${API_BASE}/cycle-menus`, {
      'page[number]': filters?.page,
      'page[size]': filters?.perPage,
      'filter[status]': statusFilter,
      'filter[search]': filters?.search,
      sort: filters?.sortBy
        ? `${filters.sortDirection === 'desc' ? '-' : ''}${filters.sortBy}`
        : undefined,
    })
    return apiGet(url)
  },

  /**
   * Get a single cycle menu by ID
   */
  get: async (id: string): Promise<JsonApiResponse<CycleMenu>> => {
    return apiGet(`${API_BASE}/cycle-menus/${id}?include=days,days.items`)
  },

  /**
   * Create a new cycle menu
   */
  create: async (data: CreateCycleMenuInput): Promise<JsonApiResponse<CycleMenu>> => {
    const body = buildJsonApiBody<Record<string, unknown>>('cycle-menus', {
      name: data.name,
      description: data.description,
      cycle_length_days: data.cycleLengthDays,
      starts_on: data.startsOn,
    })
    return apiPost(`${API_BASE}/cycle-menus`, body)
  },

  /**
   * Update an existing cycle menu
   */
  update: async (
    id: string,
    data: UpdateCycleMenuInput
  ): Promise<JsonApiResponse<CycleMenu>> => {
    const attributes: Record<string, unknown> = {}

    if (data.name !== undefined) attributes.name = data.name
    if (data.description !== undefined) attributes.description = data.description
    if (data.cycleLengthDays !== undefined)
      attributes.cycle_length_days = data.cycleLengthDays
    if (data.startsOn !== undefined) attributes.starts_on = data.startsOn

    const body = buildJsonApiBody('cycle-menus', attributes, id)
    return apiPatch(`${API_BASE}/cycle-menus/${id}`, body)
  },

  /**
   * Submit menu for review
   */
  submitForReview: async (
    id: string,
    comment?: string
  ): Promise<JsonApiResponse<CycleMenu>> => {
    return apiPost(`${API_BASE}/cycle-menus/${id}/submit-for-review`, {
      data: {
        type: 'menu-submission',
        attributes: comment ? { comment } : {},
      },
    })
  },

  /**
   * Approve a menu
   */
  approve: async (id: string, comment?: string): Promise<JsonApiResponse<CycleMenu>> => {
    return apiPost(`${API_BASE}/cycle-menus/${id}/approve`, {
      data: {
        type: 'menu-approval',
        attributes: comment ? { comment } : {},
      },
    })
  },

  /**
   * Reject a menu
   */
  reject: async (id: string, comment?: string): Promise<JsonApiResponse<CycleMenu>> => {
    return apiPost(`${API_BASE}/cycle-menus/${id}/reject`, {
      data: {
        type: 'menu-rejection',
        attributes: comment ? { comment } : {},
      },
    })
  },

  /**
   * Publish a menu
   */
  publish: async (id: string): Promise<JsonApiResponse<CycleMenu>> => {
    return apiPost(`${API_BASE}/cycle-menus/${id}/publish`)
  },

  /**
   * Pause a menu
   */
  pause: async (
    id: string,
    pauseBehavior: PauseBehavior
  ): Promise<JsonApiResponse<CycleMenu>> => {
    return apiPost(`${API_BASE}/cycle-menus/${id}/pause`, {
      data: {
        type: 'menu-pause',
        attributes: {
          pause_behavior: pauseBehavior,
        },
      },
    })
  },

  /**
   * Resume a paused menu
   */
  resume: async (id: string): Promise<JsonApiResponse<CycleMenu>> => {
    return apiPost(`${API_BASE}/cycle-menus/${id}/resume`)
  },

  /**
   * Archive a menu
   */
  archive: async (id: string): Promise<JsonApiResponse<CycleMenu>> => {
    return apiPost(`${API_BASE}/cycle-menus/${id}/archive`)
  },

  /**
   * Get menus pending approval
   */
  getApprovalQueue: async (): Promise<PaginatedResponse<CycleMenu>> => {
    return apiGet(`${API_BASE}/cycle-menus/approval-queue`)
  },

  /**
   * Get calendar view of menus
   */
  getCalendar: async (
    filters: MenuCalendarFilters
  ): Promise<JsonApiResponse<CycleMenu[]>> => {
    const url = buildUrl(`${API_BASE}/cycle-menus/calendar`, {
      'filter[start_date]': filters.startDate,
      'filter[end_date]': filters.endDate,
    })
    return apiGet(url)
  },

  /**
   * Add a day to a menu
   */
  addDay: async (
    menuId: string,
    dayNumber: number
  ): Promise<JsonApiResponse<MenuDay>> => {
    return apiPost(`${API_BASE}/cycle-menus/${menuId}/days`, {
      data: {
        type: 'menu-days',
        attributes: {
          day_number: dayNumber,
        },
      },
    })
  },

  /**
   * Add an item to a menu day
   */
  addItem: async (
    menuId: string,
    dayId: string,
    data: { mealPeriodId: string; recipeId: string; sortOrder?: number }
  ): Promise<JsonApiResponse<MenuItem>> => {
    return apiPost(`${API_BASE}/cycle-menus/${menuId}/days/${dayId}/items`, {
      data: {
        type: 'menu-items',
        attributes: {
          meal_period_id: data.mealPeriodId,
          recipe_id: data.recipeId,
          sort_order: data.sortOrder ?? 0,
        },
      },
    })
  },

  /**
   * Remove an item from a menu
   */
  removeItem: async (menuId: string, itemId: string): Promise<void> => {
    return apiDelete(`${API_BASE}/cycle-menus/${menuId}/items/${itemId}`)
  },
}

/**
 * Meal Periods API
 */
export const mealPeriodsApi = {
  /**
   * Get tenant's meal periods
   */
  list: async (): Promise<JsonApiResponse<MealPeriod[]>> => {
    return apiGet(`${API_BASE}/tenant/meal-periods`)
  },

  /**
   * Update tenant's meal periods (replaces all)
   */
  update: async (data: UpdateMealPeriodsInput): Promise<JsonApiResponse<MealPeriod[]>> => {
    return apiPatch(`${API_BASE}/tenant/meal-periods`, {
      data: {
        type: 'meal-periods-config',
        attributes: {
          meal_periods: data.mealPeriods.map((mp, index) => ({
            id: mp.id,
            name: mp.name,
            sort_order: mp.sortOrder ?? index,
          })),
        },
      },
    })
  },
}
