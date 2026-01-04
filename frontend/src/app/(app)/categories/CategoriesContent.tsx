'use client'

import { Card } from '@/components/ui/Card'
import { CategoryList } from '@/features/catalog/components'

export function CategoriesContent() {
  return (
    <div className="space-y-6">
      <div>
        <h1 className="text-2xl font-bold text-gray-900 dark:text-white">
          Categories
        </h1>
        <p className="mt-1 text-gray-500 dark:text-gray-400">
          Organize your recipes into categories for easy browsing.
        </p>
      </div>

      <Card padding="lg">
        <CategoryList />
      </Card>
    </div>
  )
}
