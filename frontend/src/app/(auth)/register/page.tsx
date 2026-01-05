import type { Metadata } from 'next'
import Link from 'next/link'
import { redirect } from 'next/navigation'
import { Suspense } from 'react'

import { getSession } from '@/lib/auth/session'

import { RegisterForm } from './RegisterForm'

export const metadata: Metadata = {
  title: 'Create Account | CycleBite',
  description: 'Create your CycleBite account to start managing meal prep operations',
}

export default async function RegisterPage() {
  // If user is already authenticated, redirect to dashboard
  const session = await getSession()
  if (session.isAuthenticated) {
    redirect('/dashboard')
  }

  return (
    <div className="flex min-h-screen flex-col items-center justify-center bg-gray-50 px-4 py-12 dark:bg-surface-dark sm:px-6 lg:px-8">
      <div className="w-full max-w-md space-y-8">
        {/* Logo and Header */}
        <div className="text-center">
          <Link href="/" className="inline-flex items-center gap-2">
            <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-primary-600">
              <span className="text-xl font-bold text-white">C</span>
            </div>
            <span className="text-2xl font-bold text-gray-900 dark:text-white">CycleBite</span>
          </Link>
          <h2 className="mt-6 text-3xl font-bold tracking-tight text-gray-900 dark:text-white">
            Create your account
          </h2>
          <p className="mt-2 text-sm text-gray-600 dark:text-gray-400">
            Already have an account?{' '}
            <Link href="/login" className="font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">
              Sign in
            </Link>
          </p>
        </div>

        {/* Register Form */}
        <div className="rounded-xl bg-white px-6 py-8 shadow-lg dark:bg-surface-dark-elevated sm:px-10">
          <Suspense fallback={<div className="animate-pulse">Loading...</div>}>
            <RegisterForm />
          </Suspense>
        </div>

        {/* Terms Notice */}
        <p className="text-center text-xs text-gray-500 dark:text-gray-400">
          By creating an account, you agree to our{' '}
          <Link href="/terms" className="text-primary-600 hover:underline dark:text-primary-400">
            Terms of Service
          </Link>{' '}
          and{' '}
          <Link href="/privacy" className="text-primary-600 hover:underline dark:text-primary-400">
            Privacy Policy
          </Link>
        </p>
      </div>
    </div>
  )
}
