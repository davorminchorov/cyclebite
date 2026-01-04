import { Metadata } from 'next'
import { redirect } from 'next/navigation'

import { OnboardingWizard } from '@/features/onboarding'
import { getSession } from '@/lib/auth/session'

export const metadata: Metadata = {
  title: 'Get Started - CycleBite',
  description: 'Set up your CycleBite account',
}

export default async function OnboardingPage() {
  const session = await getSession()

  if (!session.isAuthenticated || !session.user) {
    redirect('/login')
  }

  // TODO: Check if onboarding is already complete and redirect to dashboard
  // const progress = await onboardingApi.getProgress()
  // if (progress.isComplete) {
  //   redirect('/dashboard')
  // }

  return <OnboardingWizard />
}
