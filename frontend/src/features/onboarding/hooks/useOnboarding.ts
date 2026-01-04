import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query'

import { onboardingApi } from '../api/onboarding'
import type {
  TenantInfo,
  MealPeriod,
  CategoryInfo,
  RecipeInfo,
  MenuInfo,
  TeamInvite,
} from '../types'

export const onboardingKeys = {
  all: ['onboarding'] as const,
  progress: () => [...onboardingKeys.all, 'progress'] as const,
}

export function useOnboardingProgress() {
  return useQuery({
    queryKey: onboardingKeys.progress(),
    queryFn: () => onboardingApi.getProgress(),
  })
}

export function useSaveTenantInfo() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (data: TenantInfo) => onboardingApi.saveTenantInfo(data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: onboardingKeys.progress() })
    },
  })
}

export function useSaveMealPeriods() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (periods: MealPeriod[]) => onboardingApi.saveMealPeriods(periods),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: onboardingKeys.progress() })
    },
  })
}

export function useCreateCategory() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (data: Omit<CategoryInfo, 'id'>) => onboardingApi.createCategory(data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: onboardingKeys.progress() })
    },
  })
}

export function useCreateRecipe() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (data: Omit<RecipeInfo, 'id'>) => onboardingApi.createRecipe(data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: onboardingKeys.progress() })
    },
  })
}

export function useCreateMenu() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (data: Omit<MenuInfo, 'id'>) => onboardingApi.createMenu(data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: onboardingKeys.progress() })
    },
  })
}

export function useSendInvites() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (invites: TeamInvite[]) => onboardingApi.sendInvites(invites),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: onboardingKeys.progress() })
    },
  })
}

export function useCompleteOnboarding() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: () => onboardingApi.complete(),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: onboardingKeys.progress() })
    },
  })
}
