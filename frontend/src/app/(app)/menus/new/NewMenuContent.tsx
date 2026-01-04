'use client'

import { ArrowLeftIcon } from '@heroicons/react/24/outline'
import Link from 'next/link'
import { useRouter } from 'next/navigation'
import { useCallback } from 'react'

import { cycleMenusApi } from '@/features/menu-planning/api'
import {
  MenuBuilder,
  type MenuBuilderData,
} from '@/features/menu-planning/components'
import { useCreateMenu, useAddMenuItem } from '@/features/menu-planning/hooks/useMenus'

export function NewMenuContent() {
  const router = useRouter()
  const createMenu = useCreateMenu()
  const addMenuItem = useAddMenuItem()

  const handleComplete = useCallback(
    async (data: MenuBuilderData) => {
      // 1. Create the menu
      const menuResponse = await createMenu.mutateAsync({
        name: data.basicInfo.name,
        description: data.basicInfo.description,
        cycleLengthDays: data.basicInfo.cycleLengthDays,
        startsOn: data.basicInfo.startsOn,
      })

      const menuId = menuResponse.data.id

      // 2. Add days and items
      for (const dayAssignment of data.dayAssignments) {
        if (dayAssignment.items.length === 0) continue

        // Create the day
        const dayResponse = await cycleMenusApi.addDay(
          menuId,
          dayAssignment.dayNumber
        )
        const dayId = dayResponse.data.id

        // Add items to the day
        for (const item of dayAssignment.items) {
          await addMenuItem.mutateAsync({
            menuId,
            dayId,
            data: {
              mealPeriodId: item.mealPeriodId,
              recipeId: item.recipeId,
              sortOrder: item.sortOrder,
            },
          })
        }
      }

      // 3. Navigate to the menu detail page
      router.push(`/menus/${menuId}`)
    },
    [createMenu, addMenuItem, router]
  )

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
          Create Cycle Menu
        </h1>
        <p className="mt-1 text-gray-500 dark:text-gray-400">
          Build a new rotating menu for your customers.
        </p>
      </div>

      <MenuBuilder
        onComplete={handleComplete}
        isLoading={createMenu.isPending || addMenuItem.isPending}
      />
    </div>
  )
}
