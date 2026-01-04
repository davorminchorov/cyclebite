import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query'

import { toast } from '@/stores/notifications'

import { cycleMenusApi } from '../api'
import type {
  CycleMenuFilters,
  CreateCycleMenuInput,
  UpdateCycleMenuInput,
  PauseBehavior,
  MenuCalendarFilters,
} from '../types'

/**
 * Query keys for cycle menus
 */
export const menuKeys = {
  all: ['cycle-menus'] as const,
  lists: () => [...menuKeys.all, 'list'] as const,
  list: (filters: CycleMenuFilters) => [...menuKeys.lists(), filters] as const,
  details: () => [...menuKeys.all, 'detail'] as const,
  detail: (id: string) => [...menuKeys.details(), id] as const,
  approvalQueue: () => [...menuKeys.all, 'approval-queue'] as const,
  calendar: (filters: MenuCalendarFilters) =>
    [...menuKeys.all, 'calendar', filters] as const,
}

/**
 * Hook for fetching cycle menus list
 */
export function useMenus(filters?: CycleMenuFilters) {
  return useQuery({
    queryKey: menuKeys.list(filters ?? {}),
    queryFn: () => cycleMenusApi.list(filters),
  })
}

/**
 * Hook for fetching a single cycle menu
 */
export function useMenu(id: string) {
  return useQuery({
    queryKey: menuKeys.detail(id),
    queryFn: () => cycleMenusApi.get(id),
    enabled: !!id,
  })
}

/**
 * Hook for fetching approval queue
 */
export function useApprovalQueue() {
  return useQuery({
    queryKey: menuKeys.approvalQueue(),
    queryFn: () => cycleMenusApi.getApprovalQueue(),
  })
}

/**
 * Hook for fetching calendar view
 */
export function useMenuCalendar(filters: MenuCalendarFilters) {
  return useQuery({
    queryKey: menuKeys.calendar(filters),
    queryFn: () => cycleMenusApi.getCalendar(filters),
    enabled: !!filters.startDate && !!filters.endDate,
  })
}

/**
 * Hook for creating a cycle menu
 */
export function useCreateMenu() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (data: CreateCycleMenuInput) => cycleMenusApi.create(data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: menuKeys.lists() })
      toast.success('Menu created', 'The cycle menu has been created successfully.')
    },
    onError: () => {
      toast.error('Failed to create menu', 'Please check your input and try again.')
    },
  })
}

/**
 * Hook for updating a cycle menu
 */
export function useUpdateMenu() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({ id, data }: { id: string; data: UpdateCycleMenuInput }) =>
      cycleMenusApi.update(id, data),
    onSuccess: (_, { id }) => {
      queryClient.invalidateQueries({ queryKey: menuKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: menuKeys.lists() })
      toast.success('Menu updated', 'The cycle menu has been updated successfully.')
    },
    onError: () => {
      toast.error('Failed to update menu', 'Please check your input and try again.')
    },
  })
}

/**
 * Hook for submitting menu for review
 */
export function useSubmitForReview() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({ id, comment }: { id: string; comment?: string }) =>
      cycleMenusApi.submitForReview(id, comment),
    onSuccess: (_, { id }) => {
      queryClient.invalidateQueries({ queryKey: menuKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: menuKeys.lists() })
      queryClient.invalidateQueries({ queryKey: menuKeys.approvalQueue() })
      toast.success('Submitted for review', 'The menu has been submitted for approval.')
    },
    onError: () => {
      toast.error('Failed to submit', 'Please try again.')
    },
  })
}

/**
 * Hook for approving a menu
 */
export function useApproveMenu() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({ id, comment }: { id: string; comment?: string }) =>
      cycleMenusApi.approve(id, comment),
    onSuccess: (_, { id }) => {
      queryClient.invalidateQueries({ queryKey: menuKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: menuKeys.lists() })
      queryClient.invalidateQueries({ queryKey: menuKeys.approvalQueue() })
      toast.success('Menu approved', 'The menu has been approved.')
    },
    onError: () => {
      toast.error('Failed to approve', 'Please try again.')
    },
  })
}

/**
 * Hook for rejecting a menu
 */
export function useRejectMenu() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({ id, comment }: { id: string; comment?: string }) =>
      cycleMenusApi.reject(id, comment),
    onSuccess: (_, { id }) => {
      queryClient.invalidateQueries({ queryKey: menuKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: menuKeys.lists() })
      queryClient.invalidateQueries({ queryKey: menuKeys.approvalQueue() })
      toast.success('Menu rejected', 'The menu has been sent back for revision.')
    },
    onError: () => {
      toast.error('Failed to reject', 'Please try again.')
    },
  })
}

/**
 * Hook for publishing a menu
 */
export function usePublishMenu() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (id: string) => cycleMenusApi.publish(id),
    onSuccess: (_, id) => {
      queryClient.invalidateQueries({ queryKey: menuKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: menuKeys.lists() })
      toast.success('Menu published', 'The menu is now live and available to customers.')
    },
    onError: () => {
      toast.error('Failed to publish', 'Please try again.')
    },
  })
}

/**
 * Hook for pausing a menu
 */
export function usePauseMenu() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({ id, pauseBehavior }: { id: string; pauseBehavior: PauseBehavior }) =>
      cycleMenusApi.pause(id, pauseBehavior),
    onSuccess: (_, { id }) => {
      queryClient.invalidateQueries({ queryKey: menuKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: menuKeys.lists() })
      toast.success('Menu paused', 'The menu has been paused.')
    },
    onError: () => {
      toast.error('Failed to pause', 'Please try again.')
    },
  })
}

/**
 * Hook for resuming a menu
 */
export function useResumeMenu() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (id: string) => cycleMenusApi.resume(id),
    onSuccess: (_, id) => {
      queryClient.invalidateQueries({ queryKey: menuKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: menuKeys.lists() })
      toast.success('Menu resumed', 'The menu has been resumed.')
    },
    onError: () => {
      toast.error('Failed to resume', 'Please try again.')
    },
  })
}

/**
 * Hook for archiving a menu
 */
export function useArchiveMenu() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (id: string) => cycleMenusApi.archive(id),
    onSuccess: (_, id) => {
      queryClient.invalidateQueries({ queryKey: menuKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: menuKeys.lists() })
      toast.success('Menu archived', 'The menu has been archived.')
    },
    onError: () => {
      toast.error('Failed to archive', 'Please try again.')
    },
  })
}

/**
 * Hook for adding a menu item
 */
export function useAddMenuItem() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({
      menuId,
      dayId,
      data,
    }: {
      menuId: string
      dayId: string
      data: { mealPeriodId: string; recipeId: string; sortOrder?: number }
    }) => cycleMenusApi.addItem(menuId, dayId, data),
    onSuccess: (_, { menuId }) => {
      queryClient.invalidateQueries({ queryKey: menuKeys.detail(menuId) })
      toast.success('Recipe added', 'The recipe has been added to the menu.')
    },
    onError: () => {
      toast.error('Failed to add recipe', 'Please try again.')
    },
  })
}

/**
 * Hook for removing a menu item
 */
export function useRemoveMenuItem() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({ menuId, itemId }: { menuId: string; itemId: string }) =>
      cycleMenusApi.removeItem(menuId, itemId),
    onSuccess: (_, { menuId }) => {
      queryClient.invalidateQueries({ queryKey: menuKeys.detail(menuId) })
      toast.success('Recipe removed', 'The recipe has been removed from the menu.')
    },
    onError: () => {
      toast.error('Failed to remove recipe', 'Please try again.')
    },
  })
}
