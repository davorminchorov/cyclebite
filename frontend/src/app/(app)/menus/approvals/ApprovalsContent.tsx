'use client'

import { ArrowLeftIcon } from '@heroicons/react/24/outline'
import Link from 'next/link'

import { ApprovalQueue } from '@/features/menu-planning/components/ApprovalQueue'

export function ApprovalsContent() {
  return (
    <div className="space-y-6">
      <div className="flex items-center gap-4">
        <Link
          href="/menus"
          className="inline-flex items-center gap-2 text-sm text-gray-500 hover:text-gray-700 dark:text-gray-400 dark:hover:text-gray-200"
        >
          <ArrowLeftIcon className="h-4 w-4" />
          Back to menus
        </Link>
      </div>

      <div>
        <h1 className="text-2xl font-bold text-gray-900 dark:text-white">
          Menu Approvals
        </h1>
        <p className="mt-1 text-gray-500 dark:text-gray-400">
          Review and approve menus submitted for review.
        </p>
      </div>

      <ApprovalQueue />
    </div>
  )
}
