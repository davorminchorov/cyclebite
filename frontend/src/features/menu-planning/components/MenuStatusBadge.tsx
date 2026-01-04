'use client'

import { Badge, type BadgeProps } from '@/components/ui/Badge'

import type { MenuStatus } from '../types'

interface MenuStatusBadgeProps {
  status: MenuStatus
  size?: BadgeProps['size']
}

const statusConfig: Record<
  MenuStatus,
  { label: string; variant: BadgeProps['variant'] }
> = {
  draft: { label: 'Draft', variant: 'default' },
  pending_review: { label: 'Pending Review', variant: 'warning' },
  approved: { label: 'Approved', variant: 'info' },
  published: { label: 'Published', variant: 'success' },
  paused: { label: 'Paused', variant: 'error' },
  archived: { label: 'Archived', variant: 'default' },
}

export function MenuStatusBadge({ status, size = 'sm' }: MenuStatusBadgeProps) {
  const config = statusConfig[status]

  return (
    <Badge variant={config.variant} size={size}>
      {config.label}
    </Badge>
  )
}
