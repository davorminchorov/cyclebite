import { create } from 'zustand'

export interface Notification {
  id: string
  type: 'success' | 'error' | 'warning' | 'info'
  title: string
  message?: string
  duration?: number
}

interface NotificationsState {
  notifications: Notification[]
  addNotification: (notification: Omit<Notification, 'id'>) => void
  removeNotification: (id: string) => void
  clearAll: () => void
}

export const useNotificationsStore = create<NotificationsState>((set) => ({
  notifications: [],

  addNotification: (notification) => {
    const id = Math.random().toString(36).substring(7)
    const duration = notification.duration ?? 5000

    set((state) => ({
      notifications: [...state.notifications, { ...notification, id }],
    }))

    if (duration > 0) {
      setTimeout(() => {
        set((state) => ({
          notifications: state.notifications.filter((n) => n.id !== id),
        }))
      }, duration)
    }
  },

  removeNotification: (id) =>
    set((state) => ({
      notifications: state.notifications.filter((n) => n.id !== id),
    })),

  clearAll: () => set({ notifications: [] }),
}))

// Convenience functions for toast notifications
export const toast = {
  success: (title: string, message?: string) =>
    useNotificationsStore.getState().addNotification({ type: 'success', title, message }),
  error: (title: string, message?: string) =>
    useNotificationsStore.getState().addNotification({ type: 'error', title, message }),
  warning: (title: string, message?: string) =>
    useNotificationsStore.getState().addNotification({ type: 'warning', title, message }),
  info: (title: string, message?: string) =>
    useNotificationsStore.getState().addNotification({ type: 'info', title, message }),
}
