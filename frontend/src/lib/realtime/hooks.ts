'use client'

import { useQueryClient } from '@tanstack/react-query'
import { useEffect, useCallback } from 'react'

import { useEcho } from '@/providers/EchoProvider'
import { useNotificationsStore } from '@/stores/notifications'

import { channels, events } from './channels'

/**
 * Hook for subscribing to private channels.
 * Automatically manages subscription lifecycle.
 */
export function usePrivateChannel<T>(
  channelName: string,
  event: string,
  callback: (data: T) => void,
  enabled: boolean = true
) {
  const { echo } = useEcho()

  useEffect(() => {
    if (!echo || !enabled || !channelName) {
      return
    }

    const channel = echo.private(channelName)
    channel.listen(event, callback)

    return () => {
      channel.stopListening(event)
    }
  }, [echo, channelName, event, callback, enabled])
}

/**
 * Hook for subscribing to public channels.
 */
export function useChannel<T>(
  channelName: string,
  event: string,
  callback: (data: T) => void,
  enabled: boolean = true
) {
  const { echo } = useEcho()

  useEffect(() => {
    if (!echo || !enabled || !channelName) {
      return
    }

    const channel = echo.channel(channelName)
    channel.listen(event, callback)

    return () => {
      channel.stopListening(event)
    }
  }, [echo, channelName, event, callback, enabled])
}

/**
 * Hook for presence channels (shows who's online).
 */
export function usePresenceChannel(
  channelName: string,
  options?: {
    onHere?: (users: unknown[]) => void
    onJoining?: (user: unknown) => void
    onLeaving?: (user: unknown) => void
  }
) {
  const { echo } = useEcho()

  useEffect(() => {
    if (!echo || !channelName) {
      return
    }

    const channel = echo.join(channelName)

    if (options?.onHere) {
      channel.here(options.onHere)
    }
    if (options?.onJoining) {
      channel.joining(options.onJoining)
    }
    if (options?.onLeaving) {
      channel.leaving(options.onLeaving)
    }

    return () => {
      echo.leave(channelName)
    }
  }, [echo, channelName, options])
}

// ============================================
// Application-specific real-time hooks
// ============================================

interface OrderStatusChangedEvent {
  orderId: string
  status: string
  previousStatus: string
  updatedAt: string
}

/**
 * Hook for kitchen display real-time updates.
 * Invalidates queries when order status changes.
 */
export function useKitchenDisplayUpdates(tenantId: string) {
  const queryClient = useQueryClient()

  const handleOrderUpdate = useCallback(
    (data: OrderStatusChangedEvent) => {
      // Invalidate kitchen display query to refetch
      queryClient.invalidateQueries({ queryKey: ['kitchen-display'] })

      // Update specific order in cache for instant feedback
      queryClient.setQueryData(['orders', data.orderId], (old: unknown) => {
        if (!old || typeof old !== 'object') {
          return old
        }
        return { ...old, status: data.status }
      })
    },
    [queryClient]
  )

  usePrivateChannel(
    channels.tenant(tenantId),
    events.orderStatusChanged,
    handleOrderUpdate,
    !!tenantId
  )
}

interface MenuStatusChangedEvent {
  menuId: string
  status: string
  previousStatus: string
}

/**
 * Hook for approval queue updates.
 * Refreshes the queue when menus are approved/rejected.
 */
export function useApprovalQueueUpdates(tenantId: string) {
  const queryClient = useQueryClient()

  const handleMenuUpdate = useCallback(
    (_data: MenuStatusChangedEvent) => {
      queryClient.invalidateQueries({ queryKey: ['approval-queue'] })
      queryClient.invalidateQueries({ queryKey: ['menus'] })
    },
    [queryClient]
  )

  usePrivateChannel(
    channels.tenant(tenantId),
    events.menuStatusChanged,
    handleMenuUpdate,
    !!tenantId
  )
}

interface NotificationEvent {
  title: string
  message: string
  type: 'info' | 'success' | 'warning' | 'error'
}

/**
 * Hook for in-app notifications via WebSocket.
 * Shows toast notifications when received.
 */
export function useNotificationChannel(userId: string) {
  const { addNotification } = useNotificationsStore()

  const handleNotification = useCallback(
    (data: NotificationEvent) => {
      addNotification({
        type: data.type,
        title: data.title,
        message: data.message,
      })
    },
    [addNotification]
  )

  usePrivateChannel(
    channels.user(userId),
    events.notification,
    handleNotification,
    !!userId
  )
}

interface OrderCreatedEvent {
  orderId: string
  customerId: string
  totalAmount: number
}

/**
 * Hook for new order notifications in the dashboard.
 */
export function useNewOrderUpdates(tenantId: string) {
  const queryClient = useQueryClient()
  const { addNotification } = useNotificationsStore()

  const handleNewOrder = useCallback(
    (data: OrderCreatedEvent) => {
      queryClient.invalidateQueries({ queryKey: ['orders'] })
      queryClient.invalidateQueries({ queryKey: ['dashboard-stats'] })

      addNotification({
        type: 'info',
        title: 'New Order Received',
        message: `Order #${data.orderId.slice(0, 8)} has been placed.`,
      })
    },
    [queryClient, addNotification]
  )

  usePrivateChannel(
    channels.tenant(tenantId),
    events.orderCreated,
    handleNewOrder,
    !!tenantId
  )
}
