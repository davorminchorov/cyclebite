'use client'

import Link from 'next/link'

import { Badge } from '@/components/ui/Badge'

import type { RecentOrder } from '../types'

const statusStyles: Record<RecentOrder['status'], { label: string; variant: 'default' | 'success' | 'warning' | 'error' }> = {
  placed: { label: 'Placed', variant: 'default' },
  confirmed: { label: 'Confirmed', variant: 'default' },
  in_preparation: { label: 'Preparing', variant: 'warning' },
  ready: { label: 'Ready', variant: 'success' },
  delivered: { label: 'Delivered', variant: 'success' },
  completed: { label: 'Completed', variant: 'success' },
  cancelled: { label: 'Cancelled', variant: 'error' },
}

interface RecentOrdersProps {
  orders?: RecentOrder[]
  isLoading?: boolean
}

export function RecentOrders({ orders, isLoading }: RecentOrdersProps) {
  const formatCurrency = (cents: number) => {
    return new Intl.NumberFormat('en-US', {
      style: 'currency',
      currency: 'USD',
    }).format(cents / 100)
  }

  const formatDate = (dateString: string) => {
    return new Intl.DateTimeFormat('en-US', {
      month: 'short',
      day: 'numeric',
      hour: 'numeric',
      minute: '2-digit',
    }).format(new Date(dateString))
  }

  return (
    <div className="overflow-hidden rounded-lg bg-white shadow dark:bg-gray-800">
      <div className="px-4 py-5 sm:px-6">
        <div className="flex items-center justify-between">
          <h3 className="text-base font-semibold leading-6 text-gray-900 dark:text-white">
            Recent Orders
          </h3>
          <Link
            href="/orders"
            className="text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400"
          >
            View all
          </Link>
        </div>
      </div>
      <div className="border-t border-gray-200 dark:border-gray-700">
        {isLoading ? (
          <div className="divide-y divide-gray-200 dark:divide-gray-700">
            {[...Array(5)].map((_, i) => (
              <div key={i} className="px-4 py-4 sm:px-6">
                <div className="h-4 w-32 animate-pulse rounded bg-gray-200 dark:bg-gray-700" />
                <div className="mt-2 h-3 w-24 animate-pulse rounded bg-gray-200 dark:bg-gray-700" />
              </div>
            ))}
          </div>
        ) : orders && orders.length > 0 ? (
          <ul className="divide-y divide-gray-200 dark:divide-gray-700">
            {orders.map((order) => {
              const status = statusStyles[order.status]
              return (
                <li key={order.id}>
                  <Link
                    href={`/orders/${order.id}`}
                    className="block px-4 py-4 hover:bg-gray-50 dark:hover:bg-gray-700/50 sm:px-6"
                  >
                    <div className="flex items-center justify-between">
                      <div className="truncate">
                        <p className="truncate text-sm font-medium text-gray-900 dark:text-white">
                          {order.customerName}
                        </p>
                        <p className="mt-1 text-xs text-gray-500 dark:text-gray-400">
                          {formatDate(order.createdAt)}
                        </p>
                      </div>
                      <div className="ml-4 flex flex-shrink-0 items-center gap-3">
                        <Badge variant={status.variant}>{status.label}</Badge>
                        <span className="text-sm font-medium text-gray-900 dark:text-white">
                          {formatCurrency(order.total)}
                        </span>
                      </div>
                    </div>
                  </Link>
                </li>
              )
            })}
          </ul>
        ) : (
          <div className="px-4 py-8 text-center">
            <p className="text-sm text-gray-500 dark:text-gray-400">No recent orders</p>
          </div>
        )}
      </div>
    </div>
  )
}
