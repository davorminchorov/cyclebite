'use client'

import {
  ArrowLeftIcon,
  CalendarIcon,
  ClockIcon,
  PencilIcon,
  CheckCircleIcon,
  XCircleIcon,
  PlayIcon,
  PauseIcon,
  ArchiveBoxIcon,
  PaperAirplaneIcon,
} from '@heroicons/react/24/outline'
import Link from 'next/link'
import { useRouter } from 'next/navigation'
import { useState, useCallback } from 'react'

import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'
import { Button } from '@/components/ui/Button'
import { Card } from '@/components/ui/Card'
import { ConfirmDialog } from '@/components/ui/ConfirmDialog'
import { Modal } from '@/components/ui/Modal'
import { useRecipes } from '@/features/catalog/hooks/useRecipes'
import { formatPrice } from '@/features/catalog/utils/formatters'

import { useMealPeriods } from '../hooks/useMealPeriods'
import {
  useMenu,
  useSubmitForReview,
  useApproveMenu,
  useRejectMenu,
  usePublishMenu,
  usePauseMenu,
  useResumeMenu,
  useArchiveMenu,
} from '../hooks/useMenus'
import type { PauseBehavior } from '../types'

import { MenuStatusBadge } from './MenuStatusBadge'
import { PauseMenuForm } from './PauseMenuForm'

interface MenuDetailProps {
  menuId: string
}

