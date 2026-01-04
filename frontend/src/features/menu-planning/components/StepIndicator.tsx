'use client'

import { CheckIcon } from '@heroicons/react/24/solid'

import { cn } from '@/lib/utils/cn'

interface Step {
  id: number
  name: string
  description: string
}

interface StepIndicatorProps {
  steps: Step[]
  currentStep: number
}

export function StepIndicator({ steps, currentStep }: StepIndicatorProps) {
  return (
    <nav aria-label="Progress">
      <ol className="flex items-center">
        {steps.map((step, stepIdx) => (
          <li
            key={step.id}
            className={cn(
              stepIdx !== steps.length - 1 ? 'flex-1' : '',
              'relative'
            )}
          >
            {step.id < currentStep ? (
              // Completed step
              <div className="group flex items-center">
                <span className="flex items-center">
                  <span className="relative flex h-10 w-10 items-center justify-center rounded-full bg-primary-600">
                    <CheckIcon
                      className="h-5 w-5 text-white"
                      aria-hidden="true"
                    />
                  </span>
                </span>
                <span className="ml-3 hidden sm:block">
                  <span className="text-sm font-medium text-gray-900 dark:text-white">
                    {step.name}
                  </span>
                  <span className="block text-sm text-gray-500 dark:text-gray-400">
                    {step.description}
                  </span>
                </span>
              </div>
            ) : step.id === currentStep ? (
              // Current step
              <div className="flex items-center" aria-current="step">
                <span className="relative flex h-10 w-10 items-center justify-center rounded-full border-2 border-primary-600 bg-white dark:bg-gray-800">
                  <span className="text-sm font-semibold text-primary-600">
                    {step.id}
                  </span>
                </span>
                <span className="ml-3 hidden sm:block">
                  <span className="text-sm font-medium text-primary-600">
                    {step.name}
                  </span>
                  <span className="block text-sm text-gray-500 dark:text-gray-400">
                    {step.description}
                  </span>
                </span>
              </div>
            ) : (
              // Future step
              <div className="group flex items-center">
                <span className="relative flex h-10 w-10 items-center justify-center rounded-full border-2 border-gray-300 bg-white dark:border-gray-600 dark:bg-gray-800">
                  <span className="text-sm font-medium text-gray-500 dark:text-gray-400">
                    {step.id}
                  </span>
                </span>
                <span className="ml-3 hidden sm:block">
                  <span className="text-sm font-medium text-gray-500 dark:text-gray-400">
                    {step.name}
                  </span>
                  <span className="block text-sm text-gray-500 dark:text-gray-400">
                    {step.description}
                  </span>
                </span>
              </div>
            )}

            {stepIdx !== steps.length - 1 && (
              <div
                className={cn(
                  'absolute left-10 top-5 -ml-px hidden h-0.5 w-full sm:block',
                  step.id < currentStep
                    ? 'bg-primary-600'
                    : 'bg-gray-300 dark:bg-gray-600'
                )}
                style={{ width: 'calc(100% - 2.5rem)' }}
                aria-hidden="true"
              />
            )}
          </li>
        ))}
      </ol>
    </nav>
  )
}
