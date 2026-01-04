'use client'

import {
  CalendarIcon,
  ClockIcon,
  EllipsisVerticalIcon,
  PencilIcon,
  ArchiveBoxIcon,
  DocumentDuplicateIcon,
  PlayIcon,
  PauseIcon,
} from '@heroicons/react/24/outline'
import Link from 'next/link'
import { useState, useRef, useEffect } from 'react'

import { Card } from '@/components/ui/Card'
import { cn } from '@/lib/utils/cn'

import type { CycleMenu } from '../types'

import { MenuStatusBadge } from './MenuStatusBadge'

interface MenuCardProps {
  menu: CycleMenu
  onArchive?: (menu: CycleMenu) => void
  onPause?: (menu: CycleMenu) => void
  onResume?: (menu: CycleMenu) => void
}

export function MenuCard({ menu, onArchive, onPause, onResume }: MenuCardProps) {
  const [showDropdown, setShowDropdown] = useState(false)
  const dropdownRef = useRef<HTMLDivElement>(null)
  const attrs = menu.attributes

  useEffect(() => {
    function handleClickOutside(event: MouseEvent) {
      if (dropdownRef.current && !dropdownRef.current.contains(event.target as Node)) {
        setShowDropdown(false)
      }
    }
    document.addEventListener('mousedown', handleClickOutside)
    return () => document.removeEventListener('mousedown', handleClickOutside)
  }, [])

  const formatDate = (dateStr: string | null) => {
    if (!dateStr) return 'Not set'
    return new Date(dateStr).toLocaleDateString('en-US', {
      month: 'short',
      day: 'numeric',
      year: 'numeric',
    })
  }

  const canEdit = attrs.status === 'draft' || attrs.status === 'pending_review'
  const canPause = attrs.status === 'published'
  const canResume = attrs.status === 'paused'
  const canArchive =
    attrs.status !== 'archived' &&
    attrs.status !== 'published' &&
    attrs.status !== 'paused'

  return (
    <Card padding="none" className="overflow-hidden transition-shadow hover:shadow-md">
      <div className="p-4">
        <div className="flex items-start justify-between">
          <div className="flex-1 min-w-0">
            <Link
              href={`/menus/${menu.id}`}
              className="text-lg font-semibold text-gray-900 hover:text-primary-600 dark:text-white dark:hover:text-primary-400"
            >
              {attrs.name}
            </Link>
            <div className="mt-1 flex items-center gap-2">
              <MenuStatusBadge status={attrs.status} />
            </div>
          </div>

          <div className="relative" ref={dropdownRef}>
            <button
              type="button"
              onClick={() => setShowDropdown(!showDropdown)}
              className="rounded p-1 text-gray-400 hover:bg-gray-100 hover:text-gray-600 dark:hover:bg-gray-700 dark:hover:text-gray-200"
            >
              <EllipsisVerticalIcon className="h-5 w-5" />
            </button>

            {showDropdown && (
              <div className="absolute right-0 z-10 mt-1 w-48 rounded-md border border-gray-200 bg-white py-1 shadow-lg dark:border-gray-700 dark:bg-gray-800">
                {canEdit && (
                  <Link
                    href={`/menus/${menu.id}/edit`}
                    className="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700"
                    onClick={() => setShowDropdown(false)}
                  >
                    <PencilIcon className="h-4 w-4" />
                    Edit
                  </Link>
                )}
                <Link
                  href={`/menus/new?duplicate=${menu.id}`}
                  className="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700"
                  onClick={() => setShowDropdown(false)}
                >
                  <DocumentDuplicateIcon className="h-4 w-4" />
                  Duplicate
                </Link>
                {canPause && onPause && (
                  <button
                    type="button"
                    onClick={() => {
                      setShowDropdown(false)
                      onPause(menu)
                    }}
                    className="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700"
                  >
                    <PauseIcon className="h-4 w-4" />
                    Pause
                  </button>
                )}
                {canResume && onResume && (
                  <button
                    type="button"
                    onClick={() => {
                      setShowDropdown(false)
                      onResume(menu)
                    }}
                    className="flex w-full items-center gap-2 px-4 py-2 text-sm text-gray-700 hover:bg-gray-100 dark:text-gray-200 dark:hover:bg-gray-700"
                  >
                    <PlayIcon className="h-4 w-4" />
                    Resume
                  </button>
                )}
                {canArchive && onArchive && (
                  <button
                    type="button"
                    onClick={() => {
                      setShowDropdown(false)
                      onArchive(menu)
                    }}
                    className="flex w-full items-center gap-2 px-4 py-2 text-sm text-error hover:bg-gray-100 dark:hover:bg-gray-700"
                  >
                    <ArchiveBoxIcon className="h-4 w-4" />
                    Archive
                  </button>
                )}
              </div>
            )}
          </div>
        </div>

        {attrs.description && (
          <p className="mt-2 text-sm text-gray-500 dark:text-gray-400 line-clamp-2">
            {attrs.description}
          </p>
        )}

        <div className="mt-4 flex flex-wrap items-center gap-4 text-sm text-gray-500 dark:text-gray-400">
          <div className="flex items-center gap-1">
            <ClockIcon className="h-4 w-4" />
            <span>{attrs.cycleLengthDays} day cycle</span>
          </div>
          <div className="flex items-center gap-1">
            <CalendarIcon className="h-4 w-4" />
            <span>Starts {formatDate(attrs.startsOn)}</span>
          </div>
        </div>
      </div>

      <div
        className={cn(
          'border-t px-4 py-2 text-xs',
          attrs.status === 'published'
            ? 'border-success/20 bg-success/5 text-success'
            : attrs.status === 'paused'
              ? 'border-error/20 bg-error/5 text-error'
              : 'border-gray-100 bg-gray-50 text-gray-500 dark:border-gray-700 dark:bg-gray-800/50 dark:text-gray-400'
        )}
      >
        {attrs.publishedAt
          ? `Published ${formatDate(attrs.publishedAt)}`
          : `Created ${formatDate(attrs.createdAt)}`}
      </div>
    </Card>
  )
}
