'use client'

import { CalendarDaysIcon, PlusIcon, MagnifyingGlassIcon } from '@heroicons/react/24/outline'
import Link from 'next/link'
import { useState, useCallback } from 'react'

import { EmptyState } from '@/components/feedback/EmptyState'
import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'
import { Button } from '@/components/ui/Button'
import { ConfirmDialog } from '@/components/ui/ConfirmDialog'
import { Modal } from '@/components/ui/Modal'

import {
  useMenus,
  useArchiveMenu,
  usePauseMenu,
  useResumeMenu,
} from '../hooks/useMenus'
import type { CycleMenu, CycleMenuFilters, PauseBehavior } from '../types'

import { MenuCard } from './MenuCard'
import { MenuFilters } from './MenuFilters'
import { PauseMenuForm } from './PauseMenuForm'

export interface MenuListProps {
  initialFilters?: CycleMenuFilters
}

export function MenuList({ initialFilters }: MenuListProps) {
  const [filters, setFilters] = useState<CycleMenuFilters>({
    page: 1,
    perPage: 12,
    ...initialFilters,
  })
  const [searchQuery, setSearchQuery] = useState('')
  const [menuToArchive, setMenuToArchive] = useState<CycleMenu | null>(null)
  const [menuToPause, setMenuToPause] = useState<CycleMenu | null>(null)

  const { data, isLoading, isError } = useMenus({
    ...filters,
    search: searchQuery || undefined,
  })
  const archiveMenu = useArchiveMenu()
  const pauseMenu = usePauseMenu()
  const resumeMenu = useResumeMenu()

  const handleSearch = useCallback((e: React.ChangeEvent<HTMLInputElement>) => {
    setSearchQuery(e.target.value)
    setFilters((prev) => ({ ...prev, page: 1 }))
  }, [])

  const handleFiltersChange = useCallback((newFilters: CycleMenuFilters) => {
    setFilters(newFilters)
  }, [])

  const handleArchive = useCallback((menu: CycleMenu) => {
    setMenuToArchive(menu)
  }, [])

  const handleConfirmArchive = useCallback(async () => {
    if (menuToArchive) {
      await archiveMenu.mutateAsync(menuToArchive.id)
      setMenuToArchive(null)
    }
  }, [menuToArchive, archiveMenu])

  const handlePause = useCallback((menu: CycleMenu) => {
    setMenuToPause(menu)
  }, [])

  const handleConfirmPause = useCallback(
    async (pauseBehavior: PauseBehavior) => {
      if (menuToPause) {
        await pauseMenu.mutateAsync({ id: menuToPause.id, pauseBehavior })
        setMenuToPause(null)
      }
    },
    [menuToPause, pauseMenu]
  )

  const handleResume = useCallback(
    async (menu: CycleMenu) => {
      await resumeMenu.mutateAsync(menu.id)
    },
    [resumeMenu]
  )

  const handlePageChange = useCallback((page: number) => {
    setFilters((prev) => ({ ...prev, page }))
  }, [])

  if (isLoading) {
    return (
      <div className="flex items-center justify-center py-12">
        <LoadingSpinner size="lg" />
      </div>
    )
  }

  if (isError) {
    return (
      <div className="rounded-lg border border-red-200 bg-red-50 p-4 text-center dark:border-red-800 dark:bg-red-900/20">
        <p className="text-sm text-error">
          Failed to load menus. Please try again.
        </p>
      </div>
    )
  }

  const menus = data?.data ?? []
  const pagination = data?.meta

  return (
    <div className="space-y-6">
      <div className="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div className="relative w-full sm:w-80">
          <MagnifyingGlassIcon className="absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-gray-400" />
          <input
            type="text"
            value={searchQuery}
            onChange={handleSearch}
            placeholder="Search menus..."
            className="w-full rounded-lg border border-gray-300 bg-white py-2 pl-10 pr-4 text-sm placeholder:text-gray-400 focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white dark:placeholder:text-gray-500"
          />
        </div>

        <Link href="/menus/new">
          <Button>
            <PlusIcon className="-ml-1 mr-2 h-4 w-4" />
            Create Menu
          </Button>
        </Link>
      </div>

      <MenuFilters filters={filters} onChange={handleFiltersChange} />

      {menus.length === 0 ? (
        <EmptyState
          icon={<CalendarDaysIcon className="h-12 w-12" />}
          title="No menus found"
          description={
            searchQuery || filters.status
              ? 'Try adjusting your search or filters.'
              : 'Create your first cycle menu to get started.'
          }
          action={
            !searchQuery && !filters.status
              ? {
                  label: 'Create Menu',
                  onClick: () => {
                    window.location.href = '/menus/new'
                  },
                }
              : undefined
          }
        />
      ) : (
        <>
          <div className="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            {menus.map((menu) => (
              <MenuCard
                key={menu.id}
                menu={menu}
                onArchive={handleArchive}
                onPause={handlePause}
                onResume={handleResume}
              />
            ))}
          </div>

          {pagination && pagination.last_page > 1 && (
            <div className="flex items-center justify-between border-t border-gray-200 pt-4 dark:border-gray-700">
              <p className="text-sm text-gray-500 dark:text-gray-400">
                Showing {(pagination.current_page - 1) * pagination.per_page + 1} to{' '}
                {Math.min(
                  pagination.current_page * pagination.per_page,
                  pagination.total
                )}{' '}
                of {pagination.total} menus
              </p>

              <div className="flex items-center gap-2">
                <Button
                  variant="secondary"
                  size="sm"
                  onClick={() => handlePageChange(pagination.current_page - 1)}
                  disabled={pagination.current_page === 1}
                >
                  Previous
                </Button>
                <span className="text-sm text-gray-700 dark:text-gray-300">
                  Page {pagination.current_page} of {pagination.last_page}
                </span>
                <Button
                  variant="secondary"
                  size="sm"
                  onClick={() => handlePageChange(pagination.current_page + 1)}
                  disabled={pagination.current_page === pagination.last_page}
                >
                  Next
                </Button>
              </div>
            </div>
          )}
        </>
      )}

      <ConfirmDialog
        open={!!menuToArchive}
        onClose={() => setMenuToArchive(null)}
        onConfirm={handleConfirmArchive}
        title="Archive Menu"
        description={`Are you sure you want to archive "${menuToArchive?.attributes.name}"? Archived menus can be restored later.`}
        confirmLabel="Archive"
        variant="danger"
        isLoading={archiveMenu.isPending}
      />

      <Modal
        open={!!menuToPause}
        onClose={() => setMenuToPause(null)}
        title="Pause Menu"
      >
        <PauseMenuForm
          onSubmit={handleConfirmPause}
          onCancel={() => setMenuToPause(null)}
          isLoading={pauseMenu.isPending}
        />
      </Modal>
    </div>
  )
}
