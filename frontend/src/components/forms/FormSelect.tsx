'use client'

import { cn } from '@/lib/utils/cn'
import { Select, type SelectOption } from '@/components/ui/Select'
import { FormLabel } from './FormLabel'
import { FormError } from './FormError'

export interface FormSelectProps {
  name: string
  label: string
  value: string
  onChange: (value: string) => void
  options: SelectOption[]
  placeholder?: string
  description?: string
  error?: string
  required?: boolean
  disabled?: boolean
  className?: string
}

export function FormSelect({
  name,
  label,
  value,
  onChange,
  options,
  placeholder,
  description,
  error,
  required,
  disabled,
  className,
}: FormSelectProps) {
  return (
    <div className={cn('space-y-1', className)}>
      <FormLabel htmlFor={name} required={required}>
        {label}
      </FormLabel>

      {description && (
        <p className="text-sm text-gray-500 dark:text-gray-400">{description}</p>
      )}

      <Select
        value={value}
        onChange={onChange}
        options={options}
        placeholder={placeholder}
        disabled={disabled}
        error={!!error}
      />

      {error && <FormError id={`${name}-error`}>{error}</FormError>}
    </div>
  )
}
