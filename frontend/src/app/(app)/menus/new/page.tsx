import { Suspense } from 'react'

import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'

import { NewMenuContent } from './NewMenuContent'

export const metadata = {
  title: 'Create Menu - CycleBite',
  description: 'Create a new cycle menu',
}

export default function NewMenuPage() {
  return (
    <Suspense
      fallback={
        <div className="flex items-center justify-center py-12">
          <LoadingSpinner size="lg" />
        </div>
      }
    >
      <NewMenuContent />
    </Suspense>
  )
}
