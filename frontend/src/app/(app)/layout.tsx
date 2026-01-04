import { redirect } from 'next/navigation'

import { getSession } from '@/lib/auth/session'

import { AppShellWrapper } from './AppShellWrapper'

export default async function AppLayout({ children }: { children: React.ReactNode }) {
  const session = await getSession()

  if (!session.isAuthenticated || !session.user) {
    redirect('/login')
  }

  return (
    <AppShellWrapper
      user={{
        name: session.user.name,
        email: session.user.email,
      }}
    >
      {children}
    </AppShellWrapper>
  )
}
