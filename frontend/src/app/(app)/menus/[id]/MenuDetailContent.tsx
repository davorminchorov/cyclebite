'use client'

import { MenuDetail } from '@/features/menu-planning/components/MenuDetail'

interface MenuDetailContentProps {
  menuId: string
}

export function MenuDetailContent({ menuId }: MenuDetailContentProps) {
  return <MenuDetail menuId={menuId} />
}
