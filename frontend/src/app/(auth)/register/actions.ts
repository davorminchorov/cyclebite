'use server'

import { redirect } from 'next/navigation'

import { registerSchema } from '@/features/auth/schemas'
import { setAuthToken } from '@/lib/auth/session'

export interface RegisterState {
  error?: string
  fieldErrors?: Record<string, string>
}

export async function register(_prevState: RegisterState | undefined, formData: FormData): Promise<RegisterState> {
  const rawData = {
    name: formData.get('name'),
    email: formData.get('email'),
    password: formData.get('password'),
    password_confirmation: formData.get('password_confirmation'),
  }

  // Validate form data
  const validatedFields = registerSchema.safeParse(rawData)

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
    const response = await fetch(`${process.env.LARAVEL_API_URL}/api/v1/auth/register`, {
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
      const text = await response.text()
      let error
      try {
        error = JSON.parse(text)
      } catch {
        console.error('Non-JSON error response:', response.status, text.substring(0, 500))
        return { error: `Server error (${response.status}). Please try again.` }
      }

      // Handle validation errors from backend
      if (response.status === 422 && error.errors) {
        const fieldErrors: Record<string, string> = {}
        error.errors.forEach((err: { source?: { pointer?: string }; detail: string }) => {
          const field = err.source?.pointer?.replace('/data/attributes/', '') || 'general'
          fieldErrors[field] = err.detail
        })
        return { fieldErrors }
      }

      console.error('Registration API error:', JSON.stringify(error, null, 2))
      return { error: error.errors?.[0]?.detail || 'Registration failed. Please try again.' }
    }

    const data = await response.json()
    const token = data.data.attributes.token

    // Set auth cookie
    await setAuthToken(token)
  } catch (e) {
    console.error('Registration error:', e)
    return { error: e instanceof Error ? e.message : 'An unexpected error occurred. Please try again.' }
  }

  // Redirect to onboarding or dashboard
  redirect('/onboarding')
}
