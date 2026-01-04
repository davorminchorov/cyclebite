'use client'

import {
  ShoppingCartIcon,
  ClipboardDocumentCheckIcon,
  UsersIcon,
  CurrencyDollarIcon,
  ArrowTrendingUpIcon,
  ArrowTrendingDownIcon,
} from '@heroicons/react/24/outline'

import { cn } from '@/lib/utils/cn'

import type { DashboardStats as DashboardStatsType } from '../types'

interface StatCardProps {
  name: string
  value: string | number
  change?: number
  changeLabel?: string
  icon: React.ComponentType<{ className?: string }>
}

function StatCard({ name, value, change, changeLabel, icon: Icon }: StatCardProps) {
  const isPositive = change && change > 0
  const isNegative = change && change < 0

  return (
    <div className="overflow-hidden rounded-lg bg-white px-4 py-5 shadow dark:bg-gray-800 sm:p-6">
      <div className="flex items-center">
        <div className="flex-shrink-0">
          <Icon className="h-8 w-8 text-gray-400 dark:text-gray-500" aria-hidden="true" />
        </div>
        <div className="ml-5 w-0 flex-1">
          <dl>
            <dt className="truncate text-sm font-medium text-gray-500 dark:text-gray-400">
              {name}
            </dt>
            <dd className="flex items-baseline">
              <div className="text-2xl font-semibold text-gray-900 dark:text-white">{value}</div>
              {change !== undefined && (
                <div
                  className={cn(
                    'ml-2 flex items-baseline text-sm font-semibold',
                    isPositive && 'text-green-600 dark:text-green-400',
                    isNegative && 'text-red-600 dark:text-red-400',
                    !isPositive && !isNegative && 'text-gray-500 dark:text-gray-400'
                  )}
                >
                  {isPositive && (
                    <ArrowTrendingUpIcon className="h-4 w-4 flex-shrink-0 self-center" />
                  )}
                  {isNegative && (
                    <ArrowTrendingDownIcon className="h-4 w-4 flex-shrink-0 self-center" />
                  )}
                  <span className="ml-1">
                    {isPositive && '+'}
                    {change}%
                  </span>
                  {changeLabel && (
                    <span className="ml-1 text-gray-500 dark:text-gray-400">{changeLabel}</span>
                  )}
                </div>
              )}
            </dd>
          </dl>
        </div>
      </div>
    </div>
  )
}

interface DashboardStatsProps {
  stats?: DashboardStatsType
  isLoading?: boolean
}

export function DashboardStats({ stats, isLoading }: DashboardStatsProps) {
  if (isLoading) {
    return (
      <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
        {[...Array(4)].map((_, i) => (
          <div
            key={i}
            className="h-[104px] animate-pulse rounded-lg bg-gray-200 dark:bg-gray-700"
          />
        ))}
      </div>
    )
  }

  const formatCurrency = (cents: number) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
    }).format(cents / 100)
  }

  return (
    <div className="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">
      <StatCard
        name="Orders Today"
        value={stats?.ordersToday ?? 0}
        change={stats?.ordersTodayChange}
        changeLabel="vs yesterday"
        icon={ShoppingCartIcon}
      />
      <StatCard
        name="Pending Approvals"
        value={stats?.pendingApprovals ?? 0}
        icon={ClipboardDocumentCheckIcon}
      />
      <StatCard
        name="Active Customers"
        value={stats?.activeCustomers ?? 0}
        change={stats?.activeCustomersChange}
        changeLabel="this month"
        icon={UsersIcon}
      />
      <StatCard
        name="Revenue This Month"
        value={formatCurrency(stats?.revenueThisMonth ?? 0)}
        change={stats?.revenueThisMonthChange}
        changeLabel="vs last month"
        icon={CurrencyDollarIcon}
      />
    </div>
  )
}
