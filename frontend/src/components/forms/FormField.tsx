'use client'

import { forwardRef, type InputHTMLAttributes } from 'react'

import { cn } from '@/lib/utils/cn'
import { Input } from '@/components/ui/Input'

export interface FormFieldProps extends InputHTMLAttributes<HTMLInputElement> {
  name: string
  label: string
  description?: string
  error?: string
}

export const FormField = forwardRef<HTMLInputElement, FormFieldProps>(
  ({ name, label, description, error, className, ...props }, ref) => {
    return (
      <div className={cn('space-y-1', className)}>
        <label
          htmlFor={name}
          className="block text-sm font-medium text-gray-700 dark:text-gray-200"
        >
          {label}
        </label>

        {description && (
          <p className="text-sm text-gray-500 dark:text-gray-400">{description}</p>
        )}

        <Input
          id={name}
          name={name}
          ref={ref}
          error={!!error}
          aria-invalid={!!error}
          aria-describedby={error ? `${name}-error` : undefined}
          {...props}
        />

        {error && (
          <p id={`${name}-error`} className="text-sm text-error">
            {error}
          </p>
        )}
      </div>
    )
  }
)

FormField.displayName = 'FormField'
