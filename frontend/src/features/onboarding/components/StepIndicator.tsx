'use client'

import { CheckIcon } from '@heroicons/react/24/solid'

import { cn } from '@/lib/utils/cn'

import type { OnboardingStep } from '../types'

const steps: { id: OnboardingStep; name: string }[] = [
  { id: 'tenant', name: 'Business Info' },
  { id: 'meal-periods', name: 'Meal Periods' },
  { id: 'category', name: 'Category' },
  { id: 'recipe', name: 'Recipe' },
  { id: 'menu', name: 'Menu' },
  { id: 'team', name: 'Team' },
]

interface StepIndicatorProps {
  currentStep: OnboardingStep
  completedSteps: OnboardingStep[]
}

export function StepIndicator({ currentStep, completedSteps }: StepIndicatorProps) {
  const currentIndex = steps.findIndex((s) => s.id === currentStep)

  return (
    <nav aria-label="Progress" className="mb-8">
      <ol className="flex items-center justify-center">
        {steps.map((step, index) => {
          const isComplete = completedSteps.includes(step.id)
          const isCurrent = step.id === currentStep
          const isPast = index < currentIndex

          return (
            <li
              key={step.id}
              className={cn('relative', index !== steps.length - 1 && 'pr-8 sm:pr-20')}
            >
              {/* Connector line */}
              {index !== steps.length - 1 && (
                <div
                  className="absolute top-4 left-0 -right-4 sm:-right-10 h-0.5 w-full"
                  aria-hidden="true"
                >
                  <div
                    className={cn(
                      'h-full',
                      isComplete || isPast ? 'bg-primary-600' : 'bg-gray-200 dark:bg-gray-700'
                    )}
                  />
                </div>
              )}

              {/* Step circle */}
              <div className="relative flex flex-col items-center group">
                <span
                  className={cn(
                    'flex h-8 w-8 items-center justify-center rounded-full',
                    isComplete && 'bg-primary-600',
                    isCurrent && !isComplete && 'border-2 border-primary-600 bg-white dark:bg-gray-900',
                    !isComplete && !isCurrent && 'border-2 border-gray-300 bg-white dark:border-gray-600 dark:bg-gray-900'
                  )}
                >
                  {isComplete ? (
                    <CheckIcon className="h-5 w-5 text-white" aria-hidden="true" />
                  ) : (
                    <span
                      className={cn(
                        'text-sm font-medium',
                        isCurrent
                          ? 'text-primary-600 dark:text-primary-400'
                          : 'text-gray-500 dark:text-gray-400'
                      )}
                    >
                      {index + 1}
                    </span>
                  )}
                </span>
                <span
                  className={cn(
                    'absolute top-10 text-xs font-medium whitespace-nowrap',
                    isCurrent
                      ? 'text-primary-600 dark:text-primary-400'
                      : 'text-gray-500 dark:text-gray-400'
                  )}
                >
                  {step.name}
                </span>
              </div>
            </li>
          )
        })}
      </ol>
    </nav>
  )
}
