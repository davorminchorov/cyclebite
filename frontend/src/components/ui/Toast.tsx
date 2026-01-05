'use client'

import { Transition } from '@headlessui/react'
import {
  CheckCircleIcon,
  ExclamationCircleIcon,
  ExclamationTriangleIcon,
  InformationCircleIcon,
  XMarkIcon,
} from '@heroicons/react/24/outline'
import { Fragment } from 'react'

import { cn } from '@/lib/utils/cn'
import { useNotificationsStore, type Notification } from '@/stores/notifications'

const icons = {
  success: CheckCircleIcon,
  error: ExclamationCircleIcon,
  warning: ExclamationTriangleIcon,
  info: InformationCircleIcon,
}

const iconColors = {
  success: 'text-success',
  error: 'text-error',
  warning: 'text-warning',
  info: 'text-info',
}

const bgColors = {
  success: 'bg-success-light/50 dark:bg-success-dark/10',
  error: 'bg-error-light/50 dark:bg-error-dark/10',
  warning: 'bg-warning-light/50 dark:bg-warning-dark/10',
  info: 'bg-info-light/50 dark:bg-info-dark/10',
}

interface ToastProps {
  notification: Notification
  onDismiss: () => void
}

function Toast({ notification, onDismiss }: ToastProps) {
  const Icon = icons[notification.type]

  return (
    <div
      className={cn(
        'pointer-events-auto w-full max-w-sm overflow-hidden rounded-lg shadow-lg ring-1 ring-black/5',
        'bg-white dark:bg-gray-800',
        bgColors[notification.type]
      )}
    >
      <div className="p-4">
        <div className="flex items-start">
          <div className="shrink-0">
            <Icon className={cn('h-6 w-6', iconColors[notification.type])} aria-hidden="true" />
          </div>
          <div className="ml-3 w-0 flex-1 pt-0.5">
            <p className="text-sm font-medium text-gray-900 dark:text-white">
              {notification.title}
            </p>
            {notification.message && (
              <p className="mt-1 text-sm text-gray-500 dark:text-gray-400">
                {notification.message}
              </p>
            )}
          </div>
          <div className="ml-4 flex shrink-0">
            <button
              type="button"
              className={cn(
                'inline-flex rounded-md text-gray-400 hover:text-gray-500 focus-ring',
                'dark:text-gray-500 dark:hover:text-gray-400'
              )}
              onClick={onDismiss}
            >
              <span className="sr-only">Close</span>
              <XMarkIcon className="h-5 w-5" aria-hidden="true" />
            </button>
          </div>
        </div>
      </div>
    </div>
  )
}

export function ToastContainer() {
  const { notifications, removeNotification } = useNotificationsStore()

  return (
    <div
      aria-live="assertive"
      className="pointer-events-none fixed inset-0 z-50 flex items-end px-4 py-6 sm:items-start sm:p-6"
    >
      <div className="flex w-full flex-col items-center gap-4 sm:items-end">
        {notifications.map((notification) => (
          <Transition
            key={notification.id}
            as={Fragment}
            show={true}
            appear={true}
            enter="transform ease-out duration-300 transition"
            enterFrom="translate-y-2 opacity-0 sm:translate-y-0 sm:translate-x-2"
            enterTo="translate-y-0 opacity-100 sm:translate-x-0"
            leave="transition ease-in duration-100"
            leaveFrom="opacity-100"
            leaveTo="opacity-0"
          >
            <Toast
              notification={notification}
              onDismiss={() => removeNotification(notification.id)}
            />
          </Transition>
        ))}
      </div>
    </div>
  )
}
