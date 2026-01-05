'use client'

import Link from 'next/link'
import { useActionState } from 'react'

import { Button } from '@/components/ui/Button'

import { forgotPassword, type ForgotPasswordState } from './actions'


export function ForgotPasswordForm() {
  const [state, formAction, isPending] = useActionState<ForgotPasswordState | undefined, FormData>(
    forgotPassword,
    undefined
  )

  // Show success message
  if (state?.success) {
    return (
      <div className="text-center">
        <div className="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-success-light dark:bg-success-dark/20">
          <svg className="h-6 w-6 text-success" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path strokeLinecap="round" strokeLinejoin="round" strokeWidth={2} d="M5 13l4 4L19 7" />
          </svg>
        </div>
        <h3 className="mt-4 text-lg font-medium text-gray-900 dark:text-white">Check your email</h3>
        <p className="mt-2 text-sm text-gray-500 dark:text-gray-400">
          We&apos;ve sent a password reset link to your email address. Please check your inbox.
        </p>
        <div className="mt-6">
          <Link
            href="/login"
            className="font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400"
          >
            Return to login
          </Link>
        </div>
      </div>
    )
  }

  return (
    <form action={formAction} className="space-y-6">
      {/* General Error */}
      {state?.error && (
        <div className="rounded-md bg-error-light p-4 dark:bg-error-dark/20">
          <p className="text-sm text-error-dark dark:text-error-light">{state.error}</p>
        </div>
      )}

      {/* Email Field */}
      <div>
        <label htmlFor="email" className="block text-sm font-medium text-gray-700 dark:text-gray-200">
          Email address
        </label>
        <input
          id="email"
          name="email"
          type="email"
          autoComplete="email"
          required
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm placeholder:text-gray-400 focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-500"
          placeholder="you@example.com"
        />
        {state?.fieldErrors?.email && <p className="mt-1 text-sm text-error">{state.fieldErrors.email}</p>}
      </div>

      {/* Submit Button */}
      <Button type="submit" loading={isPending} className="w-full">
        Send reset link
      </Button>
    </form>
  )
}
