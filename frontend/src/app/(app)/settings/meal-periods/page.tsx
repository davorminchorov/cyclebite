import { Suspense } from 'react'

import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'

import { MealPeriodsContent } from './MealPeriodsContent'

export const metadata = {
  title: 'Meal Periods - Settings - CycleBite',
  description: 'Configure meal periods for your cycle menus',
}

export default function MealPeriodsPage() {
  return (
    <Suspense
      fallback={
        <div className="flex items-center justify-center py-12">
          <LoadingSpinner size="lg" />
        </div>
      }
    >
      <MealPeriodsContent />
    </Suspense>
  )
}
