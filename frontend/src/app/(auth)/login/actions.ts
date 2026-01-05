'use server'

import { redirect } from 'next/navigation'

import { loginSchema } from '@/features/auth/schemas'
import { setAuthToken } from '@/lib/auth/session'

export interface LoginState {
  error?: string
  fieldErrors?: Record<string, string>
}

export async function login(_prevState: LoginState | undefined, formData: FormData): Promise<LoginState> {
  const rawData = {
    email: formData.get('email'),
    password: formData.get('password'),
  }

  // Validate form data
  const validatedFields = loginSchema.safeParse(rawData)

  if (!validatedFields.success) {
    const fieldErrors: Record<string, string> = {}
    validatedFields.error.issues.forEach((issue) => {
      if (issue.path[0]) {
        fieldErrors[issue.path[0] as string] = issue.message
      }
    })
    return { fieldErrors }
  }

  try {
    const response = await fetch(`${process.env.LARAVEL_API_URL}/api/v1/auth/login`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/vnd.api+json',
        Accept: 'application/vnd.api+json',
      },
      body: JSON.stringify({
        data: {
          type: 'auth',
          attributes: validatedFields.data,
        },
      }),
    })

    if (!response.ok) {
      const error = await response.json()
      return { error: error.errors?.[0]?.detail || 'Invalid email or password' }
    }

    const data = await response.json()
    const token = data.data.attributes.token

    // Set auth cookie
    await setAuthToken(token)
  } catch {
    return { error: 'An unexpected error occurred. Please try again.' }
  }

  // Get redirect URL from form data or default to dashboard
  const redirectUrl = (formData.get('redirect') as string) || '/dashboard'
  redirect(redirectUrl)
}