export function MenuDetail({ menuId }: MenuDetailProps) {
  const router = useRouter()
  const [showSubmitDialog, setShowSubmitDialog] = useState(false)
  const [showApproveDialog, setShowApproveDialog] = useState(false)
  const [showRejectDialog, setShowRejectDialog] = useState(false)
  const [showPublishDialog, setShowPublishDialog] = useState(false)
  const [showPauseModal, setShowPauseModal] = useState(false)
  const [showArchiveDialog, setShowArchiveDialog] = useState(false)

  const { data: menuData, isLoading, isError } = useMenu(menuId)
  const { data: mealPeriodsData } = useMealPeriods()
  const { data: recipesData } = useRecipes({ perPage: 100 })

  const submitForReview = useSubmitForReview()
  const approveMenu = useApproveMenu()
  const rejectMenu = useRejectMenu()
  const publishMenu = usePublishMenu()
  const pauseMenu = usePauseMenu()
  const resumeMenu = useResumeMenu()
  const archiveMenu = useArchiveMenu()

  const menu = menuData?.data
  const mealPeriods = Array.isArray(mealPeriodsData?.data) ? mealPeriodsData.data : []
  const recipes = recipesData?.data ?? []

  const getRecipeById = (id: string) => recipes.find((r) => r.id === id)

  const handleSubmitForReview = useCallback(async () => {
    await submitForReview.mutateAsync({ id: menuId })
    setShowSubmitDialog(false)
  }, [menuId, submitForReview])

  const handleApprove = useCallback(async () => {
    await approveMenu.mutateAsync({ id: menuId })
    setShowApproveDialog(false)
  }, [menuId, approveMenu])

  const handleReject = useCallback(async () => {
    await rejectMenu.mutateAsync({ id: menuId })
    setShowRejectDialog(false)
  }, [menuId, rejectMenu])

  const handlePublish = useCallback(async () => {
    await publishMenu.mutateAsync(menuId)
    setShowPublishDialog(false)
  }, [menuId, publishMenu])

  const handlePause = useCallback(
    async (pauseBehavior: PauseBehavior) => {
      await pauseMenu.mutateAsync({ id: menuId, pauseBehavior })
      setShowPauseModal(false)
    },
    [menuId, pauseMenu]
  )

  const handleResume = useCallback(async () => {
    await resumeMenu.mutateAsync(menuId)
  }, [menuId, resumeMenu])

  const handleArchive = useCallback(async () => {
    await archiveMenu.mutateAsync(menuId)
    setShowArchiveDialog(false)
    router.push('/menus')
  }, [menuId, archiveMenu, router])

  if (isLoading) {
    return (
      <div className="flex items-center justify-center py-12">
        <LoadingSpinner size="lg" />
      </div>
    )
  }

  if (isError || !menu) {
    return (
      <div className="space-y-4">
        <Link
          href="/menus"
          className="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
        >
          <ArrowLeftIcon className="h-4 w-4" />
          Back to menus
        </Link>
        <div className="rounded-lg border border-red-200 bg-red-50 p-4 text-center dark:border-red-800 dark:bg-red-900/20">
          <p className="text-sm text-error">
            Failed to load menu. It may have been deleted.
          </p>
        </div>
      </div>
    )
  }

  const attrs = menu.attributes
  const canEdit = attrs.status === 'draft'
  const canSubmit = attrs.status === 'draft'
  const canApprove = attrs.status === 'pending_review'
  const canPublish = attrs.status === 'approved'
  const canPause = attrs.status === 'published'
  const canResume = attrs.status === 'paused'
  const canArchive = !['published', 'paused', 'archived'].includes(attrs.status)

  const formatDate = (dateStr: string | null) => {
    if (!dateStr) return 'Not set'
    return new Date(dateStr).toLocaleDateString('en-US', {
      weekday: 'short',
      month: 'short',
      day: 'numeric',
      year: 'numeric',
    })
  }

  // Parse included data for days and items
  const includedData = (menuData as unknown as { included?: unknown[] })?.included ?? []
  const days = includedData.filter((item: unknown) => (item as { type: string }).type === 'menu-days') as Array<{
    id: string
    type: string
    attributes: { dayNumber: number }
    relationships?: { items?: { data: Array<{ id: string }> } }
  }>
  const items = includedData.filter((item: unknown) => (item as { type: string }).type === 'menu-items') as Array<{
    id: string
    type: string
    attributes: { mealPeriodId: string; recipeId: string; sortOrder: number }
  }>

  const sortedDays = [...days].sort((a, b) => a.attributes.dayNumber - b.attributes.dayNumber)
  const sortedMealPeriods = [...mealPeriods].sort(
    (a, b) => a.attributes.sortOrder - b.attributes.sortOrder
  )

  const getItemsForDay = (dayId: string) =>
    items.filter((item) => {
      const day = days.find((d) => d.id === dayId)
      return day?.relationships?.items?.data.some((i) => i.id === item.id)
    })

  return (
    <div className="space-y-6">
      <div className="flex items-center justify-between">
        <Link
          href="/menus"
          className="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
        >
          <ArrowLeftIcon className="h-4 w-4" />
          Back to menus
        </Link>

        <div className="flex items-center gap-2">
          {canEdit && (
            <Link href={`/menus/${menuId}/edit`}>
              <Button variant="secondary">
                <PencilIcon className="-ml-1 mr-2 h-4 w-4" />
                Edit
              </Button>
            </Link>
          )}
          {canSubmit && (
            <Button onClick={() => setShowSubmitDialog(true)}>
              <PaperAirplaneIcon className="-ml-1 mr-2 h-4 w-4" />
              Submit for Review
            </Button>
          )}
          {canApprove && (
            <>
              <Button variant="secondary" onClick={() => setShowRejectDialog(true)}>
                <XCircleIcon className="-ml-1 mr-2 h-4 w-4" />
                Reject
              </Button>
              <Button onClick={() => setShowApproveDialog(true)}>
                <CheckCircleIcon className="-ml-1 mr-2 h-4 w-4" />
                Approve
              </Button>
            </>
          )}
          {canPublish && (
            <Button onClick={() => setShowPublishDialog(true)}>
              <PlayIcon className="-ml-1 mr-2 h-4 w-4" />
              Publish
            </Button>
          )}
          {canPause && (
            <Button variant="secondary" onClick={() => setShowPauseModal(true)}>
              <PauseIcon className="-ml-1 mr-2 h-4 w-4" />
              Pause
            </Button>
          )}
          {canResume && (
            <Button onClick={handleResume} loading={resumeMenu.isPending}>
              <PlayIcon className="-ml-1 mr-2 h-4 w-4" />
              Resume
            </Button>
          )}
          {canArchive && (
            <Button variant="danger" onClick={() => setShowArchiveDialog(true)}>
              <ArchiveBoxIcon className="-ml-1 mr-2 h-4 w-4" />
              Archive
            </Button>
          )}
        </div>
      </div>

      {/* Header */}
      <div className="flex items-start justify-between">
        <div>
          <h1 className="text-2xl font-bold text-gray-900 dark:text-white">
            {attrs.name}
          </h1>
          <div className="mt-2 flex items-center gap-4">
            <MenuStatusBadge status={attrs.status} size="md" />
            <span className="flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400">
              <ClockIcon className="h-4 w-4" />
              {attrs.cycleLengthDays} day cycle
            </span>
            <span className="flex items-center gap-1 text-sm text-gray-500 dark:text-gray-400">
              <CalendarIcon className="h-4 w-4" />
              Starts {formatDate(attrs.startsOn)}
            </span>
          </div>
          {attrs.description && (
            <p className="mt-3 text-gray-600 dark:text-gray-300">
              {attrs.description}
            </p>
          )}
        </div>
      </div>

      {/* Menu Days */}
      <div className="space-y-4">
        <h2 className="text-lg font-semibold text-gray-900 dark:text-white">
          Menu Schedule
        </h2>

        {sortedDays.length === 0 ? (
          <Card padding="lg">
            <p className="text-center text-gray-500 dark:text-gray-400">
              No days configured yet. {canEdit && 'Edit this menu to add days.'}
            </p>
          </Card>
        ) : (
          <div className="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            {sortedDays.map((day) => {
              const dayItems = getItemsForDay(day.id)
              return (
                <Card key={day.id} padding="none">
                  <div className="border-b border-gray-200 bg-gray-50 px-4 py-3 dark:border-gray-700 dark:bg-gray-800/50">
                    <h3 className="font-semibold text-gray-900 dark:text-white">
                      Day {day.attributes.dayNumber}
                    </h3>
                  </div>
                  <div className="p-4">
                    {dayItems.length === 0 ? (
                      <p className="text-sm text-gray-500 dark:text-gray-400">
                        No recipes assigned
                      </p>
                    ) : (
                      <div className="space-y-4">
                        {sortedMealPeriods.map((mp) => {
                          const periodItems = dayItems.filter(
                            (item) => item.attributes.mealPeriodId === mp.id
                          )
                          if (periodItems.length === 0) return null

                          return (
                            <div key={mp.id}>
                              <h4 className="mb-2 text-xs font-medium uppercase tracking-wider text-gray-500 dark:text-gray-400">
                                {mp.attributes.name}
                              </h4>
                              <div className="space-y-1">
                                {periodItems.map((item) => {
                                  const recipe = getRecipeById(item.attributes.recipeId)
                                  return (
                                    <div
                                      key={item.id}
                                      className="flex items-center justify-between text-sm"
                                    >
                                      <span className="text-gray-900 dark:text-white">
                                        {recipe?.attributes.name ?? 'Unknown'}
                                      </span>
                                      <span className="text-gray-500 dark:text-gray-400">
                                        {recipe
                                          ? formatPrice(recipe.attributes.basePrice)
                                          : '-'}
                                      </span>
                                    </div>
                                  )
                                })}
                              </div>
                            </div>
                          )
                        })}
                      </div>
                    )}
                  </div>
                </Card>
              )
            })}
          </div>
        )}
      </div>

      {/* Dialogs */}
      <ConfirmDialog
        open={showSubmitDialog}
        onClose={() => setShowSubmitDialog(false)}
        onConfirm={handleSubmitForReview}
        title="Submit for Review"
        description="Are you sure you want to submit this menu for review? It will be reviewed by a manager before it can be published."
        confirmLabel="Submit"
        isLoading={submitForReview.isPending}
      />

      <ConfirmDialog
        open={showApproveDialog}
        onClose={() => setShowApproveDialog(false)}
        onConfirm={handleApprove}
        title="Approve Menu"
        description="Are you sure you want to approve this menu? Once approved, it can be published."
        confirmLabel="Approve"
        isLoading={approveMenu.isPending}
      />

      <ConfirmDialog
        open={showRejectDialog}
        onClose={() => setShowRejectDialog(false)}
        onConfirm={handleReject}
        title="Reject Menu"
        description="Are you sure you want to reject this menu? It will be sent back for revision."
        confirmLabel="Reject"
        variant="danger"
        isLoading={rejectMenu.isPending}
      />

      <ConfirmDialog
        open={showPublishDialog}
        onClose={() => setShowPublishDialog(false)}
        onConfirm={handlePublish}
        title="Publish Menu"
        description="Are you sure you want to publish this menu? It will become available to customers."
        confirmLabel="Publish"
        isLoading={publishMenu.isPending}
      />

      <ConfirmDialog
        open={showArchiveDialog}
        onClose={() => setShowArchiveDialog(false)}
        onConfirm={handleArchive}
        title="Archive Menu"
        description={`Are you sure you want to archive "${attrs.name}"? You can restore it later.`}
        confirmLabel="Archive"
        variant="danger"
        isLoading={archiveMenu.isPending}
      />

      <Modal
        open={showPauseModal}
        onClose={() => setShowPauseModal(false)}
        title="Pause Menu"
      >
        <PauseMenuForm
          onSubmit={handlePause}
          onCancel={() => setShowPauseModal(false)}
          isLoading={pauseMenu.isPending}
        />
      </Modal>
    </div>
  )
}
