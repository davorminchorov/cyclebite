'use server'

import { z } from 'zod'

const contactSchema = z.object({
  name: z.string().min(1, 'Name is required').max(100, 'Name is too long'),
  email: z.string().email('Please enter a valid email address'),
  company: z.string().max(100, 'Company name is too long').optional(),
  message: z
    .string()
    .min(10, 'Message must be at least 10 characters')
    .max(5000, 'Message is too long'),
})

interface ContactFormState {
  success?: boolean
  error?: string
  errors?: Record<string, string>
}

export async function submitContactForm(
  _prevState: ContactFormState,
  formData: FormData
): Promise<ContactFormState> {
  const rawData = {
    name: formData.get('name'),
    email: formData.get('email'),
    company: formData.get('company') || undefined,
    message: formData.get('message'),
  }

  const validatedFields = contactSchema.safeParse(rawData)

  if (!validatedFields.success) {
    return {
      errors: Object.fromEntries(
        validatedFields.error.issues.map((issue) => [
          issue.path[0],
          issue.message,
        ])
      ),
    }
  }

  try {
    // In production, this would send to your backend API or email service
    // For now, we'll simulate a successful submission
    const apiUrl = process.env.LARAVEL_API_URL

    if (apiUrl) {
      const response = await fetch(`${apiUrl}/api/v1/contact`, {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          Accept: 'application/json',
        },
        body: JSON.stringify(validatedFields.data),
      })

      if (!response.ok) {
        const errorData = await response.json().catch(() => ({}))
        return {
          error:
            errorData.message ||
            'Failed to send message. Please try again later.',
        }
      }
    } else {
      // Development mode - simulate network delay
      await new Promise((resolve) => setTimeout(resolve, 1000))
      console.log('Contact form submission:', validatedFields.data)
    }

    return { success: true }
  } catch {
    return {
      error: 'An unexpected error occurred. Please try again later.',
    }
  }
}
