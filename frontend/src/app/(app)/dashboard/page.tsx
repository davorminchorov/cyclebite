import { Metadata } from 'next'

import { getSession } from '@/lib/auth/session'

import { DashboardContent } from './DashboardContent'

export const metadata: Metadata = {
  title: 'Dashboard - CycleBite',
  description: 'Overview of your CycleBite operations',
}

export default async function DashboardPage() {
  const session = await getSession()
  const userName = session.user?.name?.split(' ')[0] || 'there'

  return (
    <div className="space-y-8">
      {/* Welcome Header */}
      <div>
        <h1 className="text-2xl font-bold text-gray-900 dark:text-white">
          Welcome back, {userName}
        </h1>
        <p className="mt-1 text-sm text-gray-500 dark:text-gray-400">
          Here&apos;s what&apos;s happening with your menus and orders today.
        </p>
      </div>

      {/* Dashboard Content (Client Component) */}
      <DashboardContent />
    </div>
  )
}
