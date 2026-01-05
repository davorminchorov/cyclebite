'use server'

import { redirect } from 'next/navigation'

import { clearAuthToken, getAuthToken } from '@/lib/auth/session'

export async function logout(): Promise<void> {
  const token = await getAuthToken()

  if (token) {
    try {
      // Call Laravel logout endpoint
      await fetch(`${process.env.LARAVEL_API_URL}/api/v1/auth/logout`, {
        method: 'POST',
        headers: {
          Authorization: `Bearer ${token}`,
          Accept: 'application/vnd.api+json',
        },
      })
    } catch {
      // Ignore errors - we'll clear the cookie anyway
    }
  }

  // Clear auth cookie
  await clearAuthToken()

  redirect('/login')
}
