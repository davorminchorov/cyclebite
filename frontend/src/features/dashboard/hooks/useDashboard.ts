import { useQuery } from '@tanstack/react-query'

import { dashboardApi } from '../api/dashboard'

export const dashboardKeys = {
  all: ['dashboard'] as const,
  stats: () => [...dashboardKeys.all, 'stats'] as const,
  recentOrders: () => [...dashboardKeys.all, 'recent-orders'] as const,
  upcomingMenus: () => [...dashboardKeys.all, 'upcoming-menus'] as const,
}

export function useDashboardStats() {
  return useQuery({
    queryKey: dashboardKeys.stats(),
    queryFn: () => dashboardApi.getStats(),
    staleTime: 60 * 1000, // 1 minute
  })
}

export function useRecentOrders(limit = 5) {
  return useQuery({
    queryKey: dashboardKeys.recentOrders(),
    queryFn: () => dashboardApi.getRecentOrders(limit),
    staleTime: 30 * 1000, // 30 seconds
  })
}

export function useUpcomingMenus(limit = 3) {
  return useQuery({
    queryKey: dashboardKeys.upcomingMenus(),
    queryFn: () => dashboardApi.getUpcomingMenus(limit),
    staleTime: 5 * 60 * 1000, // 5 minutes
  })
}
