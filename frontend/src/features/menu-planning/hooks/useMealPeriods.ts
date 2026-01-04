import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query'

import { toast } from '@/stores/notifications'

import { mealPeriodsApi } from '../api'
import type { UpdateMealPeriodsInput } from '../types'

/**
 * Query keys for meal periods
 */
export const mealPeriodKeys = {
  all: ['meal-periods'] as const,
  list: () => [...mealPeriodKeys.all, 'list'] as const,
}

/**
 * Hook for fetching meal periods
 */
export function useMealPeriods() {
  return useQuery({
    queryKey: mealPeriodKeys.list(),
    queryFn: () => mealPeriodsApi.list(),
  })
}

/**
 * Hook for updating meal periods configuration
 */
export function useUpdateMealPeriods() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (data: UpdateMealPeriodsInput) => mealPeriodsApi.update(data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: mealPeriodKeys.list() })
      toast.success('Meal periods updated', 'Your meal periods have been saved.')
    },
    onError: () => {
      toast.error(
        'Failed to update meal periods',
        'Please check your input and try again.'
      )
    },
  })
}
