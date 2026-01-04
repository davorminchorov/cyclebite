'use client'

import {
  CheckCircleIcon,
  XCircleIcon,
  ClipboardDocumentListIcon,
  CalendarIcon,
  ClockIcon,
} from '@heroicons/react/24/outline'
import Link from 'next/link'
import { useState, useCallback } from 'react'

import { EmptyState } from '@/components/feedback/EmptyState'
import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'
import { Button } from '@/components/ui/Button'
import { Card } from '@/components/ui/Card'
import { ConfirmDialog } from '@/components/ui/ConfirmDialog'
import { Modal } from '@/components/ui/Modal'

import { useApprovalQueue, useApproveMenu, useRejectMenu } from '../hooks/useMenus'
import type { CycleMenu } from '../types'

import { MenuStatusBadge } from './MenuStatusBadge'

interface RejectionFormProps {
  onSubmit: (comment: string) => void
  onCancel: () => void
  isLoading?: boolean
}

function RejectionForm({ onSubmit, onCancel, isLoading }: RejectionFormProps) {
  const [comment, setComment] = useState('')

  const handleSubmit = (e: React.FormEvent) => {
    e.preventDefault()
    onSubmit(comment)
  }

  return (
    <form onSubmit={handleSubmit} className="space-y-4">
      <div>
        <label
          htmlFor="rejection-comment"
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          Reason for rejection{' '}
          <span className="font-normal text-gray-400">(optional)</span>
        </label>
        <textarea
          id="rejection-comment"
          value={comment}
          onChange={(e) => setComment(e.target.value)}
          rows={3}
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-700 dark:text-white"
          placeholder="Explain why this menu needs revision..."
        />
      </div>
      <div className="flex justify-end gap-3">
        <Button type="button" variant="secondary" onClick={onCancel}>
          Cancel
        </Button>
        <Button type="submit" variant="danger" loading={isLoading}>
          Reject Menu
        </Button>
      </div>
    </form>
  )
}

export function ApprovalQueue() {
  const [menuToApprove, setMenuToApprove] = useState<CycleMenu | null>(null)
  const [menuToReject, setMenuToReject] = useState<CycleMenu | null>(null)

  const { data, isLoading, isError } = useApprovalQueue()
  const approveMenu = useApproveMenu()
  const rejectMenu = useRejectMenu()

  const handleApprove = useCallback(async () => {
    if (menuToApprove) {
      await approveMenu.mutateAsync({ id: menuToApprove.id })
      setMenuToApprove(null)
    }
  }, [menuToApprove, approveMenu])

  const handleReject = useCallback(
    async (comment: string) => {
      if (menuToReject) {
        await rejectMenu.mutateAsync({ id: menuToReject.id, comment })
        setMenuToReject(null)
      }
    },
    [menuToReject, rejectMenu]
  )

  const formatDate = (dateStr: string | null) => {
    if (!dateStr) return 'Not set'
    return new Date(dateStr).toLocaleDateString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric',
    })
  }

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
          Failed to load approval queue. Please try again.
        </p>
      </div>
    )
  }

  const menus = data?.data ?? []

  if (menus.length === 0) {
    return (
      <EmptyState
        icon={<ClipboardDocumentListIcon className="h-12 w-12" />}
        title="No menus pending approval"
        description="When menus are submitted for review, they will appear here."
      />
    )
  }

  return (
    <div className="space-y-4">
      <p className="text-sm text-gray-500 dark:text-gray-400">
        {menus.length} menu{menus.length === 1 ? '' : 's'} pending approval
      </p>

      <div className="space-y-4">
        {menus.map((menu) => (
          <Card key={menu.id} padding="none">
            <div className="flex flex-col gap-4 p-4 sm:flex-row sm:items-center sm:justify-between">
              <div className="flex-1 min-w-0">
                <Link
                  href={`/menus/${menu.id}`}
                  className="text-lg font-semibold text-gray-900 hover:text-primary-600 dark:text-white dark:hover:text-primary-400"
                >
                  {menu.attributes.name}
                </Link>
                <div className="mt-2 flex flex-wrap items-center gap-3 text-sm text-gray-500 dark:text-gray-400">
                  <MenuStatusBadge status={menu.attributes.status} />
                  <span className="flex items-center gap-1">
                    <ClockIcon className="h-4 w-4" />
                    {menu.attributes.cycleLengthDays} day cycle
                  </span>
                  <span className="flex items-center gap-1">
                    <CalendarIcon className="h-4 w-4" />
                    Starts {formatDate(menu.attributes.startsOn)}
                  </span>
                </div>
                {menu.attributes.description && (
                  <p className="mt-2 text-sm text-gray-600 dark:text-gray-300 line-clamp-2">
                    {menu.attributes.description}
                  </p>
                )}
              </div>

              <div className="flex items-center gap-2">
                <Button
                  variant="secondary"
                  size="sm"
                  onClick={() => setMenuToReject(menu)}
                >
                  <XCircleIcon className="-ml-1 mr-1 h-4 w-4" />
                  Reject
                </Button>
                <Button size="sm" onClick={() => setMenuToApprove(menu)}>
                  <CheckCircleIcon className="-ml-1 mr-1 h-4 w-4" />
                  Approve
                </Button>
              </div>
            </div>
          </Card>
        ))}
      </div>

      <ConfirmDialog
        open={!!menuToApprove}
        onClose={() => setMenuToApprove(null)}
        onConfirm={handleApprove}
        title="Approve Menu"
        description={`Are you sure you want to approve "${menuToApprove?.attributes.name}"? Once approved, it can be published.`}
        confirmLabel="Approve"
        isLoading={approveMenu.isPending}
      />

      <Modal
        open={!!menuToReject}
        onClose={() => setMenuToReject(null)}
        title="Reject Menu"
      >
        <RejectionForm
          onSubmit={handleReject}
          onCancel={() => setMenuToReject(null)}
          isLoading={rejectMenu.isPending}
        />
      </Modal>
    </div>
  )
}
