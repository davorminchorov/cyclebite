import { Suspense } from 'react'

import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'

import { MenusContent } from './MenusContent'

export const metadata = {
  title: 'Menus - CycleBite',
  description: 'Manage your cycle menus',
}

export default function MenusPage() {
  return (
    <Suspense
      fallback={
        <div className="flex items-center justify-center py-12">
          <LoadingSpinner size="lg" />
        </div>
      }
    >
      <MenusContent />
    </Suspense>
  )
}
