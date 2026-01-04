'use client'

import { MenuList } from '@/features/menu-planning/components'

export function MenusContent() {
  return (
    <div className="space-y-6">
      <div>
        <h1 className="text-2xl font-bold text-gray-900 dark:text-white">
          Cycle Menus
        </h1>
        <p className="mt-1 text-gray-500 dark:text-gray-400">
          Create and manage your rotating cycle menus.
        </p>
      </div>

      <MenuList />
    </div>
  )
}
