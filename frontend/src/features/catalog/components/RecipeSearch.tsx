'use client'

import { MagnifyingGlassIcon, XMarkIcon } from '@heroicons/react/24/outline'
import { useState, useEffect, useCallback } from 'react'

import { Input } from '@/components/ui/Input'
import { cn } from '@/lib/utils/cn'

export interface RecipeSearchProps {
  value: string
  onChange: (value: string) => void
  placeholder?: string
  className?: string
  debounceMs?: number
}

export function RecipeSearch({
  value,
  onChange,
  placeholder = 'Search recipes...',
  className,
  debounceMs = 300,
}: RecipeSearchProps) {
  const [localValue, setLocalValue] = useState(value)

  useEffect(() => {
    setLocalValue(value)
  }, [value])

  useEffect(() => {
    const timer = setTimeout(() => {
      if (localValue !== value) {
        onChange(localValue)
      }
    }, debounceMs)

    return () => clearTimeout(timer)
  }, [localValue, debounceMs, onChange, value])

  const handleClear = useCallback(() => {
    setLocalValue('')
    onChange('')
  }, [onChange])

  return (
    <div className={cn('relative', className)}>
      <Input
        type="text"
        value={localValue}
        onChange={(e) => setLocalValue(e.target.value)}
        placeholder={placeholder}
        leftIcon={<MagnifyingGlassIcon className="h-5 w-5" />}
        rightIcon={
          localValue ? (
            <button
              type="button"
              onClick={handleClear}
              className="cursor-pointer hover:text-gray-600 dark:hover:text-gray-300"
            >
              <XMarkIcon className="h-5 w-5" />
            </button>
          ) : undefined
        }
        className="pr-10"
      />
    </div>
  )
}
