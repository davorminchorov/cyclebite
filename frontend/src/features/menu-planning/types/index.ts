/**
 * Menu status enum
 */
export type MenuStatus =
  | 'draft'
  | 'pending_review'
  | 'approved'
  | 'published'
  | 'paused'
  | 'archived'

/**
 * Pause behavior when menu is paused
 */
export type PauseBehavior = 'skip' | 'reset' | 'hold'

/**
 * Meal period attributes from API
 */
export interface MealPeriodAttributes {
  name: string
  sortOrder: number
  translations: Record<string, string> | null
  createdAt: string
  updatedAt: string
}

/**
 * Meal period resource from JSON:API
 */
export interface MealPeriod {
  id: string
  type: 'meal-periods'
  attributes: MealPeriodAttributes
}

/**
 * Menu item attributes from API
 */
export interface MenuItemAttributes {
  menuDayId: string
  mealPeriodId: string
  recipeId: string
  sortOrder: number
  createdAt: string
  updatedAt: string
}

/**
 * Menu item resource from JSON:API
 */
export interface MenuItem {
  id: string
  type: 'menu-items'
  attributes: MenuItemAttributes
  relationships?: {
    recipe?: {
      data: { type: 'recipes'; id: string } | null
    }
    mealPeriod?: {
      data: { type: 'meal-periods'; id: string } | null
    }
  }
}

/**
 * Menu day attributes from API
 */
export interface MenuDayAttributes {
  cycleMenuId: string
  dayNumber: number
  createdAt: string
  updatedAt: string
}

/**
 * Menu day resource from JSON:API
 */
export interface MenuDay {
  id: string
  type: 'menu-days'
  attributes: MenuDayAttributes
  relationships?: {
    items?: {
      data: Array<{ type: 'menu-items'; id: string }>
    }
  }
}

/**
 * Cycle menu attributes from API
 */
export interface CycleMenuAttributes {
  name: string
  description: string | null
  cycleLengthDays: number
  status: MenuStatus
  startsOn: string | null
  pauseBehavior: PauseBehavior | null
  createdBy: string | null
  approvedBy: string | null
  publishedAt: string | null
  createdAt: string
  updatedAt: string
}

/**
 * Cycle menu resource from JSON:API
 */
export interface CycleMenu {
  id: string
  type: 'cycle-menus'
  attributes: CycleMenuAttributes
  relationships?: {
    days?: {
      data: Array<{ type: 'menu-days'; id: string }>
      links?: { related: string }
    }
    createdByUser?: {
      data: { type: 'users'; id: string } | null
    }
    approvedByUser?: {
      data: { type: 'users'; id: string } | null
    }
  }
}

/**
 * Expanded cycle menu with included relationships
 */
export interface CycleMenuWithDays extends CycleMenu {
  included?: {
    days: MenuDay[]
    items: MenuItem[]
    mealPeriods: MealPeriod[]
  }
}

/**
 * Input types for creating cycle menus
 */
export interface CreateCycleMenuInput {
  name: string
  description?: string | null
  cycleLengthDays: number
  startsOn?: string | null
}

export type UpdateCycleMenuInput = Partial<CreateCycleMenuInput>

/**
 * Input for adding menu item
 */
export interface AddMenuItemInput {
  menuDayId: string
  mealPeriodId: string
  recipeId: string
  sortOrder?: number
}

/**
 * Input for submitting menu for review
 */
export interface SubmitForReviewInput {
  comment?: string
}

/**
 * Input for approving/rejecting menu
 */
export interface ApprovalInput {
  comment?: string
}

/**
 * Input for pausing a menu
 */
export interface PauseMenuInput {
  pauseBehavior: PauseBehavior
}

/**
 * Filter options for listing menus
 */
export interface CycleMenuFilters {
  page?: number
  perPage?: number
  status?: MenuStatus | MenuStatus[]
  search?: string
  sortBy?: 'name' | 'startsOn' | 'createdAt' | 'status'
  sortDirection?: 'asc' | 'desc'
}

/**
 * Calendar view filter options
 */
export interface MenuCalendarFilters {
  startDate: string
  endDate: string
}

/**
 * Meal period update input
 */
export interface UpdateMealPeriodsInput {
  mealPeriods: Array<{
    id?: string
    name: string
    sortOrder: number
  }>
}
