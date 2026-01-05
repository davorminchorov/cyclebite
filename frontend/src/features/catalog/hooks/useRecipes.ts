import { useQuery, useMutation, useQueryClient } from '@tanstack/react-query'

import { toast } from '@/stores/notifications'

import { recipesApi } from '../api'
import type { RecipeFilters, CreateRecipeInput, UpdateRecipeInput } from '../types'

/**
 * Query keys for recipes
 */
export const recipeKeys = {
  all: ['recipes'] as const,
  lists: () => [...recipeKeys.all, 'list'] as const,
  list: (filters: RecipeFilters) => [...recipeKeys.lists(), filters] as const,
  details: () => [...recipeKeys.all, 'detail'] as const,
  detail: (id: string) => [...recipeKeys.details(), id] as const,
}

/**
 * Hook for fetching recipes list
 */
export function useRecipes(filters?: RecipeFilters) {
  return useQuery({
    queryKey: recipeKeys.list(filters ?? {}),
    queryFn: () => recipesApi.list(filters),
  })
}

/**
 * Hook for fetching a single recipe
 */
export function useRecipe(id: string) {
  return useQuery({
    queryKey: recipeKeys.detail(id),
    queryFn: () => recipesApi.get(id),
    enabled: !!id,
  })
}

/**
 * Hook for creating a recipe
 */
export function useCreateRecipe() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (data: CreateRecipeInput) => recipesApi.create(data),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: recipeKeys.lists() })
      toast.success('Recipe created', 'The recipe has been created successfully.')
    },
    onError: () => {
      toast.error('Failed to create recipe', 'Please check your input and try again.')
    },
  })
}

/**
 * Hook for updating a recipe
 */
export function useUpdateRecipe() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: ({ id, data }: { id: string; data: UpdateRecipeInput }) => recipesApi.update(id, data),
    onSuccess: (_, { id }) => {
      queryClient.invalidateQueries({ queryKey: recipeKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: recipeKeys.lists() })
      toast.success('Recipe updated', 'The recipe has been updated successfully.')
    },
    onError: () => {
      toast.error('Failed to update recipe', 'Please check your input and try again.')
    },
  })
}

/**
 * Hook for deleting a recipe
 */
export function useDeleteRecipe() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (id: string) => recipesApi.delete(id),
    onSuccess: () => {
      queryClient.invalidateQueries({ queryKey: recipeKeys.lists() })
      toast.success('Recipe deleted', 'The recipe has been deleted successfully.')
    },
    onError: () => {
      toast.error('Failed to delete recipe', 'Please try again.')
    },
  })
}

/**
 * Hook for activating a recipe
 */
export function useActivateRecipe() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (id: string) => recipesApi.activate(id),
    onSuccess: (_, id) => {
      queryClient.invalidateQueries({ queryKey: recipeKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: recipeKeys.lists() })
      toast.success('Recipe activated', 'The recipe is now available.')
    },
    onError: () => {
      toast.error('Failed to activate recipe', 'Please try again.')
    },
  })
}

/**
 * Hook for deactivating a recipe
 */
export function useDeactivateRecipe() {
  const queryClient = useQueryClient()

  return useMutation({
    mutationFn: (id: string) => recipesApi.deactivate(id),
    onSuccess: (_, id) => {
      queryClient.invalidateQueries({ queryKey: recipeKeys.detail(id) })
      queryClient.invalidateQueries({ queryKey: recipeKeys.lists() })
      toast.success('Recipe deactivated', 'The recipe is no longer available.')
    },
    onError: () => {
      toast.error('Failed to deactivate recipe', 'Please try again.')
    },
  })
}
