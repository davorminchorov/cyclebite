import { Suspense } from 'react'

import { LoadingSpinner } from '@/components/feedback/LoadingSpinner'

import { MenuDetailContent } from './MenuDetailContent'

export const metadata = {
  title: 'Menu Details - CycleBite',
  description: 'View and manage cycle menu details',
}

interface MenuDetailPageProps {
  params: Promise<{ id: string }>
}

export default async function MenuDetailPage({ params }: MenuDetailPageProps) {
  const resolvedParams = await params

  return (
    <Suspense
      fallback={
        <div className="flex items-center justify-center py-12">
          <LoadingSpinner size="lg" />
        </div>
      }
    >
      <MenuDetailContent menuId={resolvedParams.id} />
    </Suspense>
  )
}
