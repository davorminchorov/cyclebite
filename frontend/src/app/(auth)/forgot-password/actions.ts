'use server'

import { forgotPasswordSchema } from '@/features/auth/schemas'

export interface ForgotPasswordState {
  success?: boolean
  error?: string
  fieldErrors?: Record<string, string>
}

export async function forgotPassword(
  _prevState: ForgotPasswordState | undefined,
  formData: FormData
): Promise<ForgotPasswordState> {
  const rawData = {
    email: formData.get('email'),
  }

  // Validate form data
  const validatedFields = forgotPasswordSchema.safeParse(rawData)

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
    const response = await fetch(`${process.env.LARAVEL_API_URL}/api/v1/auth/forgot-password`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/vnd.api+json',
        Accept: 'application/vnd.api+json',
      },
      body: JSON.stringify({
        data: {
          type: 'password-reset',
          attributes: validatedFields.data,
        },
      }),
    })

    if (!response.ok) {
      const error = await response.json()
      return { error: error.errors?.[0]?.detail || 'Failed to send reset email. Please try again.' }
    }

    return { success: true }
  } catch {
    return { error: 'An unexpected error occurred. Please try again.' }
  }
}
