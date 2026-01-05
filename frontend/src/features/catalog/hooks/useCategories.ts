import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query'

import { toast } from '@/stores/notifications'

import { categoriesApi } from '../api'
import type { CategoryFilters, CreateCategoryInput, UpdateCategoryInput } from '../types'

/**
 * Query keys for categories
 */
export const categoryKeys = {
  all: ['categories'] as const,
  lists: () => [...categoryKeys.all, 'list'] as const,
  list: (filters: CategoryFilters) => [...categoryKeys.lists(), filters] as const,
  details: () => [...categoryKeys.all, 'detail'] as const,
  detail: (id: string) => [...categoryKeys.details(), id] as const,
}

/**
 * Hook for fetching categories list
 */
export function useCategories(filters?: CategoryFilters) {
  return useQuery({
    queryKey: categoryKeys.list(filters ?? {}),
    queryFn: () => categoriesApi.list(filters),
  })
}

/**
 * Hook for fetching a single category
 */
export function useCategory(id: string) {
  return useQuery({
    queryKey: categoryKeys.detail(id),
    queryFn: () => categoriesApi.get(id),
    enabled: !!id,
  })
}

/**
 * Hook for creating a category
 */
export function useCreateCategory() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (data: CreateCategoryInput) => categoriesApi.create(data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: categoryKeys.lists() })
      toast.success('Category created', 'The category has been created successfully.')
    },
    onError: () => {
      toast.error('Failed to create category', 'Please check your input and try again.')
    },
  })
}

/**
 * Hook for updating a category
 */
export function useUpdateCategory() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({ id, data }: { id: string; data: UpdateCategoryInput }) => categoriesApi.update(id, data),
    onSuccess: (_, { id }) => {
      queryClient.invalidateQueries({ queryKey: categoryKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: categoryKeys.lists() })
      toast.success('Category updated', 'The category has been updated successfully.')
    },
    onError: () => {
      toast.error('Failed to update category', 'Please check your input and try again.')
    },
  })
}

/**
 * Hook for deleting a category
 */
export function useDeleteCategory() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (id: string) => categoriesApi.delete(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: categoryKeys.lists() })
      toast.success('Category deleted', 'The category has been deleted successfully.')
    },
    onError: () => {
      toast.error('Failed to delete category', 'Please try again.')
    },
  })
}

/**
 * Hook for reordering categories
 */
export function useReorderCategories() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (orderedIds: string[]) => categoriesApi.reorder(orderedIds),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: categoryKeys.lists() })
      toast.success('Categories reordered', 'The category order has been updated.')
    },
    onError: () => {
      toast.error('Failed to reorder categories', 'Please try again.')
    },
  })
}
