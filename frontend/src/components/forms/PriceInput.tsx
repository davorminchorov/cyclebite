'use client'

import { forwardRef, type InputHTMLAttributes } from 'react'

import { cn } from '@/lib/utils/cn'

export interface PriceInputProps extends Omit<InputHTMLAttributes<HTMLInputElement>, 'type'> {
  currency?: string
  error?: boolean
}

export const PriceInput = forwardRef<HTMLInputElement, PriceInputProps>(
  ({ currency = '$', error, className, ...props }, ref) => {
    return (
      <div className="relative">
        <div className="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3">
          <span className="text-gray-500 dark:text-gray-400">{currency}</span>
        </div>
        <input
          ref={ref}
          type="number"
          step="0.01"
          min="0"
          className={cn(
            'w-full rounded-md border py-2 pl-7 pr-3 shadow-sm placeholder-gray-400',
            'focus:outline-none focus:ring-1 focus:ring-primary-500 focus:border-primary-500',
            'dark:bg-gray-800 dark:border-gray-600 dark:text-white dark:placeholder-gray-500',
            'disabled:cursor-not-allowed disabled:bg-gray-50 disabled:text-gray-500',
            'dark:disabled:bg-gray-900 dark:disabled:text-gray-600',
            '[appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none',
            error && 'border-error focus:ring-error focus:border-error',
            !error && 'border-gray-300',
            className
          )}
          {...props}
        />
      </div>
    )
  }
)

PriceInput.displayName = 'PriceInput'
