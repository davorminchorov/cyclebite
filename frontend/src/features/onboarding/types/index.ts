export type OnboardingStep =
  | 'tenant'
  | 'meal-periods'
  | 'category'
  | 'recipe'
  | 'menu'
  | 'team'
  | 'complete'

export interface OnboardingState {
  currentStep: OnboardingStep
  completedSteps: OnboardingStep[]
  tenant: TenantInfo | null
  mealPeriods: MealPeriod[]
  category: CategoryInfo | null
  recipe: RecipeInfo | null
  menu: MenuInfo | null
  teamInvites: TeamInvite[]
}

export interface TenantInfo {
  name: string
  timezone: string
  locale: string
  currency: string
}

export interface MealPeriod {
  id?: string
  name: string
  sortOrder: number
}

export interface CategoryInfo {
  id?: string
  name: string
  description?: string
}

export interface RecipeInfo {
  id?: string
  name: string
  description?: string
  categoryId: string
  basePriceCents: number
}

export interface MenuInfo {
  id?: string
  name: string
  description?: string
  cycleLengthDays: number
  startsOn: string
}

export interface TeamInvite {
  email: string
  role: 'admin' | 'menu_manager' | 'sales_manager' | 'kitchen_staff'
}

export interface OnboardingProgress {
  isComplete: boolean
  completedAt?: string
}
