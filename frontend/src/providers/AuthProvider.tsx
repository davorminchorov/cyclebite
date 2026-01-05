'use client'

import { useRouter } from 'next/navigation'
import { createContext, useContext, useCallback, useMemo, type ReactNode } from 'react'

import type { User, UserRole } from '@/types/auth'

interface AuthContextValue {
  user: User | null
  isAuthenticated: boolean
  hasRole: (roles: UserRole[]) => boolean
  canManageRecipes: boolean
  canManageCustomers: boolean
  canViewKitchen: boolean
  logout: () => Promise<void>
}

const AuthContext = createContext<AuthContextValue | null>(null)

interface AuthProviderProps {
  children: ReactNode
  user: User | null
}

export function AuthProvider({ children, user }: AuthProviderProps) {
  const router = useRouter()

  const hasRole = useCallback(
    (roles: UserRole[]): boolean => {
      if (!user) return false
      return roles.includes(user.role)
    },
    [user]
  )

  const logout = useCallback(async () => {
    try {
      await fetch('/api/v1/auth/logout', {
        method: 'POST',
        credentials: 'include',
      })
    } catch {
      // Ignore errors - we'll redirect anyway
    }

    // Clear cookie and redirect
    router.push('/login')
    router.refresh()
  }, [router])

  const value = useMemo(
    (): AuthContextValue => ({
      user,
      isAuthenticated: !!user,
      hasRole,
      canManageRecipes: hasRole(['admin', 'menu_manager']),
      canManageCustomers: hasRole(['admin', 'sales_manager']),
      canViewKitchen: hasRole(['admin', 'menu_manager', 'kitchen_staff']),
      logout,
    }),
    [user, hasRole, logout]
  )

  return <AuthContext.Provider value={value}>{children}</AuthContext.Provider>
}

/**
 * Hook to access auth context
 */
export function useAuth(): AuthContextValue {
  const context = useContext(AuthContext)

  if (!context) {
    throw new Error('useAuth must be used within an AuthProvider')
  }

  return context
}

/**
 * Hook to get current user (throws if not authenticated)
 */
export function useUser(): User {
  const { user } = useAuth()

  if (!user) {
    throw new Error('useUser must be used when authenticated')
  }

  return user
}
