'use client'

import { CheckCircleIcon } from '@heroicons/react/24/solid'

import { Button } from '@/components/ui/Button'

interface OnboardingCompleteProps {
  onContinue: () => void
}

export function OnboardingComplete({ onContinue }: OnboardingCompleteProps) {
  return (
    <div className="text-center py-8">
      <div className="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-success-light dark:bg-success-dark/20">
        <CheckCircleIcon className="h-10 w-10 text-success dark:text-success-light" />
      </div>

      <h2 className="mt-6 text-xl font-semibold text-gray-900 dark:text-white">
        You&apos;re all set!
      </h2>

      <p className="mt-2 text-gray-600 dark:text-gray-400">
        Your account is ready to go. You can now start managing your menus, recipes, and customers.
      </p>

      <div className="mt-8 space-y-4">
        <h3 className="text-sm font-medium text-gray-700 dark:text-gray-200">
          What&apos;s next?
        </h3>
        <ul className="space-y-2 text-sm text-gray-600 dark:text-gray-400">
          <li className="flex items-center justify-center gap-2">
            <span className="h-1.5 w-1.5 rounded-full bg-primary-600" />
            Add more recipes to your catalog
          </li>
          <li className="flex items-center justify-center gap-2">
            <span className="h-1.5 w-1.5 rounded-full bg-primary-600" />
            Build out your menu with daily recipes
          </li>
          <li className="flex items-center justify-center gap-2">
            <span className="h-1.5 w-1.5 rounded-full bg-primary-600" />
            Invite customers to view your menu
          </li>
        </ul>
      </div>

      <div className="mt-8">
        <Button onClick={onContinue} size="lg">
          Go to Dashboard
        </Button>
      </div>
    </div>
  )
}
