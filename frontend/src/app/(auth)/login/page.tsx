import type { Metadata } from 'next'
import Link from 'next/link'
import { redirect } from 'next/navigation'
import { Suspense } from 'react'

import { getSession } from '@/lib/auth/session'

import { LoginForm } from './LoginForm'

export const metadata: Metadata = {
  title: 'Login | CycleBite',
  description: 'Sign in to your CycleBite account',
}

interface LoginPageProps {
  searchParams: Promise<{ redirect?: string }>
}

export default async function LoginPage({ searchParams }: LoginPageProps) {
  const params = await searchParams
  const redirectUrl = params.redirect || '/dashboard'

  // If user is already authenticated, redirect to dashboard
  const session = await getSession()
  if (session.isAuthenticated) {
    redirect(redirectUrl)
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
            Sign in to your account
          </h2>
          <p className="mt-2 text-sm text-gray-600 dark:text-gray-400">
            Or{' '}
            <Link href="/register" className="font-medium text-primary-600 hover:text-primary-500 dark:text-primary-400">
              create a new account
            </Link>
          </p>
        </div>

        {/* Login Form */}
        <div className="rounded-xl bg-white px-6 py-8 shadow-lg dark:bg-surface-dark-elevated sm:px-10">
          <Suspense fallback={<div className="animate-pulse">Loading...</div>}>
            <LoginForm redirectUrl={redirectUrl} />
          </Suspense>
        </div>

        {/* Footer Links */}
        <p className="text-center text-sm text-gray-500 dark:text-gray-400">
          <Link href="/" className="hover:text-primary-600 dark:hover:text-primary-400">
            Back to home
          </Link>
        </p>
      </div>
    </div>
  )
}
