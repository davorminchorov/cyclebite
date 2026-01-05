import { cookies } from 'next/headers'
import { redirect } from 'next/navigation'

import type { User, UserRole, Session } from '@/types/auth'

const AUTH_COOKIE_NAME = 'sanctum_token'
const COOKIE_MAX_AGE = 60 * 60 * 24 * 7 // 7 days

/**
 * Get the current session from server-side
 */
export async function getSession(): Promise<Session> {
  const cookieStore = await cookies()
  const token = cookieStore.get(AUTH_COOKIE_NAME)

  if (!token) {
    return { user: null, isAuthenticated: false }
  }

  try {
    const response = await fetch(`${process.env.LARAVEL_API_URL}/api/v1/auth/me`, {
      headers: {
        Authorization: `Bearer ${token.value}`,
        Accept: 'application/vnd.api+json',
      },
      cache: 'no-store',
    })

    if (!response.ok) {
      return { user: null, isAuthenticated: false }
    }

    const data = await response.json()
    const attributes = data.data.attributes

    return {
      user: {
        id: data.data.id,
        email: attributes.email,
        name: attributes.name,
        role: attributes.role as UserRole,
        tenantId: attributes.tenant_id,
      },
      isAuthenticated: true,
    }
  } catch {
    return { user: null, isAuthenticated: false }
  }
}

/**
 * Get the auth token from cookies
 */
export async function getAuthToken(): Promise<string | null> {
  const cookieStore = await cookies()
  const token = cookieStore.get(AUTH_COOKIE_NAME)
  return token?.value ?? null
}

/**
 * Set the auth token cookie
 */
export async function setAuthToken(token: string): Promise<void> {
  const cookieStore = await cookies()
  cookieStore.set(AUTH_COOKIE_NAME, token, {
    httpOnly: true,
    secure: process.env.NODE_ENV === 'production',
    sameSite: 'lax',
    maxAge: COOKIE_MAX_AGE,
    path: '/',
  })
}

/**
 * Clear the auth token cookie
 */
export async function clearAuthToken(): Promise<void> {
  const cookieStore = await cookies()
  cookieStore.delete(AUTH_COOKIE_NAME)
}

/**
 * Require authentication - redirects to login if not authenticated
 */
export async function requireAuth(): Promise<Session & { user: User }> {
  const session = await getSession()

  if (!session.isAuthenticated || !session.user) {
    redirect('/login')
  }

  return session as Session & { user: User }
}

/**
 * Require specific role(s) - redirects to dashboard if not authorized
 */
export async function requireRole(roles: UserRole[]): Promise<Session & { user: User }> {
  const session = await requireAuth()

  if (!roles.includes(session.user.role)) {
    redirect('/dashboard')
  }

  return session
}

/**
 * Require admin role
 */
export async function requireAdmin(): Promise<Session & { user: User }> {
  return requireRole(['admin'])
}

/**
 * Check if user has any of the specified roles
 */
export function hasRole(user: User | null, roles: UserRole[]): boolean {
  if (!user) return false
  return roles.includes(user.role)
}

/**
 * Check if user can manage recipes (admin or menu_manager)
 */
export function canManageRecipes(user: User | null): boolean {
  return hasRole(user, ['admin', 'menu_manager'])
}

/**
 * Check if user can manage customers (admin or sales_manager)
 */
export function canManageCustomers(user: User | null): boolean {
  return hasRole(user, ['admin', 'sales_manager'])
}

/**
 * Check if user can view kitchen display (admin, menu_manager, or kitchen_staff)
 */
export function canViewKitchen(user: User | null): boolean {
  return hasRole(user, ['admin', 'menu_manager', 'kitchen_staff'])
}
