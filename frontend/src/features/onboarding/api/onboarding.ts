import { apiFetch } from '@/lib/api/client'

import type {
  TenantInfo,
  MealPeriod,
  CategoryInfo,
  RecipeInfo,
  MenuInfo,
  TeamInvite,
  OnboardingProgress,
} from '../types'

const API_BASE = '/api/v1'

export const onboardingApi = {
  /**
   * Check if onboarding is complete
   */
  getProgress: async (): Promise<OnboardingProgress> => {
    const response = await apiFetch<{ data: { attributes: OnboardingProgress } }>(
      `${API_BASE}/onboarding/progress`
    )
    return response.data.attributes
  },

  /**
   * Save tenant info (Step 1)
   */
  saveTenantInfo: async (data: TenantInfo): Promise<void> => {
    await apiFetch(`${API_BASE}/onboarding/tenant`, {
      method: 'POST',
      body: JSON.stringify({
        data: {
          type: 'tenant',
          attributes: data,
        },
      }),
    })
  },

  /**
   * Save meal periods (Step 2)
   */
  saveMealPeriods: async (periods: MealPeriod[]): Promise<MealPeriod[]> => {
    const response = await apiFetch<{
      data: Array<{ id: string; attributes: Omit<MealPeriod, 'id'> }>
    }>(`${API_BASE}/onboarding/meal-periods`, {
      method: 'POST',
      body: JSON.stringify({
        data: periods.map((p, index) => ({
          type: 'meal-period',
          attributes: { name: p.name, sortOrder: index },
        })),
      }),
    })
    return response.data.map((item) => ({
      id: item.id,
      ...item.attributes,
    }))
  },

  /**
   * Create first category (Step 3)
   */
  createCategory: async (data: Omit<CategoryInfo, 'id'>): Promise<CategoryInfo> => {
    const response = await apiFetch<{
      data: { id: string; attributes: Omit<CategoryInfo, 'id'> }
    }>(`${API_BASE}/onboarding/category`, {
      method: 'POST',
      body: JSON.stringify({
        data: {
          type: 'category',
          attributes: data,
        },
      }),
    })
    return {
      id: response.data.id,
      ...response.data.attributes,
    }
  },

  /**
   * Create first recipe (Step 4)
   */
  createRecipe: async (data: Omit<RecipeInfo, 'id'>): Promise<RecipeInfo> => {
    const response = await apiFetch<{
      data: { id: string; attributes: Omit<RecipeInfo, 'id'> }
    }>(`${API_BASE}/onboarding/recipe`, {
      method: 'POST',
      body: JSON.stringify({
        data: {
          type: 'recipe',
          attributes: {
            name: data.name,
            description: data.description,
            category_id: data.categoryId,
            base_price_cents: data.basePriceCents,
          },
        },
      }),
    })
    return {
      id: response.data.id,
      name: response.data.attributes.name,
      description: response.data.attributes.description,
      categoryId: data.categoryId,
      basePriceCents: data.basePriceCents,
    }
  },

  /**
   * Create first menu (Step 5)
   */
  createMenu: async (data: Omit<MenuInfo, 'id'>): Promise<MenuInfo> => {
    const response = await apiFetch<{
      data: { id: string; attributes: Omit<MenuInfo, 'id'> }
    }>(`${API_BASE}/onboarding/menu`, {
      method: 'POST',
      body: JSON.stringify({
        data: {
          type: 'menu',
          attributes: {
            name: data.name,
            description: data.description,
            cycle_length_days: data.cycleLengthDays,
            starts_on: data.startsOn,
          },
        },
      }),
    })
    return {
      id: response.data.id,
      ...response.data.attributes,
    }
  },

  /**
   * Send team invites (Step 6)
   */
  sendInvites: async (invites: TeamInvite[]): Promise<void> => {
    if (invites.length === 0) return

    await apiFetch(`${API_BASE}/onboarding/invites`, {
      method: 'POST',
      body: JSON.stringify({
        data: invites.map((invite) => ({
          type: 'invite',
          attributes: invite,
        })),
      }),
    })
  },

  /**
   * Mark onboarding as complete
   */
  complete: async (): Promise<void> => {
    await apiFetch(`${API_BASE}/onboarding/complete`, {
      method: 'POST',
    })
  },
}
