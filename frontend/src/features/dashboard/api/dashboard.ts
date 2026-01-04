import { apiFetch } from '@/lib/api/client'

import type { DashboardStats, RecentOrder, UpcomingMenu } from '../types'

const API_BASE = '/api/v1'

export const dashboardApi = {
  getStats: async (): Promise<DashboardStats> => {
    const response = await apiFetch<{ data: { attributes: DashboardStats } }>(
      `${API_BASE}/dashboard/stats`
    )
    return response.data.attributes
  },

  getRecentOrders: async (limit = 5): Promise<RecentOrder[]> => {
    const response = await apiFetch<{
      data: Array<{
        id: string
        attributes: Omit<RecentOrder, 'id'>
      }>
    }>(`${API_BASE}/dashboard/recent-orders?limit=${limit}`)
    return response.data.map((item) => ({
      id: item.id,
      ...item.attributes,
    }))
  },

  getUpcomingMenus: async (limit = 3): Promise<UpcomingMenu[]> => {
    const response = await apiFetch<{
      data: Array<{
        id: string
        attributes: Omit<UpcomingMenu, 'id'>
      }>
    }>(`${API_BASE}/dashboard/upcoming-menus?limit=${limit}`)
    return response.data.map((item) => ({
      id: item.id,
      ...item.attributes,
    }))
  },
}
