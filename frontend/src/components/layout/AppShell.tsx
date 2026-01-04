'use client'

import { type ReactNode } from 'react'

import { DesktopSidebar, MobileSidebar } from './Sidebar'
import { Header } from './Header'

export interface AppShellProps {
  children: ReactNode
  user?: {
    name: string
    email: string
    avatar?: string
  }
  onLogout?: () => void
}

export function AppShell({ children, user, onLogout }: AppShellProps) {
  return (
    <>
      <MobileSidebar />
      <DesktopSidebar />

      <div className="lg:pl-72">
        <Header user={user} onLogout={onLogout} />

        <main className="py-10">
          <div className="px-4 sm:px-6 lg:px-8">{children}</div>
        </main>
      </div>
    </>
  )
}
