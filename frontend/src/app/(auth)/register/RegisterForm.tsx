'use client'

import { useActionState } from 'react'

import { Button } from '@/components/ui/Button'

import { register, type RegisterState } from './actions'

export function RegisterForm() {
  const [state, formAction, isPending] = useActionState<RegisterState | undefined, FormData>(register, undefined)

  return (
    <form action={formAction} className="space-y-6">
      {/* General Error */}
      {state?.error && (
        <div className="rounded-md bg-error-light p-4 dark:bg-error-dark/20">
          <p className="text-sm text-error-dark dark:text-error-light">{state.error}</p>
        </div>
      )}

      {/* Name Field */}
      <div>
        <label htmlFor="name" className="block text-sm font-medium text-gray-700 dark:text-gray-200">
          Full name
        </label>
        <input
          id="name"
          name="name"
          type="text"
          autoComplete="name"
          required
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm placeholder:text-gray-400 focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-500"
          placeholder="John Smith"
        />
        {state?.fieldErrors?.name && <p className="mt-1 text-sm text-error">{state.fieldErrors.name}</p>}
      </div>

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

      {/* Password Field */}
      <div>
        <label htmlFor="password" className="block text-sm font-medium text-gray-700 dark:text-gray-200">
          Password
        </label>
        <input
          id="password"
          name="password"
          type="password"
          autoComplete="new-password"
          required
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm placeholder:text-gray-400 focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-500"
          placeholder="At least 8 characters"
        />
        {state?.fieldErrors?.password && <p className="mt-1 text-sm text-error">{state.fieldErrors.password}</p>}
        <p className="mt-1 text-xs text-gray-500 dark:text-gray-400">
          Must contain uppercase, lowercase, and a number
        </p>
      </div>

      {/* Confirm Password Field */}
      <div>
        <label htmlFor="password_confirmation" className="block text-sm font-medium text-gray-700 dark:text-gray-200">
          Confirm password
        </label>
        <input
          id="password_confirmation"
          name="password_confirmation"
          type="password"
          autoComplete="new-password"
          required
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm placeholder:text-gray-400 focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-500"
          placeholder="Confirm your password"
        />
        {state?.fieldErrors?.password_confirmation && (
          <p className="mt-1 text-sm text-error">{state.fieldErrors.password_confirmation}</p>
        )}
      </div>

      {/* Submit Button */}
      <Button type="submit" loading={isPending} className="w-full">
        Create account
      </Button>
    </form>
  )
}
