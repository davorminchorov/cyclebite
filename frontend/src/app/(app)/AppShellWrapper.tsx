'use client'

import { useTransition } from 'react'

import { logout } from '@/app/(auth)/logout/actions'
import { AppShell } from '@/components/layout/AppShell'

interface AppShellWrapperProps {
  children: React.ReactNode
  user: {
    name: string
    email: string
    avatar?: string
  }
}

export function AppShellWrapper({ children, user }: AppShellWrapperProps) {
  const [isPending, startTransition] = useTransition()

  const handleLogout = () => {
    startTransition(async () => {
      await logout()
    })
  }

  return (
    <AppShell user={user} onLogout={handleLogout}>
      {isPending ? (
        <div className="flex items-center justify-center py-12">
          <div className="h-8 w-8 animate-spin rounded-full border-4 border-primary-600 border-t-transparent" />
        </div>
      ) : (
        children
      )}
    </AppShell>
  )
}
