'use client'

import { DashboardStats } from '@/features/dashboard/components/DashboardStats'
import { QuickActions } from '@/features/dashboard/components/QuickActions'
import { RecentOrders } from '@/features/dashboard/components/RecentOrders'
import { UpcomingMenus } from '@/features/dashboard/components/UpcomingMenus'
import {
  useDashboardStats,
  useRecentOrders,
  useUpcomingMenus,
} from '@/features/dashboard/hooks/useDashboard'

export function DashboardContent() {
  const { data: stats, isLoading: statsLoading } = useDashboardStats()
  const { data: recentOrders, isLoading: ordersLoading } = useRecentOrders()
  const { data: upcomingMenus, isLoading: menusLoading } = useUpcomingMenus()

  return (
    <>
      {/* Stats Overview */}
      <DashboardStats stats={stats} isLoading={statsLoading} />

      {/* Main Content Grid */}
      <div className="grid grid-cols-1 gap-8 lg:grid-cols-3">
        {/* Recent Orders - Takes 2 columns */}
        <div className="lg:col-span-2">
          <RecentOrders orders={recentOrders} isLoading={ordersLoading} />
        </div>

        {/* Sidebar - Takes 1 column */}
        <div className="space-y-8">
          <QuickActions />
          <UpcomingMenus menus={upcomingMenus} isLoading={menusLoading} />
        </div>
      </div>
    </>
  )
}
