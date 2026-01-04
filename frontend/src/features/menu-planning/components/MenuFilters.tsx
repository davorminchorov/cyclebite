'use client'

import { FunnelIcon, XMarkIcon } from '@heroicons/react/24/outline'
import { useCallback, useState } from 'react'

import { cn } from '@/lib/utils/cn'

import { menuStatusValues } from '../schemas'
import type { CycleMenuFilters, MenuStatus } from '../types'

interface MenuFiltersProps {
  filters: CycleMenuFilters
  onChange: (filters: CycleMenuFilters) => void
}

const statusLabels: Record<MenuStatus, string> = {
  draft: 'Draft',
  pending_review: 'Pending Review',
  approved: 'Approved',
  published: 'Published',
  paused: 'Paused',
  archived: 'Archived',
}

export function MenuFilters({ filters, onChange }: MenuFiltersProps) {
  const [isExpanded, setIsExpanded] = useState(false)

  const handleStatusToggle = useCallback(
    (status: MenuStatus) => {
      const currentStatuses = Array.isArray(filters.status)
        ? filters.status
        : filters.status
          ? [filters.status]
          : []

      const newStatuses = currentStatuses.includes(status)
        ? currentStatuses.filter((s) => s !== status)
        : [...currentStatuses, status]

      onChange({
        ...filters,
        status: newStatuses.length > 0 ? newStatuses : undefined,
        page: 1,
      })
    },
    [filters, onChange]
  )

  const handleSortChange = useCallback(
    (sortBy: CycleMenuFilters['sortBy']) => {
      const newDirection =
        filters.sortBy === sortBy && filters.sortDirection === 'asc' ? 'desc' : 'asc'

      onChange({
        ...filters,
        sortBy,
        sortDirection: newDirection,
        page: 1,
      })
    },
    [filters, onChange]
  )

  const handleClearFilters = useCallback(() => {
    onChange({
      page: 1,
      perPage: filters.perPage,
    })
  }, [filters.perPage, onChange])

  const selectedStatuses = Array.isArray(filters.status)
    ? filters.status
    : filters.status
      ? [filters.status]
      : []

  const hasActiveFilters = selectedStatuses.length > 0 || filters.sortBy

  return (
    <div className="space-y-3">
      <div className="flex items-center justify-between">
        <button
          type="button"
          onClick={() => setIsExpanded(!isExpanded)}
          className="flex items-center gap-2 text-sm font-medium text-gray-700 hover:text-gray-900 dark:text-gray-300 dark:hover:text-white"
        >
          <FunnelIcon className="h-4 w-4" />
          Filters
          {hasActiveFilters && (
            <span className="rounded-full bg-primary-100 px-2 py-0.5 text-xs text-primary-700 dark:bg-primary-900 dark:text-primary-300">
              {selectedStatuses.length + (filters.sortBy ? 1 : 0)}
            </span>
          )}
        </button>

        {hasActiveFilters && (
          <button
            type="button"
            onClick={handleClearFilters}
            className="text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
          >
            Clear all
          </button>
        )}
      </div>

      {isExpanded && (
        <div className="rounded-lg border border-gray-200 bg-gray-50 p-4 dark:border-gray-700 dark:bg-gray-800/50">
          <div className="space-y-4">
            <div>
              <label className="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                Status
              </label>
              <div className="flex flex-wrap gap-2">
                {menuStatusValues.map((status) => (
                  <button
                    key={status}
                    type="button"
                    onClick={() => handleStatusToggle(status)}
                    className={cn(
                      'inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-sm transition-colors',
                      selectedStatuses.includes(status)
                        ? 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300'
                        : 'bg-white text-gray-600 hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
                    )}
                  >
                    {statusLabels[status]}
                    {selectedStatuses.includes(status) && (
                      <XMarkIcon className="h-3.5 w-3.5" />
                    )}
                  </button>
                ))}
              </div>
            </div>

            <div>
              <label className="mb-2 block text-sm font-medium text-gray-700 dark:text-gray-200">
                Sort by
              </label>
              <div className="flex flex-wrap gap-2">
                {[
                  { key: 'name' as const, label: 'Name' },
                  { key: 'startsOn' as const, label: 'Start Date' },
                  { key: 'createdAt' as const, label: 'Created' },
                  { key: 'status' as const, label: 'Status' },
                ].map(({ key, label }) => (
                  <button
                    key={key}
                    type="button"
                    onClick={() => handleSortChange(key)}
                    className={cn(
                      'inline-flex items-center gap-1 rounded-full px-3 py-1.5 text-sm transition-colors',
                      filters.sortBy === key
                        ? 'bg-primary-100 text-primary-700 dark:bg-primary-900 dark:text-primary-300'
                        : 'bg-white text-gray-600 hover:bg-gray-100 dark:bg-gray-700 dark:text-gray-300 dark:hover:bg-gray-600'
                    )}
                  >
                    {label}
                    {filters.sortBy === key && (
                      <span className="text-xs">
                        {filters.sortDirection === 'asc' ? '↑' : '↓'}
                      </span>
                    )}
                  </button>
                ))}
              </div>
            </div>
          </div>
        </div>
      )}
    </div>
  )
}
