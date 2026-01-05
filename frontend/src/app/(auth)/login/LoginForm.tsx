'use client'

import Link from 'next/link'
import { useActionState } from 'react'

import { Button } from '@/components/ui/Button'

import { login, type LoginState } from './actions'


interface LoginFormProps {
  redirectUrl: string
}

export function LoginForm({ redirectUrl }: LoginFormProps) {
  const [state, formAction, isPending] = useActionState<LoginState | undefined, FormData>(login, undefined)

  return (
    <form action={formAction} className="space-y-6">
      {/* Hidden redirect field */}
      <input type="hidden" name="redirect" value={redirectUrl} />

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

      {/* Password Field */}
      <div>
        <div className="flex items-center justify-between">
          <label htmlFor="password" className="block text-sm font-medium text-gray-700 dark:text-gray-200">
            Password
          </label>
          <Link
            href="/forgot-password"
            className="text-sm font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400"
          >
            Forgot password?
          </Link>
        </div>
        <input
          id="password"
          name="password"
          type="password"
          autoComplete="current-password"
          required
          className="mt-1 block w-full rounded-md border border-gray-300 px-3 py-2 shadow-sm placeholder:text-gray-400 focus:border-primary-500 focus:outline-none focus:ring-1 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800 dark:text-white dark:placeholder:text-gray-500"
          placeholder="Enter your password"
        />
        {state?.fieldErrors?.password && <p className="mt-1 text-sm text-error">{state.fieldErrors.password}</p>}
      </div>

      {/* Remember Me */}
      <div className="flex items-center">
        <input
          id="remember"
          name="remember"
          type="checkbox"
          className="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500 dark:border-gray-600 dark:bg-gray-800"
        />
        <label htmlFor="remember" className="ml-2 block text-sm text-gray-700 dark:text-gray-300">
          Remember me
        </label>
      </div>

      {/* Submit Button */}
      <Button type="submit" loading={isPending} className="w-full">
        Sign in
      </Button>
    </form>
  )
}
