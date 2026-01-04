import { Suspense } from 'react'

import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'

import { ApprovalsContent } from './ApprovalsContent'

export const metadata = {
  title: 'Menu Approvals - CycleBite',
  description: 'Review and approve pending menus',
}

export default function ApprovalsPage() {
  return (
    <Suspense
      fallback={
        <div className="flex items-center justify-center py-12">
          <LoadingSpinner size="lg" />
        </div>
      }
    >
      <ApprovalsContent />
    </Suspense>
  )
}
